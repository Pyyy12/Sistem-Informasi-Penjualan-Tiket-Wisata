<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-Ticket - {{ $transaction->invoice_code }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: transparent; }
        }
    </style>
</head>
<body class="bg-slate-100 flex flex-col items-center justify-center min-h-screen p-4">

    <!-- Action Bar -->
    <div class="no-print mb-6 flex gap-4">
        <button onclick="window.print()" class="bg-indigo-600 text-white px-6 py-2.5 rounded-xl font-medium shadow-md hover:bg-indigo-700">
            Cetak Tiket Sekarang
        </button>
        <a href="{{ route('tickets.recap') }}" class="bg-white text-slate-700 border border-slate-300 px-6 py-2.5 rounded-xl font-medium hover:bg-slate-50">
            Kembali
        </a>
    </div>

    <!-- Ticket Card -->
    <div class="bg-white w-full max-w-md rounded-3xl shadow-xl overflow-hidden border border-slate-200 relative">
        <div class="bg-slate-900 text-white p-6 text-center relative">
            <h3 class="text-xl font-bold tracking-wider">BOARDING E-TICKET</h3>
            <p class="text-xs text-slate-400 mt-1">{{ $transaction->destination->name }}</p>
        </div>

        <div class="p-6 space-y-4">
            <div class="flex justify-between items-center border-b border-dashed border-slate-200 pb-4">
                <div>
                    <p class="text-xs text-slate-400">KODE TIKET</p>
                    <p class="font-mono text-lg font-bold text-indigo-600">{{ $transaction->invoice_code }}</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-slate-400">STATUS</p>
                    <span class="inline-block px-2.5 py-0.5 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-full">LUNAS</span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-xs text-slate-400">NAMA PENGUNJUNG</p>
                    <p class="font-semibold text-slate-800">{{ $transaction->customer_name }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">TANGGAL BERLAKU</p>
                    <p class="font-semibold text-slate-800">{{ $transaction->visit_date->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">JUMLAH ORANG</p>
                    <p class="font-semibold text-slate-800">{{ $transaction->quantity }} Tiket</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">TOTAL BAYAR</p>
                    <p class="font-semibold text-slate-800">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</p>
                </div>
            </div>

            <!-- Barcode Placeholder Area -->
            <div class="pt-4 border-t border-dashed border-slate-200 flex flex-col items-center">
                <div class="font-mono tracking-widest text-xs text-slate-400 mb-2">SCAN DI GERBANG MASUK</div>
                <div class="bg-slate-100 px-8 py-3 rounded-lg border border-slate-300 font-mono tracking-[0.3em] font-bold text-slate-800">
                    *{{ $transaction->invoice_code }}*
                </div>
            </div>
        </div>

        <!-- Punch Cutout Dots for visual ticket look -->
        <div class="absolute top-[88px] -left-3 w-6 h-6 bg-slate-100 rounded-full"></div>
        <div class="absolute top-[88px] -right-3 w-6 h-6 bg-slate-100 rounded-full"></div>
    </div>

</body>
</html>