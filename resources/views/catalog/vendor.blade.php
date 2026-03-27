<x-layout :title="$vendor->name">
    <div class="bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <nav class="text-sm mb-6 flex items-center gap-2">
                <a href="{{ route('home') }}" class="text-gray-500 hover:text-amber-600">Beranda</a>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <span class="text-gray-900">{{ $vendor->name }}</span>
            </nav>

            <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
                <div class="flex items-start gap-6">
                    <div class="w-24 h-24 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                        @if($vendor->logo_url)
                            <img src="{{ $vendor->logo_url }}" alt="{{ $vendor->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center gap-2">
                            <h1 class="text-2xl font-bold text-gray-900">{{ $vendor->name }}</h1>
                            @if($vendor->is_preferred)
                                <svg class="w-6 h-6 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                            @endif
                        </div>
                        @if($vendor->city)
                            <p class="text-gray-500 flex items-center gap-1 mt-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                {{ $vendor->city }}
                            </p>
                        @endif
                        @if($vendor->description)
                            <p class="text-gray-600 mt-2">{{ $vendor->description }}</p>
                        @endif
                        <div class="mt-4 flex flex-wrap gap-4 text-sm">
                            @if($vendor->address)
                                <p class="text-gray-500 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    {{ $vendor->address }}
                                </p>
                            @endif
                            @if($vendor->contact_email)
                                <p class="text-gray-500 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    <a href="mailto:{{ $vendor->contact_email }}" class="text-amber-600 hover:text-amber-700">{{ $vendor->contact_email }}</a>
                                </p>
                            @endif
                            @if($vendor->phone)
                                <p class="text-gray-500 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                    {{ $vendor->phone }}
                                </p>
                            @endif
                            @if($vendor->website)
                                <p class="text-gray-500 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                                    <a href="{{ $vendor->website }}" target="_blank" class="text-amber-600 hover:text-amber-700">{{ $vendor->website }}</a>
                                </p>
                            @endif
                        </div>

                        @if(($vendor->contacts && $vendor->contacts->isNotEmpty()) || ($vendor->specialities && $vendor->specialities->isNotEmpty()))
                            <div class="mt-6 pt-4 border-t border-gray-100">
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                    @if($vendor->contacts && $vendor->contacts->isNotEmpty())
                                        <div>
                                            <h3 class="text-sm font-semibold text-gray-900 mb-3">Kontak Person</h3>
                                            <div class="overflow-x-auto">
                                                <table class="min-w-full divide-y divide-gray-200">
                                                    <thead class="bg-gray-50">
                                                        <tr>
                                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Jabatan</th>
                                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Telepon</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="bg-white divide-y divide-gray-200">
                                                        @foreach($vendor->contacts as $contact)
                                                            <tr>
                                                                <td class="px-4 py-2 text-sm text-gray-900">{{ $contact->contact_name }}</td>
                                                                <td class="px-4 py-2 text-sm text-gray-500">{{ $contact->contact_title }}</td>
                                                                <td class="px-4 py-2 text-sm text-amber-600">
                                                                    @if($contact->contact_email)
                                                                        <a href="mailto:{{ $contact->contact_email }}">{{ $contact->contact_email }}</a>
                                                                    @endif
                                                                </td>
                                                                <td class="px-4 py-2 text-sm text-gray-500">{{ $contact->contact_phone }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    @endif

                                    @if($vendor->specialities && $vendor->specialities->isNotEmpty())
                                        <div>
                                            <h3 class="text-sm font-semibold text-gray-900 mb-3">Spesialisasi</h3>
                                            <div class="overflow-x-auto">
                                                <table class="min-w-full divide-y divide-gray-200">
                                                    <thead class="bg-gray-50">
                                                        <tr>
                                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama Spesialisasi</th>
                                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Deskripsi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="bg-white divide-y divide-gray-200">
                                                        @foreach($vendor->specialities as $speciality)
                                                            <tr>
                                                                <td class="px-4 py-2 text-sm text-gray-900">{{ $speciality->category->name ?? '-' }}</td>
                                                                <td class="px-4 py-2 text-sm text-gray-500">{{ $speciality->category->description ?? '-' }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-gray-900">Produk ({{ $products->total() }})</h2>
                </div>

                @if($products->isEmpty())
                    <div class="text-center py-8">
                        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        </svg>
                        <p class="text-gray-500">Tidak ada produk dari vendor ini.</p>
                    </div>
                @else
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($products as $product)
                            <a href="{{ route('product', $product->slug) }}" class="group bg-white border border-gray-100 rounded-lg overflow-hidden hover:shadow-md transition-all duration-200">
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
                                </div>
                            </a>
                        @endforeach
                    </div>

                    @if($products->hasPages())
                        <div class="mt-8 flex justify-center">
                            {{ $products->withQueryString()->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</x-layout>
