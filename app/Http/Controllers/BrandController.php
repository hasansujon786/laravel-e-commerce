<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BrandController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search', '', true)->trim()->toString();

        $brands = Brand::query()
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('brands.index', [
            'brands' => $brands,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('brands.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'slug' => ['required', 'string', 'max:255', Rule::unique('brands', 'slug')],
                'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ],
            [
                'image.required' => 'Please upload a brand logo.',
                'image.image' => 'The uploaded file must be a valid image.',
                'image.mimes' => 'Only JPG, JPEG, PNG, and WebP images are allowed.',
                'image.max' => 'The brand image must not be larger than 2MB.',
            ]
        );

        // 1. Store the uploaded file in storage/app/public/brands
        $path = $request->file('image')->store('brands', 'public');

        // 2. Replace the UploadedFile object with the saved relative path string e.g. "brands/abc123xyz.png"
        $validated['image'] = $path;

        // 3. Save the brand record
        Brand::create($validated);

        return redirect()->route('brands.index')->with('status', 'Brand created.');
    }

    public function edit(Brand $brand): View
    {
        return view('brands.edit', [
            'brand' => $brand,
        ]);
    }

    public function update(Request $request, Brand $brand): RedirectResponse
    {
        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'slug' => ['required', 'string', 'max:255', Rule::unique('brands', 'slug')->ignore($brand->getKey())],
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ],
            [
                'image.image' => 'The uploaded file must be a valid image.',
                'image.mimes' => 'Only JPG, JPEG, PNG, and WebP images are allowed.',
                'image.max' => 'The brand image must not be larger than 2MB.',
            ]
        );

        if ($request->hasFile('image')) {
            // 1. Delete the old image file if it exists
            if ($brand->image && Storage::disk('public')->exists($brand->image)) {
                Storage::disk('public')->delete($brand->image);
            }

            // 2. Store the new image and set its path in $validated
            $validated['image'] = $request->file('image')->store('brands', 'public');
        } else {
            // 3. Keep the existing image path in the database untouched
            unset($validated['image']);
        }

        $brand->update($validated);

        return redirect()->route('brands.index')->with('status', 'Brand updated.');
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        if ($brand->image && Storage::disk('public')->exists($brand->image)) {
            Storage::disk('public')->delete($brand->image);
        }
        $brand->delete();

        return redirect()->route('brands.index')->with('status', 'Brand deleted.');
    }
}
