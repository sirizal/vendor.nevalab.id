<x-layout title="Request Vendor">
    <div class="bg-gray-50">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h1 class="text-2xl font-bold text-gray-900 mb-6">Request Vendor</h1>

                <!-- Progress Steps -->
                <div class="mb-8">
                    <div class="flex items-center justify-between">
                        @for($i = 1; $i <= 10; $i++)
                            <div class="flex flex-col items-center">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-medium {{ $step >= $i ? 'bg-amber-500 text-white' : 'bg-gray-200 text-gray-500' }}">
                                    {{ $i }}
                                </div>
                                <span class="text-xs mt-1 text-gray-500 hidden sm:block">{{ match($i) {
                                    1 => 'Info',
                                    2 => 'Kategori',
                                    3 => 'Proyek',
                                    4 => 'Budget',
                                    5 => 'Luas',
                                    6 => 'Risiko',
                                    7 => 'Lisensi',
                                    8 => 'Waktu',
                                    9 => 'File',
                                    10 => 'Selesai',
                                } }}</span>
                            </div>
                            @if($i < 10)
                                <div class="flex-1 h-0.5 {{ $step > $i ? 'bg-amber-500' : 'bg-gray-200' }} mx-2"></div>
                            @endif
                        @endfor
                    </div>
                </div>

                <form action="{{ route('request.store', ['step' => $step]) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- Step 1: Personal Info -->
                    @if($step === 1)
                        <div class="space-y-4">
                            <h2 class="text-lg font-semibold text-gray-900">Informasi Personal</h2>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama *</label>
                                <input type="text" name="user_name" value="{{ old('user_name', $formData['user_name'] ?? '') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Jabatan *</label>
                                <input type="text" name="user_position" value="{{ old('user_position', $formData['user_position'] ?? '') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Key Account</label>
                                <input type="text" name="user_key_account" value="{{ old('user_key_account', $formData['user_key_account'] ?? '') }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Area *</label>
                                <input type="text" name="user_area" value="{{ old('user_area', $formData['user_area'] ?? '') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">No Telepon *</label>
                                <input type="text" name="user_phone" value="{{ old('user_phone', $formData['user_phone'] ?? '') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email *</label>
                                <input type="email" name="user_email" value="{{ old('user_email', $formData['user_email'] ?? '') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                            </div>
                        </div>
                    @endif

                    <!-- Step 2: Category -->
                    @if($step === 2)
                        <div class="space-y-4">
                            <h2 class="text-lg font-semibold text-gray-900">Pilih Kategori</h2>
                            
                            <div x-data="{ 
                                open: false, 
                                selectedId: '{{ old('category_id', $formData['category_id'] ?? '') }}',
                                selectedName: '',
                                search: '',
                                categories: [
                                    @foreach($categories as $category)
                                    { id: '{{ $category->id }}', name: '{{ $category->name }}', description: '{{ $category->description }}' },
                                    @endforeach
                                ],
                                init() {
                                    const selected = this.categories.find(c => c.id == this.selectedId);
                                    if (selected) this.selectedName = selected.name + (selected.description ? ' - ' + selected.description : '');
                                },
                                get filteredCategories() {
                                    if (this.search === '') return this.categories;
                                    return this.categories.filter(c => 
                                        c.name.toLowerCase().includes(this.search.toLowerCase()) ||
                                        (c.description && c.description.toLowerCase().includes(this.search.toLowerCase()))
                                    );
                                },
                                selectCategory(id, name, description) {
                                    this.selectedId = id;
                                    this.selectedName = name + (description ? ' - ' + description : '');
                                    this.open = false;
                                    this.search = '';
                                }
                            }">
                                <label class="block text-sm font-medium text-gray-700">Kategori Vendor *</label>
                                <div class="relative mt-1">
                                    <button type="button" @click="open = !open" 
                                        class="relative w-full cursor-pointer rounded-md border border-gray-300 bg-white py-2 pl-3 pr-10 text-left shadow-sm focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500 sm:text-sm">
                                        <span x-text="selectedName || '-- Pilih Kategori --'"></span>
                                        <span class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none">
                                            <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M10 3a1 1 0 01.707.293l3 3a1 1 0 01-1.414 1.414L10 5.414 7.707 7.707a1 1 0 01-1.414-1.414l3-3A1 1 0 0110 3zm-3.707 9.293a1 1 0 011.414 0L10 14.586l2.293-2.293a1 1 0 011.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </span>
                                    </button>
                                    <div x-show="open" @click.outside="open = false" 
                                        class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                        <input type="text" x-model="search" placeholder="Cari kategori..." 
                                            class="w-full border-b border-gray-200 px-3 py-2 text-sm focus:outline-none">
                                        <template x-for="category in filteredCategories" :key="category.id">
                                            <div @click="selectCategory(category.id, category.name, category.description)" 
                                                :class="selectedId == category.id ? 'bg-amber-100 text-amber-900' : 'text-gray-900'"
                                                class="cursor-pointer select-none px-3 py-2 hover:bg-amber-50">
                                                <span x-text="category.name"></span>
                                                <span class="text-xs text-gray-500" x-text="category.description ? ' - ' + category.description : ''"></span>
                                            </div>
                                        </template>
                                        <div x-show="filteredCategories.length === 0" class="px-3 py-2 text-sm text-gray-500">
                                            Tidak ada kategori ditemukan
                                        </div>
                                    </div>
                                    <input type="hidden" name="category_id" :value="selectedId">
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Step 3: Project Info -->
                    @if($step === 3)
                        <div class="space-y-4">
                            <h2 class="text-lg font-semibold text-gray-900">Informasi Proyek</h2>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Project *</label>
                                <input type="text" name="project_name" value="{{ old('project_name', $formData['project_name'] ?? '') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Detail Scope Pekerjaan *</label>
                                <textarea name="project_scope" rows="3" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">{{ old('project_scope', $formData['project_scope'] ?? '') }}</textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Lokasi Pekerjaan *</label>
                                <input type="text" name="project_location" value="{{ old('project_location', $formData['project_location'] ?? '') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Kota Proyek</label>
                                <input type="text" name="project_city" value="{{ old('project_city', $formData['project_city'] ?? '') }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tipe Request *</label>
                                <select name="request_type" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                                    <option value="">-- Pilih Tipe --</option>
                                    <option value="Sourcing Supplier" {{ old('request_type', $formData['request_type'] ?? '') == 'Sourcing Supplier' ? 'selected' : '' }}>Sourcing Supplier</option>
                                    <option value="Penawaran Harga" {{ old('request_type', $formData['request_type'] ?? '') == 'Penawaran Harga' ? 'selected' : '' }}>Penawaran Harga</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Estimasi Budget Kontrak (IDR) *</label>
                                <input type="text" name="budget" value="{{ old('budget', $formData['budget'] ?? '') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                            </div>

                            <div x-data="{ hasCompetitor: {{ old('has_competitor', $formData['has_competitor'] ?? false) ? 'true' : 'false' }} }">
                                <label class="flex items-center">
                                    <input type="checkbox" name="has_competitor" value="1" {{ old('has_competitor', $formData['has_competitor'] ?? false) ? 'checked' : '' }}
                                        class="rounded border-gray-300 text-amber-600 focus:ring-amber-500"
                                        x-model="hasCompetitor">
                                    <span class="ml-2 text-sm text-gray-700">Apakah ada kompetitor lain selain ISS?</span>
                                </label>

                                <div x-show="hasCompetitor" x-cloak>
                                    <label class="block text-sm font-medium text-gray-700">Detail Kompetitor</label>
                                    <textarea name="competitor_details" rows="2"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">{{ old('competitor_details', $formData['competitor_details'] ?? '') }}</textarea>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Step 4: Budget Logic -->
                    @if($step === 4)
                        <div class="space-y-4">
                            <h2 class="text-lg font-semibold text-gray-900">Informasi Vendor Referensi</h2>
                            
                            @php
                                $budget = (float) old('budget', $formData['budget'] ?? 0);
                                $isBudgetLow = $budget < 110000000;
                            @endphp

                            @if($isBudgetLow)
                                <div class="bg-blue-50 border border-blue-200 rounded-md p-4">
                                    <p class="text-sm text-blue-700">Budget di bawah 110 juta - 1 quotation diperlukan</p>
                                </div>

                                <div>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="has_reference_vendor" value="1" {{ old('has_reference_vendor', $formData['has_reference_vendor'] ?? false) ? 'checked' : '' }}
                                            class="rounded border-gray-300 text-amber-600 focus:ring-amber-500"
                                            id="hasReferenceVendor">
                                        <span class="ml-2 text-sm text-gray-700">Apakah Anda memiliki vendor referensi?</span>
                                    </label>
                                </div>

                                <div id="referenceVendorFields" class="{{ old('has_reference_vendor', $formData['has_reference_vendor'] ?? false) ? '' : 'hidden' }} space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Nama Vendor</label>
                                        <input type="text" name="reference_vendor_name" value="{{ old('reference_vendor_name', $formData['reference_vendor_name'] ?? '') }}"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Nama PIC</label>
                                        <input type="text" name="reference_vendor_pic" value="{{ old('reference_vendor_pic', $formData['reference_vendor_pic'] ?? '') }}"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Telepon</label>
                                        <input type="text" name="reference_vendor_phone" value="{{ old('reference_vendor_phone', $formData['reference_vendor_phone'] ?? '') }}"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Email</label>
                                        <input type="email" name="reference_vendor_email" value="{{ old('reference_vendor_email', $formData['reference_vendor_email'] ?? '') }}"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                                    </div>
                                </div>
                            @else
                                <div class="bg-blue-50 border border-blue-200 rounded-md p-4">
                                    <p class="text-sm text-blue-700">
                                        @if($budget < 500000000)
                                            Budget antara 110 juta - 500 juta - 2 quotation diperlukan
                                        @else
                                            Budget di atas 500 juta - 3+ quotation diperlukan
                                        @endif
                                    </p>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Step 5: Coverage Area -->
                    @if($step === 5)
                        <div class="space-y-4">
                            <h2 class="text-lg font-semibold text-gray-900">Coverage Area Proyek</h2>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Luas Coverage Area (m²)</label>
                                <input type="number" name="coverage_area" value="{{ old('coverage_area', $formData['coverage_area'] ?? '') }}" step="0.01"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Volume</label>
                                <input type="number" name="volume" value="{{ old('volume', $formData['volume'] ?? '') }}" step="0.01"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Satuan Volume</label>
                                <input type="text" name="volume_unit" value="{{ old('volume_unit', $formData['volume_unit'] ?? '') }}" placeholder="Contoh: m², m³, unit, pcs, dll"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                            </div>
                        </div>
                    @endif

                    <!-- Step 6: High Risk Work -->
                    @if($step === 6)
                        <div class="space-y-4">
                            <h2 class="text-lg font-semibold text-gray-900">Risiko Tinggi Pekerjaan</h2>
                            
                            <p class="text-sm text-gray-600">Pekerjaan dengan risiko tinggi (bisa pilih lebih dari satu)</p>
                            
                            <div class="space-y-2">
                                @foreach($highRiskOptions as $option)
                                    <label class="flex items-center">
                                        <input type="checkbox" name="high_risk_works[]" value="{{ $option }}"
                                            {{ in_array($option, old('high_risk_works', $formData['high_risk_works'] ?? [])) ? 'checked' : '' }}
                                            class="rounded border-gray-300 text-amber-600 focus:ring-amber-500 high-risk-checkbox">
                                        <span class="ml-2 text-sm text-gray-700">{{ $option }}</span>
                                    </label>
                                @endforeach
                                
                                <div id="otherRiskField" class="{{ in_array('Other', old('high_risk_works', $formData['high_risk_works'] ?? [])) ? '' : 'hidden' }} ml-6 mt-2">
                                    <label class="block text-sm font-medium text-gray-700">Sebutkan risiko lainnya</label>
                                    <input type="text" name="high_risk_other" 
                                        value="{{ in_array('Other', old('high_risk_works', $formData['high_risk_works'] ?? [])) ? '' : '' }}"
                                        placeholder="Tuliskan risiko pekerjaan lainnya..."
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Step 7: Special License -->
                    @if($step === 7)
                        <div class="space-y-4">
                            <h2 class="text-lg font-semibold text-gray-900">Lisensi Khusus</h2>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Apakah membutuhkan lisensi khusus?</label>
                                <textarea name="special_license" rows="4" placeholder="Jelaskan lisensi yang dibutuhkan..."
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-amber-500 sm:text-sm px-3 py-2 border">{{ old('special_license', $formData['special_license'] ?? '') }}</textarea>
                            </div>
                        </div>
                    @endif

                    <!-- Step 8: Timeframe -->
                    @if($step === 8)
                        <div class="space-y-4">
                            <h2 class="text-lg font-semibold text-gray-900">Jadwal Waktu</h2>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Apakah ada tenggat waktu khusus?</label>
                                <input type="text" name="timeframe" value="{{ old('timeframe', $formData['timeframe'] ?? '') }}" placeholder="Contoh: 30 hari kerja, dll..."
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                            </div>
                        </div>
                    @endif

                    <!-- Step 9: Attachment -->
                    @if($step === 9)
                        <div class="space-y-4">
                            <h2 class="text-lg font-semibold text-gray-900">Informasi Tambahan</h2>
                            
                            <div x-data="{ hasBoq: '{{ old('has_boq', $formData['has_boq'] ?? '') }}' }">
                                <label class="block text-sm font-medium text-gray-700">Apakah sudah ada BOQ?</label>
                                <select name="has_boq" x-model="hasBoq"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                                    <option value="">-- Pilih --</option>
                                    <option value="1" {{ old('has_boq', $formData['has_boq'] ?? '') == '1' ? 'selected' : '' }}>Ya</option>
                                    <option value="0" {{ old('has_boq', $formData['has_boq'] ?? '') == '0' ? 'selected' : '' }}>Tidak</option>
                                </select>

                                <div x-show="hasBoq === '1'" x-cloak class="mt-4">
                                    <label class="block text-sm font-medium text-gray-700">Upload BOQ *</label>
                                    <input type="file" name="boq_file" accept=".pdf,.xls,.xlsx,.doc,.docx"
                                        class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100">
                                    <p class="mt-1 text-xs text-gray-500">PDF, Excel, Word max 10MB</p>
                                </div>

                                <div x-show="hasBoq === '0'" x-cloak class="mt-4 space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Alamat Survey</label>
                                        <input type="text" name="survey_address" value="{{ old('survey_address', $formData['survey_address'] ?? '') }}"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Nama Contact Survey</label>
                                        <input type="text" name="survey_contact_name" value="{{ old('survey_contact_name', $formData['survey_contact_name'] ?? '') }}"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">No Telepon Contact Survey</label>
                                        <input type="text" name="survey_contact_phone" value="{{ old('survey_contact_phone', $formData['survey_contact_phone'] ?? '') }}"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Tanggal Survey</label>
                                        <input type="date" name="survey_date" value="{{ old('survey_date', $formData['survey_date'] ?? '') }}"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                                    </div>
                                </div>
                            </div>

                            <div x-data="{ hasSla: '{{ old('has_sla', $formData['has_sla'] ?? '') }}' }">
                                <label class="block text-sm font-medium text-gray-700">Apakah ada SLA dengan Client?</label>
                                <select name="has_sla" x-model="hasSla"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                                    <option value="">-- Pilih --</option>
                                    <option value="1" {{ old('has_sla', $formData['has_sla'] ?? '') == '1' ? 'selected' : '' }}>Ya</option>
                                    <option value="0" {{ old('has_sla', $formData['has_sla'] ?? '') == '0' ? 'selected' : '' }}>Tidak</option>
                                </select>

                                <div x-show="hasSla === '1'" x-cloak class="mt-4">
                                    <label class="block text-sm font-medium text-gray-700">Nama Client (SLA)</label>
                                    <input type="text" name="sla_client" value="{{ old('sla_client', $formData['sla_client'] ?? '') }}"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Due Date</label>
                                <input type="date" name="due_date" value="{{ old('due_date', $formData['due_date'] ?? '') }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm px-3 py-2 border">
                            </div>

                            <div class="border-t pt-4 mt-4">
                                <label class="block text-sm font-medium text-gray-700">Upload Referensi (opsional)</label>
                                <input type="file" name="attachment" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                                    class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100">
                                <p class="mt-1 text-xs text-gray-500">PDF, DOC, JPG, PNG max 10MB</p>
                            </div>
                        </div>
                    @endif

                    <!-- Step 10: Review -->
                    @if($step === 10)
                        <div class="space-y-4">
                            <h2 class="text-lg font-semibold text-gray-900">Ringkasan Request</h2>
                            
                            <div class="bg-gray-50 rounded-lg p-4 space-y-3">
                                <div class="grid grid-cols-3 gap-2">
                                    <span class="text-sm font-medium text-gray-500">Nama:</span>
                                    <span class="text-sm text-gray-900 col-span-2">{{ $formData['user_name'] ?? '-' }}</span>
                                </div>
                                <div class="grid grid-cols-3 gap-2">
                                    <span class="text-sm font-medium text-gray-500">Email:</span>
                                    <span class="text-sm text-gray-900 col-span-2">{{ $formData['user_email'] ?? '-' }}</span>
                                </div>
                                <div class="grid grid-cols-3 gap-2">
                                    <span class="text-sm font-medium text-gray-500">Project:</span>
                                    <span class="text-sm text-gray-900 col-span-2">{{ $formData['project_name'] ?? '-' }}</span>
                                </div>
                                <div class="grid grid-cols-3 gap-2">
                                    <span class="text-sm font-medium text-gray-500">Budget:</span>
                                    <span class="text-sm text-gray-900 col-span-2">Rp {{ number_format($formData['budget'] ?? 0, 0, ',', '.') }}</span>
                                </div>
                                <div class="grid grid-cols-3 gap-2">
                                    <span class="text-sm font-medium text-gray-500">Tipe:</span>
                                    <span class="text-sm text-gray-900 col-span-2">{{ $formData['request_type'] ?? '-' }}</span>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Navigation Buttons -->
                    <div class="flex justify-between pt-4">
                        @if($step > 1)
                            <button type="submit" name="action" value="prev" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                                Kembali
                            </button>
                        @else
                            <div></div>
                        @endif

                        @if($step < 10)
                            <button type="submit" name="action" value="next" class="px-4 py-2 bg-amber-500 text-white rounded-md text-sm font-medium hover:bg-amber-600">
                                Selanjutnya
                            </button>
                        @else
                            <button type="submit" name="action" value="submit" class="px-4 py-2 bg-green-600 text-white rounded-md text-sm font-medium hover:bg-green-700">
                                Submit Request
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('hasReferenceVendor')?.addEventListener('change', function() {
            document.getElementById('referenceVendorFields').classList.toggle('hidden', !this.checked);
        });

        // Toggle Other field for high risk works
        const checkboxes = document.querySelectorAll('.high-risk-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const otherField = document.getElementById('otherRiskField');
                const isOtherChecked = Array.from(checkboxes).some(cb => cb.value === 'Other' && cb.checked);
                otherField.classList.toggle('hidden', !isOtherChecked);
            });
        });
    </script>
</x-layout>
