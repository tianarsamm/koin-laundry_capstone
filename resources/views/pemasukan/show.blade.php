<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Pemasukan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
                        <p class="text-lg font-semibold">{{ $pemasukan->tanggal->format('d F Y') }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pelanggan</label>
                        <p class="text-lg font-semibold">{{ $pemasukan->nama_pelanggan }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Layanan</label>
                        <p class="text-lg">{{ $pemasukan->layanan->nama ?? '-' }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Koin</label>
                        <p class="text-lg font-semibold">{{ $pemasukan->jumlah_koin }} koin</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Layanan Tambahan</label>
                        <div class="flex flex-wrap gap-2">
                            @if($pemasukan->cuci_karyawan)
                                <span class="px-3 py-1 text-sm font-semibold bg-yellow-100 text-yellow-800 rounded-full">Cuci oleh karyawan (+Rp 10.000)</span>
                            @endif
                            @if($pemasukan->lipat_pakaian)
                                <span class="px-3 py-1 text-sm font-semibold bg-yellow-100 text-yellow-800 rounded-full">Lipat pakaian (+Rp 10.000)</span>
                            @endif
                            @if(!$pemasukan->cuci_karyawan && !$pemasukan->lipat_pakaian)
                                <span class="text-sm text-gray-500">Tidak ada</span>
                            @endif
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Total</label>
                        <p class="text-2xl font-bold text-green-600">Rp {{ number_format($pemasukan->total, 0, ',', '.') }}</p>
                    </div>

                    @if($pemasukan->keterangan)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                        <p class="text-gray-900">{{ $pemasukan->keterangan }}</p>
                    </div>
                    @endif
                </div>

                <div class="mt-8 flex gap-4">
                    <a href="{{ route('pemasukan.edit', $pemasukan) }}" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                        Edit
                    </a>
                    <a href="{{ route('pemasukan.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

