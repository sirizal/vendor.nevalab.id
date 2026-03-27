<x-layout :title="$product->name">
    <div class="bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <nav class="text-sm mb-6 flex items-center gap-2">
                <a href="{{ route('home') }}" class="text-gray-500 hover:text-amber-600">Beranda</a>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <a href="{{ route('catalog') }}" class="text-gray-500 hover:text-amber-600">Katalog</a>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <a href="{{ route('catalog', ['category' => $product->category->slug]) }}" class="text-gray-500 hover:text-amber-600">{{ $product->category->name }}</a>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <span class="text-gray-900">{{ $product->name }}</span>
            </nav>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div>
                        <div class="bg-gray-100 rounded-lg overflow-hidden">
                            @if($product->primaryImage)
                                <img src="{{ $product->primaryImage->image_path }}" alt="{{ $product->name }}" class="w-full aspect-square object-cover">
                            @else
                                <div class="w-full aspect-square flex items-center justify-center text-gray-400">
                                    <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        @if($product->images->count() > 1)
                            <div class="mt-4 grid grid-cols-4 gap-2">
                                @foreach($product->images as $image)
                                    <img src="{{ $image->image_path }}" alt="" class="w-full aspect-square object-cover rounded border-2 {{ $image->is_primary ? 'border-amber-500' : 'border-transparent' }}">
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">{{ $product->category->name ?? 'Uncategorized' }}</p>
                        @if($product->brand)
                            <p class="text-sm text-gray-500 mt-1">{{ $product->brand->name }}</p>
                        @endif
                        <h1 class="text-2xl lg:text-3xl font-bold mt-2 text-gray-900">{{ $product->name }}</h1>
                        <p class="text-2xl font-semibold text-amber-600 mt-4">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        @if($product->unit)
                            <p class="text-gray-500 mt-1">per {{ $product->unit }}</p>
                        @endif

                        <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                            <p class="text-sm text-gray-500 mb-1">Penyedia</p>
                            <a href="{{ route('vendor', $product->vendor->slug) }}" class="text-amber-600 hover:text-amber-700 font-medium text-lg">
                                {{ $product->vendor->name ?? '' }}
                            </a>
                        </div>

                        @if($product->description)
                            <div class="mt-6">
                                <h2 class="text-lg font-semibold mb-2 text-gray-900">Deskripsi</h2>
                                <p class="text-gray-600 whitespace-pre-line">{{ $product->description }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            @if($relatedProducts->isNotEmpty())
                <div class="mt-12">
                    <h2 class="text-xl font-bold mb-6 text-gray-900">Produk Terkait</h2>
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($relatedProducts as $related)
                            <a href="{{ route('product', $related->slug) }}" class="group bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-all duration-200">
                                <div class="aspect-square bg-gray-100 overflow-hidden">
                                    @if($related->primaryImage)
                                        <img src="{{ $related->primaryImage->image_path }}" alt="{{ $related->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="p-3">
                                    <p class="text-xs text-gray-500 truncate">{{ $related->category->name ?? 'Uncategorized' }}</p>
                                    <h3 class="font-medium text-gray-900 text-sm mt-1 line-clamp-2">{{ $related->name }}</h3>
                                    <p class="text-amber-600 font-semibold text-sm mt-2">Rp {{ number_format($related->price, 0, ',', '.') }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-layout>
