@csrf
@if ($isEditing)
    @method('PUT')
@endif

<div class="grid grid-cols-1 gap-6 md:grid-cols-2">
    {{-- Name --}}
    <div class="space-y-1">
        <label for="name" class="block text-sm font-medium text-slate-300">Name</label>
        <input id="name" name="name" type="text" autocomplete="off"
            value="{{ old('name', $product?->name) }}"
            class="w-full rounded-md border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500 @error('name') border-red-500 @enderror">
        @error('name')
            <p class="text-sm text-red-400">{{ $message }}</p>
        @enderror
    </div>

    {{-- Slug --}}
    <div class="space-y-1">
        <label for="slug" class="block text-sm font-medium text-slate-300">Slug</label>
        <input id="slug" name="slug" type="text" autocomplete="off"
            placeholder="Auto-generated if left blank"
            value="{{ old('slug', $product?->slug) }}"
            class="w-full rounded-md border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500 @error('slug') border-red-500 @enderror">
        @error('slug')
            <p class="text-sm text-red-400">{{ $message }}</p>
        @enderror
    </div>

    {{-- Regular Price --}}
    <div class="space-y-1">
        <label for="regular_price" class="block text-sm font-medium text-slate-300">Regular Price</label>
        <input id="regular_price" name="regular_price" type="number" step="0.01" min="0"
            value="{{ old('regular_price', $product?->regular_price) }}"
            class="w-full rounded-md border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500 @error('regular_price') border-red-500 @enderror">
        @error('regular_price')
            <p class="text-sm text-red-400">{{ $message }}</p>
        @enderror
    </div>

    {{-- Sale Price --}}
    <div class="space-y-1">
        <label for="sale_price" class="block text-sm font-medium text-slate-300">Sale Price</label>
        <input id="sale_price" name="sale_price" type="number" step="0.01" min="0"
            value="{{ old('sale_price', $product?->sale_price) }}"
            class="w-full rounded-md border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500 @error('sale_price') border-red-500 @enderror">
        @error('sale_price')
            <p class="text-sm text-red-400">{{ $message }}</p>
        @enderror
    </div>

    {{-- SKU --}}
    <div class="space-y-1">
        <label for="sku" class="block text-sm font-medium text-slate-300">SKU</label>
        <input id="sku" name="sku" type="text" autocomplete="off"
            value="{{ old('sku', $product?->sku) }}"
            class="w-full rounded-md border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500 @error('sku') border-red-500 @enderror">
        @error('sku')
            <p class="text-sm text-red-400">{{ $message }}</p>
        @enderror
    </div>

    {{-- Stock Quantity --}}
    <div class="space-y-1">
        <label for="stock_quantity" class="block text-sm font-medium text-slate-300">Stock Quantity</label>
        <input id="stock_quantity" name="stock_quantity" type="number" min="0"
            value="{{ old('stock_quantity', $product?->stock_quantity) }}"
            class="w-full rounded-md border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500 @error('stock_quantity') border-red-500 @enderror">
        @error('stock_quantity')
            <p class="text-sm text-red-400">{{ $message }}</p>
        @enderror
    </div>

    {{-- Stock Status --}}
    <div class="space-y-1">
        <label for="stock_status" class="block text-sm font-medium text-slate-300">Stock Status</label>
        <select id="stock_status" name="stock_status"
            class="w-full rounded-md border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-slate-100 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500 @error('stock_status') border-red-500 @enderror">
            <option value="instock" @selected(old('stock_status', $product?->stock_status) === 'instock')>In Stock</option>
            <option value="outofstock" @selected(old('stock_status', $product?->stock_status) === 'outofstock')>Out of Stock</option>
        </select>
        @error('stock_status')
            <p class="text-sm text-red-400">{{ $message }}</p>
        @enderror
    </div>

    {{-- Featured --}}
    <div class="space-y-1">
        <label for="featured" class="block text-sm font-medium text-slate-300">Featured</label>
        <select id="featured" name="featured"
            class="w-full rounded-md border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-slate-100 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500 @error('featured') border-red-500 @enderror">
            <option value="no" @selected(old('featured', $product?->featured ?? 'no') === 'no')>No</option>
            <option value="yes" @selected(old('featured', $product?->featured) === 'yes')>Yes</option>
        </select>
        @error('featured')
            <p class="text-sm text-red-400">{{ $message }}</p>
        @enderror
    </div>

    {{-- Brand --}}
    <div class="space-y-1">
        <label for="brand_id" class="block text-sm font-medium text-slate-300">Brand</label>
        <select id="brand_id" name="brand_id"
            class="w-full rounded-md border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-slate-100 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500 @error('brand_id') border-red-500 @enderror">
            <option value="">Select a brand</option>
            @foreach ($brands as $brand)
                <option value="{{ $brand->id }}" @selected(old('brand_id', $product?->brand_id) == $brand->id)>
                    {{ $brand->name }}
                </option>
            @endforeach
        </select>
        @error('brand_id')
            <p class="text-sm text-red-400">{{ $message }}</p>
        @enderror
    </div>

    {{-- Category --}}
    <div class="space-y-1">
        <label for="category_id" class="block text-sm font-medium text-slate-300">Category</label>
        <select id="category_id" name="category_id"
            class="w-full rounded-md border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-slate-100 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500 @error('category_id') border-red-500 @enderror">
            <option value="">Select a category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product?->category_id) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <p class="text-sm text-red-400">{{ $message }}</p>
        @enderror
    </div>

    {{-- Status --}}
    <div class="space-y-1">
        <label for="status" class="block text-sm font-medium text-slate-300">Status</label>
        <select id="status" name="status"
            class="w-full rounded-md border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-slate-100 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500 @error('status') border-red-500 @enderror">
            <option value="draft" @selected(old('status', $product?->status ?? 'draft') === 'draft')>Draft</option>
            <option value="published" @selected(old('status', $product?->status) === 'published')>Published</option>
            <option value="archived" @selected(old('status', $product?->status) === 'archived')>Archived</option>
        </select>
        @error('status')
            <p class="text-sm text-red-400">{{ $message }}</p>
        @enderror
    </div>

    {{-- Product Image --}}
    <div class="space-y-1">
        <label for="image" class="block text-sm font-medium text-slate-300">Product Image</label>
        <input id="image" name="image" type="file" accept="image/*"
            class="w-full rounded-md border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-slate-100 file:mr-3 file:rounded file:border-0 file:bg-slate-800 file:px-2.5 file:py-1 file:text-xs file:font-medium file:text-slate-200 hover:file:bg-slate-700 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500 @error('image') border-red-500 @enderror">
        @error('image')
            <p class="text-sm text-red-400">{{ $message }}</p>
        @enderror

        @if (isset($product) && $product->image)
            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}"
                class="mt-3 h-28 w-28 rounded-md border border-slate-700 object-cover" />
        @endif
    </div>

    {{-- Short Description (Full Width) --}}
    <div class="space-y-1 md:col-span-2">
        <label for="short_description" class="block text-sm font-medium text-slate-300">Short Description</label>
        <input id="short_description" name="short_description" type="text" autocomplete="off"
            value="{{ old('short_description', $product?->short_description) }}"
            class="w-full rounded-md border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500 @error('short_description') border-red-500 @enderror">
        @error('short_description')
            <p class="text-sm text-red-400">{{ $message }}</p>
        @enderror
    </div>

    {{-- Description (Full Width) --}}
    <div class="space-y-1 md:col-span-2">
        <label for="description" class="block text-sm font-medium text-slate-300">Description</label>
        <textarea id="description" name="description" rows="4"
            class="w-full rounded-md border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500 @error('description') border-red-500 @enderror">{{ old('description', $product?->description) }}</textarea>
        @error('description')
            <p class="text-sm text-red-400">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-6 flex items-center gap-3">
    <button type="submit"
        class="rounded-md bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-white">
        {{ $isEditing ? 'Update product' : 'Create product' }}
    </button>
    <a href="{{ route('products.index') }}" class="text-sm text-slate-400 hover:text-slate-200">Cancel</a>
</div>
