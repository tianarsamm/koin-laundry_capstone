<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Pemasukan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                <form method="POST" action="{{ route('pemasukan.store') }}" id="pemasukanForm">
                    @csrf

                    <!-- Tanggal -->
                    <div class="mb-4">
                        <x-input-label for="tanggal" :value="'Tanggal'" />
                        <x-text-input id="tanggal" name="tanggal" type="date" class="mt-1 block w-full" value="{{ old('tanggal') }}" required />
                        <x-input-error :messages="$errors->get('tanggal')" class="mt-2" />
                    </div>

                    <!-- Nama Pelanggan -->
                    <div class="mb-4">
                        <x-input-label for="nama_pelanggan" :value="'Nama Pelanggan'" />
                        <x-text-input id="nama_pelanggan" name="nama_pelanggan" type="text" class="mt-1 block w-full" value="{{ old('nama_pelanggan') }}" required />
                        <x-input-error :messages="$errors->get('nama_pelanggan')" class="mt-2" />
                    </div>

                    <!-- Layanan Items -->
                    <div class="mb-6">
                        <x-input-label value="'Layanan yang Dipilih'" />
                        <div id="layanan-items">
                            <!-- Dynamic layanan rows will be added here -->
                        </div>
                        <button type="button" id="add-layanan" class="mt-3 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            + Tambah Layanan
                        </button>
                        <div id="layanan-error" class="mt-2 text-red-500 hidden">Minimal 1 layanan</div>
                    </div>

                    <!-- Addons -->
                    <div class="mb-4">
                        <x-input-label value="'Layanan Tambahan (Flat untuk seluruh transaksi)'" />
                        <div class="grid grid-cols-2 gap-4 mt-2">
                            <label class="flex items-center">
                                <input type="checkbox" name="cuci_karyawan" id="cuci_karyawan" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm">
                                <span class="ml-2 text-sm text-gray-700">Cuci oleh karyawan (+Rp 10.000)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="lipat_pakaian" id="lipat_pakaian" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm">
                                <span class="ml-2 text-sm text-gray-700">Lipat pakaian (+Rp 10.000)</span>
                            </label>
                        </div>
                    </div>

                    <!-- Preview Total -->
                    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                        <label class="block text-sm font-medium text-green-800 mb-2">Preview Total</label>
                        <p class="text-2xl font-bold text-green-700" id="preview_total">Rp 0</p>
                    </div>

                    <!-- Keterangan -->
                    <div class="mb-6">
                        <x-input-label for="keterangan" :value="'Keterangan'" />
                        <textarea id="keterangan" name="keterangan" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('keterangan') }}</textarea>
                    </div>

                    <!-- Buttons -->
                    <div class="flex items-center gap-4">
                        <x-primary-button type="submit" id="submit-btn">
                            Simpan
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
        let layananCounter = 0;
        const layananList = @json($layanans);

        document.addEventListener('DOMContentLoaded', function() {
            const layananItems = document.getElementById('layanan-items');
            const addLayananBtn = document.getElementById('add-layanan');
            const previewTotal = document.getElementById('preview_total');
            const submitBtn = document.getElementById('submit-btn');

            // Add first row
            addLayananRow();
            calculateTotal();

            addLayananBtn.addEventListener('click', addLayananRow);

            function addLayananRow(layananData = null) {
                layananCounter++;
                const rowId = `layanan-${layananCounter}`;
                const template = `
                    <div id="${rowId}" class="layanan-row p-4 border border-gray-200 rounded-lg mb-4 bg-gray-50">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Layanan</label>
                                <select name="layanan[]" class="layanan-select form-select border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required data-row="${rowId}">
                                    <option value="">Pilih Layanan</option>
                                    ${layananList.map(l => `<option value="${l.id}" data-price="${l.harga_per_kg}" ${layananData && layananData.layanan_id == l.id ? 'selected' : ''}>${l.nama} - Rp ${new Intl.NumberFormat('id-ID').format(l.harga_per_kg)}</option>`).join('')}
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Koin</label>
                                <input type="number" name="koin[]" min="1" class="koin-input form-input border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" value="${layananData ? layananData.jumlah_koin : 1}" required>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-medium text-gray-900 row-total" data-row="${rowId}">Rp 0</span>
                                <button type="button" class="remove-row bg-red-500 hover:bg-red-700 text-white px-3 py-1 rounded text-sm" data-row="${rowId}">Hapus</button>
                            </div>
                        </div>
                    </div>
                `;
                layananItems.insertAdjacentHTML('beforeend', template);
                attachRowListeners(rowId);
            }

            function attachRowListeners(rowId) {
                const select = document.querySelector(`[data-row="${rowId}"]`);
                const koinInput = document.querySelector(`#${rowId} .koin-input`);
                const rowTotal = document.querySelector(`[data-row="${rowId}"] ~ .row-total`);
                
                const updateRowTotal = () => {
                    const price = parseFloat(select.selectedOptions[0]?.dataset.price) || 0;
                    const koin = parseFloat(koinInput.value) || 0;
                    rowTotal.textContent = 'Rp ' + (price * koin).toLocaleString('id-ID');
                    calculateTotal();
                };

                select.addEventListener('change', updateRowTotal);
                koinInput.addEventListener('input', updateRowTotal);

                // Remove row
                document.querySelector(`[data-row="${rowId}"].remove-row`)?.addEventListener('click', () => {
                    document.getElementById(rowId).remove();
                    calculateTotal();
                });
            }

            function calculateTotal() {
                const rows = document.querySelectorAll('.layanan-row');
                let total = 0;
                rows.forEach(row => {
                    const select = row.querySelector('.layanan-select');
                    const koinInput = row.querySelector('.koin-input');
                    const price = parseFloat(select.selectedOptions[0]?.dataset.price) || 0;
                    const koin = parseFloat(koinInput.value) || 0;
                    total += price * koin;
                });
                const addonFee = (document.getElementById('cuci_karyawan').checked ? 10000 : 0) + (document.getElementById('lipat_pakaian').checked ? 10000 : 0);
                total += addonFee;
                previewTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');
                
                // Enable submit if at least 1 row
                submitBtn.disabled = rows.length === 0;
            }

            document.getElementById('cuci_karyawan').addEventListener('change', calculateTotal);
            document.getElementById('lipat_pakaian').addEventListener('change', calculateTotal);

            // Prevent submit if no layanan
            document.getElementById('pemasukanForm').addEventListener('submit', function(e) {
                if (document.querySelectorAll('.layanan-row').length === 0) {
                    e.preventDefault();
                    document.getElementById('layanan-error').classList.remove('hidden');
                }
            });
        });
    </script>
</x-app-layout>

