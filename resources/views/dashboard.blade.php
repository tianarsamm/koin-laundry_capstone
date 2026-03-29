<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Keuangan Laundry Coin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Metrics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-2xl font-bold text-green-600">Rp {{ number_format($pemasukanToday ?? 0, 0, ',', '.') }}</div>
                    <div class="text-sm text-gray-500">Pemasukan Hari Ini</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-2xl font-bold text-red-600">Rp {{ number_format($pengeluaranToday ?? 0, 0, ',', '.') }}</div>
                    <div class="text-sm text-gray-500">Pengeluaran Hari Ini</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-2xl font-bold {{ ($labaToday ?? 0) >= 0 ? 'text-blue-600' : 'text-red-600' }}">Rp {{ number_format($labaToday ?? 0, 0, ',', '.') }}</div>
                    <div class="text-sm text-gray-500">Laba Hari Ini</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-2xl font-bold text-indigo-600">Rp {{ number_format($pemasukanMonth ?? 0, 0, ',', '.') }}</div>
                    <div class="text-sm text-gray-500">Pemasukan Bulan Ini</div>
                </div>
            </div>

            <!-- Charts Placeholder -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-bold text-lg mb-4">Grafik Keuangan Bulan Ini</h3>
                    <div class="relative h-64 bg-gray-50 rounded-lg overflow-hidden">
                        <canvas id="keuanganChart" class="w-full h-full"></canvas>
                    </div>

                    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const canvas = document.getElementById('keuanganChart');
                            if (!canvas) return;
                            const ctx = canvas.getContext('2d');
                            const days = @json($days);
                            const pemasukanData = @json($dailyPemasukan);
                            const pengeluaranData = @json($dailyPengeluaran);

                            new Chart(ctx, {
                                type: 'line',
                                data: {
                                    labels: days.map(function(d) { return 'Hari ' + d; }),
                                    datasets: [{
                                        label: 'Pemasukan',
                                        data: pemasukanData,
                                        borderColor: 'rgb(34, 197, 94)',
                                        backgroundColor: 'rgba(34, 197, 94, 0.1)',
                                        tension: 0.4,
                                        fill: true
                                    }, {
                                        label: 'Pengeluaran',
                                        data: pengeluaranData,
                                        borderColor: 'rgb(239, 68, 68)',
                                        backgroundColor: 'rgba(239, 68, 68, 0.1)',
                                        tension: 0.4,
                                        fill: true
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                    plugins: {
                                        legend: {
                                            position: 'top'
                                        }
                                    },
                                    interaction: {
                                        intersect: false
                                    },
                                    scales: {
                                        y: {
                                            beginAtZero: true,
                                            ticks: {
                                                callback: function(value) {
                                                    return 'Rp ' + Intl.NumberFormat('id-ID').format(value);
                                                }
                                            }
                                        }
                                    }
                                }
                            });
                        });
                    </script>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-bold text-lg mb-4">Laba Rugi Bulan Ini</h3>
                    <div class="text-3xl font-bold text-blue-600">Rp {{ number_format($labaMonth ?? 0, 0, ',', '.') }}</div>
                    <div class="text-sm text-gray-500 mt-2">Pemasukan: Rp {{ number_format($pemasukanMonth ?? 0, 0, ',', '.') }} | Pengeluaran: Rp {{ number_format($pengeluaranMonth ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-bold text-lg mb-4">Pemasukan Terbaru</h3>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($recentPemasukan as $item)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $item->nama_pelanggan }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-green-600">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->tanggal->format('d/m/Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-4 text-center text-gray-500 text-sm">Tidak ada data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div>
                    <h3 class="font-bold text-lg mb-4">Pengeluaran Terbaru</h3>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($recentPengeluaran as $item)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ ucfirst($item->kategori) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->tanggal->format('d/m/Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-4 text-center text-gray-500 text-sm">Tidak ada data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
