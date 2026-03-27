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
                                            <div class="flex items-center gap-1">
                                                <h3 class="font-medium text-gray-900 text-sm truncate">{{ $vendor->name }}</h3>
                                                @if($vendor->is_preferred)
                                                    <svg class="w-4 h-4 text-amber-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                    </svg>
                                                @endif
                                            </div>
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
