<x-layout title="Vendor">
    <div class="bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex-1">
                <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <h1 class="text-xl font-bold text-gray-900">Semua Vendor</h1>
                        <div class="flex items-center gap-2">
                            <span class="text-sm text-gray-500">{{ $vendors->total() }} vendor</span>
                            @if(request('q'))
                                <span class="text-sm text-amber-600">- Pencarian: "{{ request('q') }}"</span>
                            @endif
                        </div>
                    </div>
                </div>

                @if($vendors->isEmpty())
                    <div class="bg-white rounded-lg shadow-sm p-8 text-center">
                        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Vendor tidak ditemukan</h3>
                        <p class="text-gray-500">Coba ubah kata kunci pencarian.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($vendors as $vendor)
                            <a href="{{ route('vendor', $vendor->slug) }}" class="group bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-all duration-200">
                                <div class="p-6">
                                    <div class="flex items-start gap-4">
                                        <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                                            @if($vendor->logo_url)
                                                <img src="{{ $vendor->logo_url }}" alt="{{ $vendor->name }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                                </svg>
                                            @endif
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center gap-2">
                                                <h3 class="font-semibold text-gray-900 text-lg group-hover:text-amber-600 transition-colors">{{ $vendor->name }}</h3>
                                                @if($vendor->is_preferred)
                                                    <svg class="w-5 h-5 text-amber-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                    </svg>
                                                @endif
                                            </div>
                                            <p class="text-sm text-gray-500 mt-1">{{ $vendor->city }}</p>
                                        </div>
                                    </div>
                                    
                                    @if($vendor->description)
                                        <p class="text-sm text-gray-600 mt-4 line-clamp-3">{{ $vendor->description }}</p>
                                    @endif

                                    <div class="mt-4 pt-4 border-t border-gray-100">
                                        @if($vendor->phone)
                                            <div class="flex items-center gap-2 text-sm text-gray-500">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                                </svg>
                                                <span>{{ $vendor->phone }}</span>
                                            </div>
                                        @endif
                                        @if($vendor->contact_email)
                                            <div class="flex items-center gap-2 text-sm text-gray-500 mt-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                                </svg>
                                                <span>{{ $vendor->contact_email }}</span>
                                            </div>
                                        @endif
                                        @if($vendor->website)
                                            <div class="flex items-center gap-2 text-sm text-gray-500 mt-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                                                </svg>
                                                <span>{{ $vendor->website }}</span>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="mt-4 flex items-center justify-between">
                                        <span class="text-xs text-gray-400">{{ $vendor->products_count ?? 0 }} produk</span>
                                        <span class="text-amber-600 text-sm font-medium group-hover:underline">Lihat Detail</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <div class="mt-8 flex justify-center">
                        {{ $vendors->withQueryString()->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layout>
