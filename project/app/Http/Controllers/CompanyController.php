<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Exception;

class CompanyController extends Controller
{
    /** Page shell — JS loads data via list() */
    public function index()
    {
        return view('companies.index');
    }

    /** JSON API — paginated company list (10 per page) */
    public function list()
    {
        try {
            $companies = Company::withCount('products')->latest()->paginate(10);
            return response()->json($companies);

        } catch (QueryException $e) {
            Log::error('CompanyController@list DB error', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Database error while fetching companies.'], 500);

        } catch (Exception $e) {
            Log::error('CompanyController@list unexpected error', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Unexpected error. Please try again.'], 500);
        }
    }

    /** JSON API — create company */
    public function store(Request $request)
    {
        // Validation — throws 422 automatically if rules fail
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['nullable', 'email', 'max:255'],
            'phone'   => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
        ]);

        try {
            $company = Company::create($validated);

            Log::info('Company created', ['id' => $company->id, 'name' => $company->name]);

            return response()->json([
                'message' => 'Company added successfully.',
                'company' => $company->loadCount('products'),
            ], 201);

        } catch (QueryException $e) {
            Log::error('CompanyController@store DB error', [
                'data'  => $validated,
                'error' => $e->getMessage(),
            ]);
            return response()->json(['message' => 'Database error while saving company.'], 500);

        } catch (Exception $e) {
            Log::error('CompanyController@store unexpected error', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Unexpected error. Please try again.'], 500);
        }
    }

    /** JSON API — update company */
    public function update(Request $request, Company $company)
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['nullable', 'email', 'max:255'],
            'phone'   => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
        ]);

        try {
            $company->update($validated);

            Log::info('Company updated', ['id' => $company->id, 'name' => $company->name]);

            return response()->json([
                'message' => 'Company updated successfully.',
                'company' => $company->loadCount('products'),
            ]);

        } catch (QueryException $e) {
            Log::error('CompanyController@update DB error', [
                'company_id' => $company->id,
                'error'      => $e->getMessage(),
            ]);
            return response()->json(['message' => 'Database error while updating company.'], 500);

        } catch (Exception $e) {
            Log::error('CompanyController@update unexpected error', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Unexpected error. Please try again.'], 500);
        }
    }

    /** JSON API — delete company */
    public function destroy(Company $company)
    {
        // Business rule check — cannot delete if products exist
        if ($company->products()->exists()) {
            return response()->json([
                'message' => 'Cannot delete "' . $company->name . '" — it has products linked to it. Remove them first.',
            ], 422);
        }

        try {
            $name = $company->name;
            $company->delete();

            Log::info('Company deleted', ['name' => $name]);
            return response()->json(['message' => 'Company deleted successfully.']);

        } catch (QueryException $e) {
            Log::error('CompanyController@destroy DB error', [
                'company_id' => $company->id,
                'error'      => $e->getMessage(),
            ]);
            return response()->json(['message' => 'Database error while deleting company.'], 500);

        } catch (Exception $e) {
            Log::error('CompanyController@destroy unexpected error', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Unexpected error. Please try again.'], 500);
        }
    }
}
