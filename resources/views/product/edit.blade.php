<x-main-layout>
    <div class="max-w-xl space-y-4">
        <h1 class="text-xl font-semibold text-slate-100">Create product</h1>

        <form method="POST" action="{{ route('products.update', $product) }}" class="space-y-6" enctype="multipart/form-data">
            @include('product.form', [
                'product' => $product,
                'isEditing' => true,
            ])
        </form>
    </div>
</x-main-layout>
