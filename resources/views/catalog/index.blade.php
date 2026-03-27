<x-layout title="Katalog">
    <div class="bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex flex-col lg:flex-row gap-8">
                <aside class="lg:w-64 flex-shrink-0">
                    <div class="bg-white rounded-lg shadow-sm p-4">
                        <h2 class="text-lg font-semibold mb-4 text-gray-900">Kategori</h2>
                        <ul class="space-y-1">
                            <li>
                                <a href="{{ route('catalog') }}" 
                                   class="flex items-center justify-between px-3 py-2 rounded-md text-sm {{ !request('category') ? 'bg-amber-100 text-amber-900 font-medium' : 'text-gray-600 hover:bg-gray-100' }}">
                                    Semua Produk
                                </a>
                            </li>
                            @foreach($categories as $category)
                                <li>
                                    <a href="{{ route('catalog', ['category' => $category->slug]) }}"
                                       class="flex items-center justify-between px-3 py-2 rounded-md text-sm {{ $selectedCategory?->slug === $category->slug ? 'bg-amber-100 text-amber-900 font-medium' : 'text-gray-600 hover:bg-gray-100' }}">
                                        <span class="truncate">{{ $category->name }}</span>
                                        <span class="text-xs text-gray-400">{{ $category->products_count }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </aside>

                <div class="flex-1">
                    <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <h1 class="text-xl font-bold text-gray-900">
                                @if($selectedCategory)
                                    {{ $selectedCategory->name }}
                                @else
                                    Semua Produk
                                @endif
                            </h1>
                            <div class="flex items-center gap-2">
                                <span class="text-sm text-gray-500">{{ $products->total() }} produk</span>
                                @if(request('q'))
                                    <span class="text-sm text-amber-600">- Pencarian: "{{ request('q') }}"</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($products->isEmpty())
                        <div class="bg-white rounded-lg shadow-sm p-8 text-center">
                            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Produk tidak ditemukan</h3>
                            <p class="text-gray-500">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                        </div>
                    @else
                        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                            @foreach($products as $product)
                                <a href="{{ route('product', $product->slug) }}" class="group bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-all duration-200">
                                    <div class="aspect-square bg-gray-100 overflow-hidden">
                                        @if($product->primaryImage)
                                            <img src="{{ $product->primaryImage->image_path }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="p-3">
                                        <p class="text-xs text-gray-500 truncate">{{ $product->category->name ?? 'Uncategorized' }}</p>
                                        <h3 class="font-medium text-gray-900 text-sm mt-1 line-clamp-2">{{ $product->name }}</h3>
                                        <p class="text-amber-600 font-semibold text-sm mt-2">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                        <p class="text-xs text-gray-500 mt-1 truncate">{{ $product->vendor->name ?? '' }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>

                        <div class="mt-8 flex justify-center">
                            {{ $products->withQueryString()->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-layout>
