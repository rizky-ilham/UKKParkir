<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard Petugas</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>

<style>
body {
    background: linear-gradient(135deg, #eef2ff, #f8fbff);
    font-family: ui-sans-serif, system-ui, -apple-system;
}

.wrapper {
    max-width: 1200px;
    margin: auto;
}

.card {
    background: white;
    border-radius: 18px;
    box-shadow: 0 10px 30px rgba(30, 64, 175, 0.08);
    transition: 0.3s ease;
}
.card:hover {
    box-shadow: 0 15px 40px rgba(30, 64, 175, 0.15);
}

.table-head {
    background: #f1f5ff;
}

tbody tr:hover {
    background: #f6f9ff;
    transition: 0.2s;
}

.btn-primary {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: white;
    padding: 6px 14px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 500;
    transition: 0.3s;
}
.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(37,99,235,0.4);
}

.sidebar {
    background: linear-gradient(180deg,#1e3a8a,#1d4ed8);
}
</style>
</head>

<body class="min-h-screen flex">

<!-- SIDEBAR -->
<div class="w-56 sidebar text-white p-6 flex flex-col">
    <div class="mb-10">
        <h2 class="text-lg font-bold tracking-wide">SMART PARKING</h2>
        <p class="text-xs text-blue-200">Enterprise System</p>
    </div>

    <nav class="space-y-2 text-sm">
        <a href="#" class="block px-3 py-2 rounded-lg bg-white/20">Dashboard</a>
        <a href="/logout"
           class="block px-3 py-2 rounded-lg bg-red-500 hover:bg-red-600 text-center transition">
           Logout
        </a>
    </nav>

    <div class="mt-auto text-xs text-blue-200">
        © 2026
    </div>
</div>


<!-- MAIN -->
<div class="flex-1 p-8">
<div class="wrapper space-y-8">

    <!-- HEADER -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-semibold text-gray-800">
                Dashboard Petugas
            </h1>
            <p class="text-sm text-gray-500">
                Monitoring Kendaraan Parkir
            </p>
        </div>
    </div>


    <!-- SUMMARY -->
    <div class="grid grid-cols-3 gap-5">
        <div class="card p-4">
            <p class="text-xs text-gray-400 uppercase">Parkir Aktif</p>
            <h2 class="text-2xl font-bold text-blue-700 mt-2">
                {{ count($in) }}
            </h2>
        </div>

        <div class="card p-4">
            <p class="text-xs text-gray-400 uppercase">Menunggu Bayar</p>
            <h2 class="text-2xl font-bold text-blue-600 mt-2">
                {{ count($out) }}
            </h2>
        </div>

        <div class="card p-4">
            <p class="text-xs text-gray-400 uppercase">Selesai</p>
            <h2 class="text-2xl font-bold text-blue-500 mt-2">
                {{ count($done) }}
            </h2>
        </div>
    </div>


    <!-- PARKIR AKTIF -->
    <div class="card p-6">
        <h2 class="text-lg font-semibold text-blue-700 mb-4">
            Parkir Aktif
        </h2>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="table-head text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left">ID</th>
                        <th class="px-4 py-3 text-left">Check In</th>
                        <th class="px-4 py-3 text-left">Biaya</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($in as $data)
                    <tr>
                        <td class="px-4 py-3">{{ $data->card_id }}</td>
                        <td class="px-4 py-3">{{ $data->checkin_time }}</td>
                        <td class="px-4 py-3 font-semibold text-blue-600">
                            Rp {{ number_format($data->fee ?? 0) }}
                        </td>
                        <td class="px-4 py-3">
                            <form action="/checkout/{{ $data->id }}" method="POST">
                                @csrf
                                <button class="btn-primary">
                                    Checkout
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-6 text-gray-400">
                            Tidak ada kendaraan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>


    <!-- MENUNGGU PEMBAYARAN -->
    <div class="card p-6">
        <h2 class="text-lg font-semibold text-blue-600 mb-4">
            Menunggu Pembayaran
        </h2>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="table-head text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left">ID</th>
                        <th class="px-4 py-3 text-left">Durasi</th>
                        <th class="px-4 py-3 text-left">Biaya</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($out as $data)
                    <tr>
                        <td class="px-4 py-3">{{ $data->card_id }}</td>
                        <td class="px-4 py-3">{{ $data->duration }} menit</td>
                        <td class="px-4 py-3 font-semibold">
                            Rp {{ number_format($data->fee) }}
                        </td>
                        <td class="px-4 py-3">
                            <form action="/pay/{{ $data->id }}" method="POST">
                                @csrf
                                <button class="btn-primary">
                                    Bayar
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-6 text-gray-400">
                            Tidak ada transaksi
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>


    <!-- LOG RIWAYAT -->
    <div class="card p-6">
        <h2 class="text-lg font-semibold text-blue-500 mb-4">
            Log Riwayat
        </h2>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="table-head text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left">ID</th>
                        <th class="px-4 py-3 text-left">Durasi</th>
                        <th class="px-4 py-3 text-left">Biaya</th>
                        <th class="px-4 py-3 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($done as $data)
                    <tr>
                        <td class="px-4 py-3">{{ $data->card_id }}</td>
                        <td class="px-4 py-3">{{ $data->duration }} menit</td>
                        <td class="px-4 py-3">
                            Rp {{ number_format($data->fee) }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-3 py-1 rounded-full text-xs bg-blue-100 text-blue-700">
                                {{ $data->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-6 text-gray-400">
                            Belum ada data
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
</div>

</body>
</html>
