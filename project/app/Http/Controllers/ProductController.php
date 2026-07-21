<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Company;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Exception;

class ProductController extends Controller
{
    /** Page shell — JS loads data via list() */
    public function index()
    {
        return view('inventory.index');
    }

    /** JSON API — paginated product list (10 per page) */
    public function list(Request $request)
    {
        try {
            $search = $request->input('search');

            $products = Product::with('company')
                ->when($search, fn($q) => $q
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%"))
                ->latest()
                ->paginate(10);

            return response()->json($products);

        } catch (QueryException $e) {
            Log::error('ProductController@list DB error', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Database error while fetching products.'], 500);

        } catch (Exception $e) {
            Log::error('ProductController@list unexpected error', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Unexpected error. Please try again.'], 500);
        }
    }

    /** Add-product form (server-side companies dropdown) */
    public function create()
    {
        try {
            $companies = Company::orderBy('name')->get();
            return view('inventory.create', compact('companies'));

        } catch (Exception $e) {
            Log::error('ProductController@create error', ['error' => $e->getMessage()]);
            return redirect()->route('inventory.index')
                ->with('error', 'Could not load the add-product form. Please try again.');
        }
    }

    /** JSON API — create product */
    public function store(Request $request)
    {
        // Validation runs first — throws 422 automatically if it fails
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'category'    => ['required', 'string', 'max:255'],
            'quantity'    => ['required', 'integer', 'min:0'],
            'company_id'  => ['required', 'exists:companies,id'],
            'description' => ['nullable', 'string'],
        ]);

        try {
            $product = Product::create($validated);

            return response()->json([
                'message' => 'Product added successfully.',
                'product' => $product->load('company'),
            ], 201);

        } catch (QueryException $e) {
            Log::error('ProductController@store DB error', [
                'data'  => $validated,
                'error' => $e->getMessage(),
            ]);
            return response()->json(['message' => 'Database error while saving product.'], 500);

        } catch (Exception $e) {
            Log::error('ProductController@store unexpected error', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Unexpected error. Please try again.'], 500);
        }
    }

    /** JSON API — delete product */
    public function destroy(Product $product)
    {
        try {
            $name = $product->name;
            $product->delete();

            Log::info('Product deleted', ['id' => $product->id, 'name' => $name]);
            return response()->json(['message' => 'Product deleted successfully.']);

        } catch (QueryException $e) {
            Log::error('ProductController@destroy DB error', [
                'product_id' => $product->id,
                'error'      => $e->getMessage(),
            ]);
            return response()->json(['message' => 'Database error while deleting product.'], 500);

        } catch (Exception $e) {
            Log::error('ProductController@destroy unexpected error', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Unexpected error. Please try again.'], 500);
        }
    }
}
