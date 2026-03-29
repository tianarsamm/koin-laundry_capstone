<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Keuangan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 mb-8">
                <form method="GET" action="{{ route('laporan') }}" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                            <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai</label>
                            <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div class="flex items-end space-x-2">
                            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                                Filter
                            </button>
                            <a href="{{ route('laporan') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-bold mb-2">Total Pemasukan</h3>
                    <p class="text-3xl font-bold text-green-600">Rp {{ number_format($totalPemasukan ?? 0, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-bold mb-2">Total Pengeluaran</h3>
                    <p class="text-3xl font-bold text-red-600">Rp {{ number_format($totalPengeluaran ?? 0, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-bold mb-2">Laba Bersih</h3>
                    <p class="text-3xl font-bold {{ ($labaBersih ?? 0) >= 0 ? 'text-blue-600' : 'text-red-600' }}">Rp {{ number_format($labaBersih ?? 0, 0, ',', '.') }}</p>
                </div>
            </div>

            <!-- Tab Laporan Pemasukan -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="border-b border-gray-200">
                    <nav class="flex space-x-8">
                        <a href="#pemasukan" class="tab-link px-1 py-4 text-sm font-medium text-gray-500 hover:text-gray-700 border-b-2 border-transparent hover:border-gray-300 whitespace-nowrap">Pemasukan</a>
                        <a href="#pengeluaran" class="tab-link px-1 py-4 text-sm font-medium text-gray-500 hover:text-gray-700 border-b-2 border-transparent hover:border-gray-300 whitespace-nowrap">Pengeluaran</a>
                        <a href="#laba-rugi" class="tab-link px-1 py-4 text-sm font-medium text-gray-500 hover:text-gray-700 border-b-2 border-transparent hover:border-gray-300 whitespace-nowrap">Laba Rugi</a>
                    </nav>
                </div>
                <div class="tab-content p-6">
                    <!-- Pemasukan Table -->
                    <div id="pemasukan" class="tab-pane">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($pemasukanLaporan as $item)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $item->nama_pelanggan }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-green-600 text-right">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->tanggal->format('d/m/Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-4 text-center text-gray-500">Tidak ada data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pengeluaran Table -->
                    <div id="pengeluaran" class="tab-pane hidden">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($pengeluaranLaporan as $item)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ ucfirst($item->kategori) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-red-600 text-right">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->tanggal->format('d/m/Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-4 text-center text-gray-500">Tidak ada data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Laba Rugi Summary -->
                    <div id="laba-rugi" class="tab-pane hidden">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h3 class="text-lg font-bold mb-4">Ringkasan Pemasukan</h3>
                                <ul class="space-y-2">
                                    <li><span class="font-semibold">Total:</span> Rp {{ number_format($totalPemasukan ?? 0, 0, ',', '.') }}</li>
                                    <li><span class="font-semibold">Rata-rata harian:</span> Rp {{ number_format(($totalPemasukan ?? 0) / max($days,1), 0, ',', '.') }}</li>
                                </ul>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold mb-4">Ringkasan Pengeluaran</h3>
                                <ul class="space-y-2">
                                    <li><span class="font-semibold">Total:</span> Rp {{ number_format($totalPengeluaran ?? 0, 0, ',', '.') }}</li>
                                    <li><span class="font-semibold">Rata-rata harian:</span> Rp {{ number_format(($totalPengeluaran ?? 0) / max($days,1), 0, ',', '.') }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Simple tab functionality
        document.querySelectorAll('.tab-link').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const target = e.target.getAttribute('href').substring(1);
                document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.add('hidden'));
                document.querySelectorAll('.tab-link').forEach(l => l.classList.remove('text-indigo-600', 'border-indigo-500'));
                document.getElementById(target).classList.remove('hidden');
                e.target.classList.add('text-indigo-600', 'border-indigo-500');
            });
        });
    </script>
</x-app-layout>
