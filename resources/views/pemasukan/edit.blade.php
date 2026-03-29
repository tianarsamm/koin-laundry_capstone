<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Pemasukan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                <form method="POST" action="{{ route('pemasukan.update', $pemasukan) }}">
                    @csrf
                    @method('PUT')

                    <!-- Tanggal -->
                    <div class="mb-4">
                        <x-input-label for="tanggal" :value="'Tanggal'" />
                        <x-text-input id="tanggal" name="tanggal" type="date" class="mt-1 block w-full" value="{{ $pemasukan->tanggal->format('Y-m-d') }}" required />
                        <x-input-error :messages="$errors->get('tanggal')" class="mt-2" />
                    </div>

                    <!-- Nama Pelanggan -->
                    <div class="mb-4">
                        <x-input-label for="nama_pelanggan" :value="'Nama Pelanggan'" />
                        <x-text-input id="nama_pelanggan" name="nama_pelanggan" type="text" class="mt-1 block w-full" value="{{ $pemasukan->nama_pelanggan }}" required />
                        <x-input-error :messages="$errors->get('nama_pelanggan')" class="mt-2" />
                    </div>

                    <!-- Layanan -->
                    <div class="mb-4">
                        <x-input-label for="layanan_id" :value="'Jenis Layanan'" />
                        <select id="layanan_id" name="layanan_id" class="layanan-select mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            <option value="">Pilih Layanan</option>
                            @foreach($layanans as $layanan)
                                <option value="{{ $layanan->id }}" data-price="{{ $layanan->harga_per_kg }}" {{ old('layanan_id', $pemasukan->layanan_id) == $layanan->id ? 'selected' : '' }}>
                                    {{ $layanan->nama }} - Rp {{ number_format($layanan->harga_per_kg, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('layanan_id')" class="mt-2" />
                    </div>

                    <!-- Jumlah Koin -->
                    <div class="mb-4">
                        <x-input-label for="jumlah_koin" :value="'Jumlah Koin'" />
                        <x-text-input id="jumlah_koin" name="jumlah_koin" type="number" min="1" class="jumlah-koin mt-1 block w-full" value="{{ $pemasukan->jumlah_koin }}" required />
                        <x-input-error :messages="$errors->get('jumlah_koin')" class="mt-2" />
                        <p class="text-xs text-gray-500 mt-1">1 koin = 1 unit layanan (12 menit)</p>
                    </div>

                    <!-- Addons -->
                    <div class="mb-4">
                        <x-input-label value="'Layanan Tambahan'" />
                        <div class="grid grid-cols-2 gap-4 mt-2">
                            <label class="flex items-center">
                                <input type="checkbox" name="cuci_karyawan" id="cuci_karyawan" value="1" class="addon-checkbox rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" {{ old('cuci_karyawan', $pemasukan->cuci_karyawan) ? 'checked' : '' }}>
                                <span class="ml-2 text-sm text-gray-700">Cuci oleh karyawan (+Rp 10.000)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="lipat_pakaian" id="lipat_pakaian" value="1" class="addon-checkbox rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" {{ old('lipat_pakaian', $pemasukan->lipat_pakaian) ? 'checked' : '' }}>
                                <span class="ml-2 text-sm text-gray-700">Lipat pakaian (+Rp 10.000)</span>
                            </label>
                        </div>
                        <x-input-error :messages="$errors->get('cuci_karyawan')" class="mt-2" />
                        <x-input-error :messages="$errors->get('lipat_pakaian')" class="mt-2" />
                    </div>

                    <!-- Preview Total -->
                    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                        <label class="block text-sm font-medium text-green-800 mb-2">Preview Total</label>
                        <p class="text-2xl font-bold text-green-700" id="preview_total">Rp {{ number_format($pemasukan->total, 0, ',', '.') }}</p>
                    </div>

                    <!-- Keterangan -->
                    <div class="mb-6">
                        <x-input-label for="keterangan" :value="'Keterangan'" />
                        <textarea id="keterangan" name="keterangan" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('keterangan', $pemasukan->keterangan) }}</textarea>
                        <x-input-error :messages="$errors->get('keterangan')" class="mt-2" />
                    </div>

                    <!-- Buttons -->
                    <div class="flex items-center gap-4">
                        <x-primary-button type="submit">
                            Update
                        </x-primary-button>
                        <a href="{{ route('pemasukan.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const layananSelect = document.getElementById('layanan_id');
            const jumlahKoin = document.getElementById('jumlah_koin');
            const addonCheckboxes = document.querySelectorAll('.addon-checkbox');
            const previewTotal = document.getElementById('preview_total');

            // Initial checkboxes
            addonCheckboxes.forEach(cb => {
                if (cb.name === 'cuci_karyawan' && {{ $pemasukan->cuci_karyawan ? 'true' : 'false' }}) cb.checked = true;
                if (cb.name === 'lipat_pakaian' && {{ $pemasukan->lipat_pakaian ? 'true' : 'false' }}) cb.checked = true;
            });

            function calculateTotal() {
                const layananPrice = parseFloat(layananSelect.selectedOptions[0]?.dataset.price) || 0;
                const koin = parseFloat(jumlahKoin.value) || 0;
                const addonFee = Array.from(addonCheckboxes).reduce((sum, cb) => sum + (cb.checked ? 10000 : 0), 0);
                const total = (layananPrice * koin) + addonFee;
                previewTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');
            }

            layananSelect.addEventListener('change', calculateTotal);
            jumlahKoin.addEventListener('input', calculateTotal);
            addonCheckboxes.forEach(cb => cb.addEventListener('change', calculateTotal));
        });
    </script>
</x-app-layout>

