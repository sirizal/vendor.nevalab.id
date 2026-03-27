<x-layout title="Request Submitted">
    <div class="bg-gray-50">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="bg-white rounded-lg shadow-sm p-8 text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                
                <h1 class="text-2xl font-bold text-gray-900 mb-2">Request Berhasil Dikirim!</h1>
                <p class="text-gray-600 mb-6">Terima kasih telah mengajukan request vendor. Tim kami akan memproses request Anda.</p>
                
                @if($requestNo)
                    <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 mb-6">
                        <p class="text-sm text-gray-600">Nomor Request Anda:</p>
                        <p class="text-xl font-bold text-amber-700">{{ $requestNo }}</p>
                    </div>
                @endif
                
                <div class="flex justify-center gap-4">
                    <a href="{{ route('home') }}" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Kembali ke Beranda
                    </a>
                    <a href="{{ route('request.form') }}" class="px-4 py-2 bg-amber-500 text-white rounded-md text-sm font-medium hover:bg-amber-600">
                        Ajukan Request Baru
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layout>
