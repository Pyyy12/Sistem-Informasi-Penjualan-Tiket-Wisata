@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
    <h2 class="text-xl font-bold text-slate-900 mb-6">Formulir Pemesanan Tiket</h2>

    <form action="{{ route('tickets.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Destinasi Wisata</label>
            <select name="destination_id" id="destination_id" required class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                <option value="">-- Pilih Tempat Wisata --</option>
                @foreach($destinations as $d)
                    <option value="{{ $d->id }}" data-price="{{ $d->price }}">
                        {{ $d->name }} - Rp {{ number_format($d->price, 0, ',', '.') }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Pemesan</label>
                <input type="text" name="customer_name" required class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nomor WhatsApp / HP</label>
                <input type="tel" name="customer_phone" required class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Kunjungan</label>
                <input type="date" name="visit_date" min="{{ date('Y-m-d') }}" required class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Jumlah Tiket</label>
                <input type="number" name="quantity" id="quantity" min="1" value="1" required class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>
        </div>

        <div class="p-4 bg-indigo-50 rounded-xl flex justify-between items-center text-indigo-900 font-semibold mt-4">
            <span>Estimasi Total:</span>
            <span id="display_total" class="text-xl">Rp 0</span>
        </div>

        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-xl transition">
            Proses & Cetak Tiket
        </button>
    </form>
</div>

<script>
    const destSelect = document.getElementById('destination_id');
    const qtyInput = document.getElementById('quantity');
    const displayTotal = document.getElementById('display_total');

    function calculate() {
        const selected = destSelect.options[destSelect.selectedIndex];
        const price = selected.getAttribute('data-price') || 0;
        const total = price * qtyInput.value;
        displayTotal.innerText = 'Rp ' + Number(total).toLocaleString('id-ID');
    }

    destSelect.addEventListener('change', calculate);
    qtyInput.addEventListener('input', calculate);
</script>
@endsection