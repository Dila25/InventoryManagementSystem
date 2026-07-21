<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;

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
        $companies = Company::withCount('products')->latest()->paginate(10);
        return response()->json($companies);
    }

    /** JSON API — create company */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['nullable', 'email', 'max:255'],
            'phone'   => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
        ]);

        $company = Company::create($validated);

        return response()->json([
            'message' => 'Company added successfully.',
            'company' => $company->loadCount('products'),
        ], 201);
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

        $company->update($validated);

        return response()->json([
            'message' => 'Company updated successfully.',
            'company' => $company->loadCount('products'),
        ]);
    }

    /** JSON API — delete company */
    public function destroy(Company $company)
    {
        if ($company->products()->exists()) {
            return response()->json([
                'message' => 'Cannot delete "' . $company->name . '" — it has products linked to it. Remove them first.',
            ], 422);
        }

        $company->delete();
        return response()->json(['message' => 'Company deleted successfully.']);
    }
}
