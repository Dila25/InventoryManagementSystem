<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Company;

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
        $search = $request->input('search');

        $products = Product::with('company')
            ->when($search, fn($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('category', 'like', "%{$search}%"))
            ->latest()
            ->paginate(10);

        return response()->json($products);
    }

    /** Add-product form (server-side companies dropdown) */
    public function create()
    {
        $companies = Company::orderBy('name')->get();
        return view('inventory.create', compact('companies'));
    }

    /** JSON API — create product */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'category'    => ['required', 'string', 'max:255'],
            'quantity'    => ['required', 'integer', 'min:0'],
            'company_id'  => ['required', 'exists:companies,id'],
            'description' => ['nullable', 'string'],
        ]);

        $product = Product::create($validated);

        return response()->json([
            'message' => 'Product added successfully.',
            'product' => $product->load('company'),
        ], 201);
    }

    /** JSON API — delete product */
    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(['message' => 'Product deleted successfully.']);
    }
}
