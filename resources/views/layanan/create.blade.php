<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Layanan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                <form method="POST" action="{{ route('layanan.store') }}">
                    @csrf

                    <div class="mb-6">
                        <x-input-label for="nama" :value="'Nama Layanan'" />
                        <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" value="{{ old('nama') }}" required autofocus />
                        <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                    </div>

                    <div class="mb-6">
                        <x-input-label for="harga_per_kg" :value="'Harga per Koin (Rp)'" />
                        <x-text-input id="harga_per_kg" name="harga_per_kg" type="number" step="1000" min="0" class="mt-1 block w-full" value="{{ old('harga_per_kg') }}" required />
                        <x-input-error :messages="$errors->get('harga_per_kg')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button type="submit">
                            Simpan
                        </x-primary-button>
                        <a href="{{ route('layanan.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

