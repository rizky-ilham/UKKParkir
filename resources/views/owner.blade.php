<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard Owner</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/feather-icons"></script>

<style>
body {
    background:#f1f4f9;
    font-family: system-ui, -apple-system;
}

/* SIDEBAR */
.sidebar {
    background: linear-gradient(180deg, #4e73df, #224abe);
    min-height:100vh;
}

/* GARIS PUTIH */
.sidebar-divider {
    height:1px;
    background: rgba(255,255,255,0.25);
    margin:9px -10px;
}

/* HEADER */
.top-header {
    background: #ffffff;
    border-bottom: 1px solid #d1d5db;
}

.profile-avatar {
    width:35px;
    height:35px;
    border-radius:50%;
    background:#4e73df;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:14px;
    font-weight:bold;
}

/* CARD */
.stat-card {
    background:white;
    border-radius:14px;
    box-shadow:0 0.15rem 1.75rem rgba(58,59,69,.15);
    border-left:5px solid;
    position:relative;
    overflow:hidden;
}

/* ICON DI CARD (DIPERBAIKI) */
.stat-icon {
    position:absolute;
    right:15px;
    top:15px;
    width:40px;
    height:40px;
    opacity:.12;
}

/* TABLE */
.table-card {
    background:white;
    border-radius:14px;
    box-shadow:0 0.15rem 1.75rem rgba(58,59,69,.15);
}
</style>
</head>

<body class="min-h-screen flex">

<!-- SIDEBAR -->
<div class="w-64 sidebar text-white p-5 flex flex-col">

    <!-- LOGO -->
    <div class="flex items-center gap-2 mb-2">
        <div class="bg-white/20 p-2 rounded-md">
            <i data-feather="bar-chart-2" style="width:17px;height:17px;"></i>
        </div>
        <div class="text-sm font-semibold tracking-wide">
            OWNER
        </div>
    </div>

    <div class="sidebar-divider"></div>

    <!-- MENU -->
    <nav class="space-y-3 text-sm">
        <a class="flex items-center gap-2 py-1">
            <i data-feather="home" style="width:16px;"></i>
            Dashboard
        </a>
    </nav>

    <div class="sidebar-divider"></div>

    <!-- LOGOUT -->
    <a href="/logout" class="flex items-center gap-2 text-red-200 hover:text-white mt-auto">
        <i data-feather="log-out" style="width:16px;"></i>
        Logout
    </a>

</div>

<!-- MAIN -->
<div class="flex-1">

    <!-- HEADER -->
    <div class="top-header px-8 py-4 flex justify-between items-center">
        <h1 class="text-xl font-semibold text-gray-700">
            Dashboard Owner
        </h1>

        <div class="flex items-center gap-3">
            <div class="text-right">
                <div class="text-sm font-semibold text-gray-700">Owner</div>
                <div class="text-xs text-gray-500">Laporan Parkir</div>
            </div>
            <div class="profile-avatar">
                O
            </div>
        </div>
    </div>

    <div class="p-8 space-y-8">

        <!-- SUMMARY -->
        <div class="grid grid-cols-2 md:grid-cols-3 gap-6">

            <div class="stat-card p-6 border-blue-500">
                <div class="text-xs text-blue-600 font-bold uppercase">
                    Total Transaksi
                </div>
                <div class="text-2xl font-bold text-gray-800 mt-2">
                    {{ count($data) }}
                </div>
                <i data-feather="file-text" class="stat-icon text-blue-600"></i>
            </div>

            <div class="stat-card p-6 border-yellow-500">
                <div class="text-xs text-yellow-600 font-bold uppercase">
                    Transaksi Selesai
                </div>
                <div class="text-2xl font-bold text-gray-800 mt-2">
                    {{ $data->where('status','DONE')->count() }}
                </div>
                <i data-feather="check-circle" class="stat-icon text-yellow-500"></i>
            </div>

            <div class="stat-card p-6 border-green-500">
                <div class="text-xs text-green-600 font-bold uppercase">
                    Total Pendapatan
                </div>
                <div class="text-2xl font-bold text-gray-800 mt-2">
                    Rp {{ number_format($data->sum('fee')) }}
                </div>
                <i data-feather="dollar-sign" class="stat-icon text-green-600"></i>
            </div>

        </div>

        <!-- FILTER -->
        <div class="table-card p-6">
            <h2 class="text-lg font-semibold mb-4 text-gray-700">
               Filter Rekap Transaksi
            </h2>

            <form method="GET" action="/owner" class="flex gap-4 items-end">
                <div>
                    <label class="text-sm text-gray-600">Tanggal Awal</label>
                    <input type="date" name="awal"
                        value="{{ request('awal') }}"
                        class="border rounded px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="text-sm text-gray-600">Tanggal Akhir</label>
                    <input type="date" name="akhir"
                        value="{{ request('akhir') }}"
                        class="border rounded px-3 py-2 text-sm">
                </div>

                <button class="bg-blue-600 text-white px-5 py-2 rounded-lg text-sm hover:bg-blue-700 transition">
                    Tampilkan
                </button>

                 <!-- EXPORT -->
                <a href="/owner/export?awal={{ request('awal') }}&akhir={{ request('akhir') }}"
                class="bg-green-600 text-white px-5 py-2 rounded-lg text-sm hover:bg-green-700">
                Cetak Excel
                </a>
            </form>
        </div>

        <!-- TABLE -->
        <div class="table-card p-6">
            <h2 class="text-lg font-semibold mb-4 text-gray-700">
                Rekap Transaksi
            </h2>

            <table class="min-w-full text-sm">
                <thead class="bg-blue-50 border-b">
                    <tr>
                        <th class="px-4 py-3 text-left">ID Kartu</th>
                        <th class="px-4 py-3 text-left">Masuk</th>
                        <th class="px-4 py-3 text-left">Keluar</th>
                        <th class="px-4 py-3 text-left">Durasi</th>
                        <th class="px-4 py-3 text-left">Biaya</th>
                        <th class="px-4 py-3 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($data as $row)
                    <tr class="hover:bg-blue-50">
                        <td class="px-4 py-3">{{ $row->card_id }}</td>
                        <td class="px-4 py-3">{{ $row->checkin_time }}</td>
                        <td class="px-4 py-3">{{ $row->checkout_time }}</td>
                        <td class="px-4 py-3">{{ $row->duration }} jam</td>
                        <td class="px-4 py-3 font-semibold text-blue-600">
                            Rp {{ number_format($row->fee) }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-3 py-1 bg-gray-100 rounded-full text-xs">
                                {{ $row->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-gray-400">
                            Tidak ada data transaksi
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

<script>
feather.replace()
</script>

</body>
</html>