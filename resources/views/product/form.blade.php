@csrf
@if ($isEditing)
    @method('PUT')
@endif

<x-validation-errors />


<div class="grid grid-cols-1 gap-6 md:grid-cols-2">
    {{-- Name --}}
    <x-input name="name" label="Name" autocomplete="off" :value="$product?->name"  />

    {{-- Slug --}}
    <x-input name="slug" label="Slug" autocomplete="off" placeholder="Auto-generated if left blank" :value="$product?->slug" />

    {{-- Regular Price --}}
    <x-input name="regular_price" label="Regular Price" type="number" step="0.01" min="0" :value="$product?->regular_price" />

    {{-- Sale Price --}}
    <x-input name="sale_price" label="Sale Price" type="number" step="0.01" min="0" :value="$product?->sale_price" />

    {{-- SKU --}}
    <x-input name="sku" label="SKU" autocomplete="off" :value="$product?->sku" />

    {{-- Stock Quantity --}}
    <x-input name="stock_quantity" label="Stock Quantity" type="number" min="0" :value="$product?->stock_quantity" />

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

    {{-- Thumbnail --}}
    <div class="space-y-1 md:col-span-2">
        <label for="thumbnail" class="block text-sm font-medium text-slate-300">Thumbnail</label>
        <input id="thumbnail" name="thumbnail" type="file" accept="image/*"
            class="w-full rounded-md border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-slate-100 file:mr-3 file:rounded file:border-0 file:bg-slate-800 file:px-2.5 file:py-1 file:text-xs file:font-medium file:text-slate-200 hover:file:bg-slate-700 @error('thumbnail') border-red-500 @enderror">
        <img id="thumbnail-preview" alt="Thumbnail preview"
            @if ($product?->thumbnail) src="{{ Storage::url($product->thumbnail) }}" @else hidden @endif
            class="h-28 w-28 rounded-md border border-slate-700 object-cover" />
        @error('thumbnail')
            <p class="text-sm text-red-400">{{ $message }}</p>
        @enderror
    </div>

    {{-- Gallery Images --}}
    <div class="space-y-3 md:col-span-2">
        <div class="flex items-center justify-between gap-3">
            <label for="images" class="block text-sm font-medium text-slate-300">Gallery Images</label>
            <button type="button" id="add-gallery-image"
                class="rounded-md border border-slate-700 bg-slate-800 px-2.5 py-1 text-xs font-medium text-slate-200 hover:bg-slate-700 disabled:cursor-not-allowed disabled:opacity-50">
                Add another image
            </button>
        </div>

        <div id="gallery-inputs" class="space-y-2">
            <div class="gallery-input-row flex items-start gap-2">
                <input id="images" name="images[]" type="file" accept="image/*" multiple
                    class="gallery-image-input w-full rounded-md border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-slate-100 file:mr-3 file:rounded file:border-0 file:bg-slate-800 file:px-2.5 file:py-1 file:text-xs file:font-medium file:text-slate-200 hover:file:bg-slate-700 @error('images.*') border-red-500 @enderror">
                <button type="button"
                    class="remove-gallery-image rounded-md border border-slate-700 px-2.5 py-2 text-sm text-red-400 hover:bg-slate-800"
                    aria-label="Remove image input" hidden>&times;</button>
            </div>
        </div>

        <div id="gallery-previews" class="flex flex-wrap gap-2" aria-live="polite">
            @foreach ($product?->images ?? [] as $image)
                <img src="{{ Storage::url($image) }}" alt="Existing gallery image" title="Existing image"
                    data-existing-preview class="h-16 w-16 rounded-md border border-slate-700 object-cover" />
            @endforeach
        </div>
        <p id="gallery-count" class="text-xs text-slate-500">0 of 10 images selected</p>

        @error('images.*')
            <p class="text-sm text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <script>
        (() => {
            const thumbnailInput = document.getElementById('thumbnail');
            const thumbnailPreview = document.getElementById('thumbnail-preview');
            const initialThumbnailSrc = thumbnailPreview.getAttribute('src');
            let thumbnailObjectUrl = null;

            thumbnailInput.addEventListener('change', () => {
                if (thumbnailObjectUrl) {
                    URL.revokeObjectURL(thumbnailObjectUrl);
                    thumbnailObjectUrl = null;
                }

                const file = thumbnailInput.files?.[0];

                if (!file) {
                    if (initialThumbnailSrc) {
                        thumbnailPreview.src = initialThumbnailSrc;
                        thumbnailPreview.hidden = false;
                    } else {
                        thumbnailPreview.removeAttribute('src');
                        thumbnailPreview.hidden = true;
                    }

                    return;
                }

                thumbnailObjectUrl = URL.createObjectURL(file);
                thumbnailPreview.src = thumbnailObjectUrl;
                thumbnailPreview.hidden = false;
            });

            const inputsContainer = document.getElementById('gallery-inputs');
            const addButton = document.getElementById('add-gallery-image');
            const previewsContainer = document.getElementById('gallery-previews');
            const countLabel = document.getElementById('gallery-count');
            const maxImages = 10; // Keep in sync with the server-side `images` validation rule.
            const existingPreviews = Array.from(previewsContainer.querySelectorAll('[data-existing-preview]'));
            let previewUrls = [];

            const allInputs = () => Array.from(inputsContainer.querySelectorAll('.gallery-image-input'));
            const selectedFiles = () => allInputs().flatMap((input) => Array.from(input.files ?? []));

            const renderPreviews = () => {
                previewUrls.forEach((url) => URL.revokeObjectURL(url));
                previewUrls = [];
                previewsContainer.replaceChildren(
                    ...existingPreviews.map((preview) => preview.cloneNode(true))
                );

                const files = selectedFiles();

                files.forEach((file) => {
                    const url = URL.createObjectURL(file);
                    previewUrls.push(url);

                    const image = document.createElement('img');
                    image.src = url;
                    image.alt = file.name;
                    image.title = file.name;
                    image.className = 'h-16 w-16 rounded-md border border-slate-700 object-cover';
                    previewsContainer.append(image);
                });

                const totalImages = existingPreviews.length + files.length;

                countLabel.textContent = `${totalImages} of ${maxImages} images selected`;
                addButton.disabled = totalImages >= maxImages;
            };

            addButton.addEventListener('click', () => {
                const row = inputsContainer.querySelector('.gallery-input-row').cloneNode(true);
                const input = row.querySelector('.gallery-image-input');

                input.value = '';
                input.removeAttribute('id');
                input.setAttribute('aria-label', 'Additional gallery images');
                row.querySelector('.remove-gallery-image').hidden = false;

                inputsContainer.append(row);
            });

            inputsContainer.addEventListener('change', (event) => {
                if (event.target.matches('.gallery-image-input')) {
                    renderPreviews();
                }
            });

            inputsContainer.addEventListener('click', (event) => {
                const removeButton = event.target.closest('.remove-gallery-image');

                if (!removeButton) {
                    return;
                }

                removeButton.closest('.gallery-input-row').remove();
                renderPreviews();
            });

            renderPreviews();
        })();
    </script>

    {{-- Short Description (Full Width) --}}
    <x-input name="short_description" label="Short Description" autocomplete="off" :value="$product?->short_description" wrapper-class="md:col-span-2" />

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
