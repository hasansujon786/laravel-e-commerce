<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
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
        $validated = $request->validate(
            [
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

                'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
                'images' => ['nullable', 'array', 'max:10'],
                'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ]
        );

        // Auto-generate slug from name if not explicitly provided
        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['name']);

        // Apply schema defaults if omitted from the request
        $validated['featured'] = $validated['featured'] ?? 'no';
        $validated['status'] = $validated['status'] ?? 'draft';

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('products/thumbnails', 'public');
        }
        if ($request->hasFile('images')) {
            $validated['images'] = collect($request->file('images'))
                ->map(fn ($file) => $file->store('products/gallery', 'public'))
                ->all();
        }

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
        $items = $product->load([
            'brand',
            'category',
            'creator' => function ($query) {
                $query->select('id', 'name', 'email');
            },
        ]);

        // $items = Brand::with(['products'])->get();

        return $items;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view('product.edit', [
            'product' => $product,
            'brands' => Brand::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        Gate::authorize('update', $product);

        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'slug' => ['required', 'string', 'max:255', Rule::unique('products', 'slug')->ignore($product)],
                'short_description' => ['nullable', 'string', 'max:255'],
                'description' => ['nullable', 'string'],

                'regular_price' => ['required', 'numeric', 'min:0'],
                'sale_price' => ['required', 'numeric', 'min:0', 'lte:regular_price'],
                'stock_quantity' => ['nullable', 'integer', 'min:0'],
                'stock_status' => ['required', Rule::in(['instock', 'outofstock'])],

                'sku' => ['nullable', 'string', 'max:255', Rule::unique('products', 'sku')->ignore($product)],
                'featured' => ['nullable', Rule::in(['yes', 'no'])],
                'status' => ['nullable', Rule::in(['draft', 'published', 'archived'])],

                'brand_id' => ['required', 'integer', 'exists:brands,id'],
                'category_id' => ['required', 'integer', 'exists:categories,id'],

                'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
                'images' => [
                    'nullable',
                    'array',
                    function (string $attribute, mixed $value, Closure $fail) use ($product): void {
                        if (count($value) + count($product->images ?? []) > 10) {
                            $fail("The {$attribute} may not contain more than 10 images in total.");
                        }
                    },
                ],
                'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ]
        );

        $validated['featured'] = $validated['featured'] ?? 'no';
        $validated['status'] = $validated['status'] ?? 'draft';

        if ($request->hasFile('thumbnail')) {
            if ($product->thumbnail && Storage::disk('public')->exists($product->thumbnail)) {
                Storage::disk('public')->delete($product->thumbnail);
            }

            $validated['thumbnail'] = $request->file('thumbnail')->store('products/thumbnails', 'public');
        } else {
            unset($validated['thumbnail']);
        }

        if ($request->hasFile('images')) {
            $newImages = collect($request->file('images'))
                ->map(fn (UploadedFile $file): string => $file->store('products/gallery', 'public'))
                ->all();

            $validated['images'] = array_merge($product->images ?? [], $newImages);
        } else {
            unset($validated['images']);
        }

        $product->update($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        Gate::authorize('delete', $product);

        $thumbnail = $product->thumbnail;
        if ($thumbnail && Storage::disk('public')->exists($thumbnail)) {
            Storage::disk('public')->delete($thumbnail);
        }

        foreach ($product->images ?? [] as $img) {
            if (Storage::disk('public')->exists($img)) {
                Storage::disk('public')->delete($img);
            }
        }

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
}
