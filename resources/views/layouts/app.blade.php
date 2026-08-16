<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Tiket Wisata</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-slate-100 font-sans text-slate-800 antialiased">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-slate-900 text-white flex flex-col">
            <div class="p-6 text-xl font-bold tracking-wider border-b border-slate-800 flex items-center gap-2">
                <span>🎟️</span> WisataPass
            </div>
            <nav class="flex-1 p-4 space-y-2">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 transition {{ request()->routeIs('dashboard') ? 'bg-indigo-600 font-semibold' : 'text-slate-400' }}">
                    📊 Dashboard
                </a>
                <a href="{{ route('tickets.booking') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 transition {{ request()->routeIs('tickets.booking') ? 'bg-indigo-600 font-semibold' : 'text-slate-400' }}">
                    ➕ Beli Tiket
                </a>
                <a href="{{ route('tickets.recap') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 transition {{ request()->routeIs('tickets.recap') ? 'bg-indigo-600 font-semibold' : 'text-slate-400' }}">
                    📑 Rekap Transaksi
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8 overflow-y-auto">
            @yield('content')
        </main>
    </div>
</body>
</html>