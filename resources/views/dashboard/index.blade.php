@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto space-y-8">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Dashboard Statistik Wisata</h1>
        <p class="text-sm text-slate-500">Ringkasan performa penjualan tiket dan metrik operasional.</p>
    </div>

    <!-- Metric Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <p class="text-sm font-medium text-slate-500">Total Pendapatan</p>
            <p class="text-2xl font-bold text-slate-900 mt-2">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <p class="text-sm font-medium text-slate-500">Tiket Terjual</p>
            <p class="text-2xl font-bold text-indigo-600 mt-2">{{ number_format($totalTicketsSold) }} Tiket</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <p class="text-sm font-medium text-slate-500">Total Transaksi</p>
            <p class="text-2xl font-bold text-slate-900 mt-2">{{ number_format($totalTransactions) }} Order</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <p class="text-sm font-medium text-slate-500">Destinasi Terdaftar</p>
            <p class="text-2xl font-bold text-emerald-600 mt-2">{{ $totalDestinations }} Destinasi</p>
        </div>
    </div>

    <!-- Chart & Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <h2 class="font-bold text-slate-900 mb-4">Tren Penjualan 7 Hari Terakhir</h2>
            <canvas id="salesChart" height="130"></canvas>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 flex flex-col justify-between">
            <div>
                <h2 class="font-bold text-slate-900 mb-4">Transaksi Terbaru</h2>
                <div class="divide-y divide-slate-100">
                    @forelse($recentTransactions as $tx)
                        <div class="py-3 flex justify-between items-center">
                            <div>
                                <p class="text-sm font-semibold text-slate-800">{{ $tx->customer_name }}</p>
                                <p class="text-xs text-slate-400">{{ $tx->destination->name }} • {{ $tx->quantity }} Tiket</p>
                            </div>
                            <span class="text-xs font-semibold px-2.5 py-1 bg-emerald-50 text-emerald-600 rounded-lg">
                                Rp {{ number_format($tx->total_amount, 0, ',', '.') }}
                            </span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400 py-4 text-center">Belum ada transaksi.</p>
                    @endforelse
                </div>
            </div>
            <a href="{{ route('tickets.recap') }}" class="mt-4 text-center block text-sm font-medium text-indigo-600 hover:text-indigo-700">Lihat Semua Rekap →</a>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: {!! json_encode($chartTotals) !!},
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79, 70, 229, 0.08)',
                fill: true,
                tension: 0.3,
                borderWidth: 2,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { grid: { color: '#f1f5f9' }, ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID') } },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endsection