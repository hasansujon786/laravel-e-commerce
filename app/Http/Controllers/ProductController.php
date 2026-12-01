<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::latest()->get();

        return view('product.index', [
            'products' => $products,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('product.create', [
            'brands' => Brand::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:products,slug'],
            'short_description' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],

            'regular_price' => ['required', 'numeric', 'min:0'],
            'sale_price' => ['required', 'numeric', 'min:0', 'lte:regular_price'],
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'stock_status' => ['required', Rule::in(['instock', 'outofstock'])],

            'sku' => ['nullable', 'string', 'max:255', 'unique:products,sku'],
            'featured' => ['nullable', Rule::in(['yes', 'no'])],
            'status' => ['nullable', Rule::in(['draft', 'published', 'archived'])],

            'brand_id' => ['required', 'integer', 'exists:brands,id'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
        ]);

        // Auto-generate slug from name if not explicitly provided
        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['name']);

        // Apply schema defaults if omitted from the request
        $validated['featured'] = $validated['featured'] ?? 'no';
        $validated['status'] = $validated['status'] ?? 'draft';

        // Fall back to an existing user until product creation requires authentication
        $validated['created_by'] = $request->user()?->id ?? User::query()->firstOrFail()->id;

        $product = Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //
    }
}
