<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Pengeluaran') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                <form method="POST" action="{{ route('pengeluaran.update', $pengeluaran) }}">
                    @csrf
                    @method('PUT')

                    <!-- Tanggal -->
                    <div class="mb-4">
                        <x-input-label for="tanggal" :value="'Tanggal'" />
                        <x-text-input id="tanggal" name="tanggal" type="date" class="mt-1 block w-full" value="{{ $pengeluaran->tanggal->format('Y-m-d') }}" required />
                        <x-input-error :messages="$errors->get('tanggal')" class="mt-2" />
                    </div>

                    <!-- Kategori -->
                    <div class="mb-4">
                        <x-input-label for="kategori" :value="'Kategori'" />
                        <select id="kategori" name="kategori" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            <option value="">Pilih Kategori</option>
                            <option value="deterjen" {{ $pengeluaran->kategori == 'deterjen' ? 'selected' : '' }}>Deterjen</option>
                            <option value="listrik" {{ $pengeluaran->kategori == 'listrik' ? 'selected' : '' }}>Listrik</option>
                            <option value="air" {{ $pengeluaran->kategori == 'air' ? 'selected' : '' }}>Air</option>
                            <option value="gaji" {{ $pengeluaran->kategori == 'gaji' ? 'selected' : '' }}>Gaji</option>
                            <option value="perbaikan" {{ $pengeluaran->kategori == 'perbaikan' ? 'selected' : '' }}>Perbaikan Mesin</option>
                        </select>
                        <x-input-error :messages="$errors->get('kategori')" class="mt-2" />
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-4">
                        <x-input-label for="deskripsi" :value="'Deskripsi'" />
                        <x-text-input id="deskripsi" name="deskripsi" type="text" class="mt-1 block w-full" value="{{ $pengeluaran->deskripsi }}" required />
                        <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
                    </div>

                    <!-- Jumlah -->
                    <div class="mb-4">
                        <x-input-label for="jumlah" :value="'Jumlah (Rp)'" />
                        <x-text-input id="jumlah" name="jumlah" type="number" step="0.01" class="mt-1 block w-full" value="{{ $pengeluaran->jumlah }}" required />
                        <x-input-error :messages="$errors->get('jumlah')" class="mt-2" />
                    </div>

                    <!-- Keterangan -->
                    <div class="mb-6">
                        <x-input-label for="keterangan" :value="'Keterangan'" />
                        <textarea id="keterangan" name="keterangan" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('keterangan', $pengeluaran->keterangan) }}</textarea>
                        <x-input-error :messages="$errors->get('keterangan')" class="mt-2" />
                    </div>

                    <!-- Buttons -->
                    <div class="flex items-center gap-4">
                        <x-primary-button type="submit">
                            Update
                        </x-primary-button>
                        <a href="{{ route('pengeluaran.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
