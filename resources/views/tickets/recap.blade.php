@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Rekapitulasi Penjualan Tiket</h1>
            <p class="text-sm text-slate-500">Filter dan pantau riwayat tiket yang sudah terjual.</p>
        </div>
        <button onclick="window.print()" class="px-4 py-2 bg-slate-900 text-white rounded-xl text-sm font-medium hover:bg-slate-800">
            🖨️ Cetak Rekap
        </button>
    </div>

    <!-- Filter Form -->
    <form method="GET" class="bg-white p-4 rounded-xl border border-slate-200 grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        <div>
            <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Destinasi</label>
            <select name="destination_id" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                <option value="">Semua Lokasi</option>
                @foreach($destinations as $d)
                    <option value="{{ $d->id }}" {{ request('destination_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="w-full bg-indigo-600 text-white rounded-lg py-2 text-sm font-medium hover:bg-indigo-700">Filter</button>
            <a href="{{ route('tickets.recap') }}" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-lg text-sm font-medium hover:bg-slate-200">Reset</a>
        </div>
    </form>

    <!-- Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left border-collapse text-sm">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-xs">
                <tr>
                    <th class="px-6 py-4">Kode Tiket</th>
                    <th class="px-6 py-4">Pemesan</th>
                    <th class="px-6 py-4">Destinasi</th>
                    <th class="px-6 py-4">Tgl Kunjungan</th>
                    <th class="px-6 py-4">Qty</th>
                    <th class="px-6 py-4">Total</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($transactions as $t)
                    <tr class="hover:bg-slate-50/50">
                        <td class="px-6 py-4 font-mono font-bold text-indigo-600">{{ $t->invoice_code }}</td>
                        <td class="px-6 py-4">
                            <p class="font-medium text-slate-900">{{ $t->customer_name }}</p>
                            <p class="text-xs text-slate-400">{{ $t->customer_phone }}</p>
                        </td>
                        <td class="px-6 py-4 text-slate-700">{{ $t->destination->name }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $t->visit_date->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 text-slate-900 font-semibold">{{ $t->quantity }}</td>
                        <td class="px-6 py-4 text-slate-900 font-semibold">Rp {{ number_format($t->total_amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('tickets.print', $t->id) }}" target="_blank" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold">
                                🖨️ Tiket
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-slate-400">Tidak ada data transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4 border-t border-slate-200">
            {{ $transactions->links() }}
        </div>
    </div>
</div>
@endsection