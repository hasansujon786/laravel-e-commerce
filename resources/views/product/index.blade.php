<x-main-layout>
    <div class="space-y-4">
        <x-top-status />

        <div class="flex items-center justify-between gap-4">
            <h1 class="text-xl font-semibold text-slate-100">Proudcts</h1>
            <a href="{{ route('products.create') }}"
                class="rounded-md bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-white">New
                Catgory</a>
        </div>

        <div class="overflow-x-auto rounded-lg border border-slate-700/60">
            <table class="min-w-full divide-y divide-slate-700/60 text-sm text-slate-300">
                <thead class="bg-slate-800/60 text-xs uppercase tracking-wider text-slate-400">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left">ID</th>
                        <th scope="col" class="px-4 py-3 text-left">Name</th>
                        <th scope="col" class="px-4 py-3 text-left">Slug</th>
                        <th scope="col" class="px-4 py-3 text-left">Thumbnail</th>
                        <th scope="col" class="px-4 py-3 text-left">Created At</th>
                        <th scope="col" class="px-4 py-3 text-left">Updated At</th>
                        <th scope="col" class="px-4 py-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70">
                    @forelse ($products as $product)
                        <tr>
                            <td class="px-4 py-3">{{ $product->id }}</td>
                            <td class="px-4 py-3">{{ $product->name }}</td>
                            <td class="px-4 py-3">{{ $product->slug }}</td>
                            <td class="px-4 py-3">
                                @if ($product->thumbnail)
                                    <img src="{{ Storage::url($product->thumbnail) }}" alt="{{ $product->name }}"
                                        class="h-10 w-10 rounded object-cover" />
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $product->created_at?->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-3">{{ $product->updated_at?->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @can('update', $product)
                                        <a href="{{ route('products.edit', $product) }}"
                                            class="text-slate-300 hover:text-white">Edit</a>
                                    @endcan

                                    @can('access-admin-panel')
                                        <form method="POST" action="{{ route('products.destroy', $product) }}"
                                            onsubmit="return confirm('Delete this category?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-400 hover:text-red-300">Delete</button>
                                        </form>
                                    @endcan

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-slate-500">No brands found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-main-layout>
