@props(['title' => 'Home'])

<x-layout :title="$title">
    <div class="bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            @if($banners->count() > 0)
                <div class="relative w-full h-48 lg:h-64 rounded-lg overflow-hidden bg-gray-200" x-data="bannerSlider({{ $banners->count() }})">
                    <div class="relative w-full h-full">
                        @foreach($banners as $index => $banner)
                            <div x-show="currentSlide === {{ $index }}"
                                 x-transition:enter="transition ease-out duration-300"
                                 x-transition:enter-start="opacity-0 transform translate-x-full"
                                 x-transition:enter-end="opacity-100 transform translate-x-0"
                                 x-transition:leave="transition ease-in duration-300"
                                 x-transition:leave-start="opacity-100 transform translate-x-0"
                                 x-transition:leave-end="opacity-0 transform -translate-x-full"
                                 class="absolute inset-0 w-full h-full">
                                <a href="{{ $banner->link ?? '#' }}" class="block w-full h-full">
                                    <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="w-full h-full object-cover">
                                </a>
                            </div>
                        @endforeach
                    </div>
                    
                    @if($banners->count() > 1)
                        <button @click="prevSlide()" class="absolute left-2 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/80 hover:bg-white rounded-full flex items-center justify-center shadow-lg transition-colors">
                            <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </button>
                        <button @click="nextSlide()" class="absolute right-2 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/80 hover:bg-white rounded-full flex items-center justify-center shadow-lg transition-colors">
                            <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                        
                        <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex gap-2">
                            @foreach($banners as $index => $banner)
                                <button @click="goToSlide({{ $index }})"
                                        :class="currentSlide === {{ $index }} ? 'bg-amber-500' : 'bg-white/60 hover:bg-white'"
                                        class="w-2.5 h-2.5 rounded-full transition-colors">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                <div class="bg-gray-200 rounded-lg h-48 lg:h-64 flex items-center justify-center text-gray-500">
                    Tidak ada banner tersedia
                </div>
            @endif
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- <div class="mb-12">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-900">Produk Bersertifikat TKDN</h2>
                    <a href="{{ route('catalog') }}" class="text-sm text-amber-600 hover:text-amber-700 font-medium flex items-center gap-1">
                        Lihat Semua
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
                
                @if($tkdnProducts->isEmpty())
                    <p class="text-gray-500 text-center py-8">Tidak ada produk TKDN tersedia.</p>
                @else
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($tkdnProducts as $product)
                            <a href="{{ route('product', $product->slug) }}" class="group bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-all duration-200">
                                <div class="aspect-square bg-gray-100 overflow-hidden relative">
                                    @if($product->primaryImage)
                                        <img src="{{ $product->primaryImage->image_path }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="absolute top-2 left-2 bg-green-600 text-white text-xs px-2 py-1 rounded">
                                        TKDN
                                    </div>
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
                @endif
            </div> -->

            <!-- <div class="mb-12">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-900">Produk dalam Negeri dari UMKK</h2>
                    <a href="{{ route('catalog') }}" class="text-sm text-amber-600 hover:text-amber-700 font-medium flex items-center gap-1">
                        Lihat Semua
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
                
                @if($umkkProducts->isEmpty() && $tkdnProducts->isNotEmpty())
                    <p class="text-gray-500 text-center py-8">Tidak ada produk UMKK tersedia.</p>
                @elseif($umkkProducts->isEmpty())
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($tkdnProducts as $product)
                            <a href="{{ route('product', $product->slug) }}" class="group bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-all duration-200">
                                <div class="aspect-square bg-gray-100 overflow-hidden relative">
                                    @if($product->primaryImage)
                                        <img src="{{ $product->primaryImage->image_path }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="absolute top-2 left-2 bg-blue-600 text-white text-xs px-2 py-1 rounded">
                                        UMKK
                                    </div>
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
                @else
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($umkkProducts as $product)
                            <a href="{{ route('product', $product->slug) }}" class="group bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-all duration-200">
                                <div class="aspect-square bg-gray-100 overflow-hidden relative">
                                    @if($product->primaryImage)
                                        <img src="{{ $product->primaryImage->image_path }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="absolute top-2 left-2 bg-blue-600 text-white text-xs px-2 py-1 rounded">
                                        UMKK
                                    </div>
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
                @endif
            </div> -->

            <!-- <div class="mb-12">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-900">Produk Konsolidasi</h2>
                    <a href="{{ route('catalog') }}" class="text-sm text-amber-600 hover:text-amber-700 font-medium flex items-center gap-1">
                        Lihat Semua
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
                
                @if($konsolidasiProducts->isEmpty() && $allProducts->isNotEmpty())
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($allProducts->take(4) as $product)
                            <a href="{{ route('product', $product->slug) }}" class="group bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-all duration-200">
                                <div class="aspect-square bg-gray-100 overflow-hidden relative">
                                    @if($product->primaryImage)
                                        <img src="{{ $product->primaryImage->image_path }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="absolute top-2 left-2 bg-purple-600 text-white text-xs px-2 py-1 rounded">
                                        Konsolidasi
                                    </div>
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
                @elseif($konsolidasiProducts->isEmpty())
                    <p class="text-gray-500 text-center py-8">Tidak ada produk konsolidasi tersedia.</p>
                @else
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($konsolidasiProducts as $product)
                            <a href="{{ route('product', $product->slug) }}" class="group bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-all duration-200">
                                <div class="aspect-square bg-gray-100 overflow-hidden relative">
                                    @if($product->primaryImage)
                                        <img src="{{ $product->primaryImage->image_path }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="absolute top-2 left-2 bg-purple-600 text-white text-xs px-2 py-1 rounded">
                                        Konsolidasi
                                    </div>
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
                @endif
            </div> -->

            @if(!$hasProducts && $vendors->isNotEmpty())
                <div class="mb-12">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-gray-900">Vendor Terdaftar</h2>
                        <a href="{{ route('vendors') }}" class="text-sm text-amber-600 hover:text-amber-700 font-medium flex items-center gap-1">
                            Lihat Semua
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                    
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($vendors as $vendor)
                            <a href="{{ route('vendor', $vendor->slug) }}" class="group bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-all duration-200">
                                <div class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                                            @if($vendor->logo_url)
                                                <img src="{{ $vendor->logo_url }}" alt="{{ $vendor->name }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                                </svg>
                                            @endif
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h3 class="font-medium text-gray-900 text-sm truncate">{{ $vendor->name }}</h3>
                                            <p class="text-xs text-gray-500 truncate">{{ $vendor->city }}</p>
                                        </div>
                                    </div>
                                    @if($vendor->description)
                                        <p class="text-xs text-gray-600 mt-3 line-clamp-2">{{ $vendor->description }}</p>
                                    @endif
                                    <div class="mt-3 flex items-center justify-between">
                                        <span class="text-xs text-gray-400">{{ $vendor->products_count }} produk</span>
                                        <span class="text-amber-600 text-xs font-medium group-hover:underline">Lihat</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-layout>
