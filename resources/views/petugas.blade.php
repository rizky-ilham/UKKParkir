<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard Petugas</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/feather-icons"></script>

<style>
body {
    background:#f1f4f9;
    font-family: system-ui, -apple-system;
}

.sidebar {
    background: linear-gradient(180deg, #4e73df, #224abe);
    min-height:100vh;
}

.sidebar-divider {
    height:1px;
    background: rgba(255,255,255,0.25);
    margin:9px -10px;
}

.top-header {
    background: #ffffff;
    border-bottom: 1px solid #d1d5db;
}

.profile-box {
    display:flex;
    align-items:center;
    gap:10px;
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

.stat-card {
    background:white;
    border-radius:12px;
    box-shadow:0 0.15rem 1.75rem rgba(58,59,69,.15);
    border-left:5px solid;
    position:relative;
}

.stat-icon {
   position:absolute;
    right:14px;
    top:14px;
    opacity:.12;
    width:40px;
    height:40px;
}

.table-card {
    background:white;
    border-radius:12px;
    box-shadow:0 0.15rem 1.75rem rgba(58,59,69,.15);
}

.table-head-blue {
    background: rgba(78,115,223,0.15);
    border-bottom:1px solid rgba(78,115,223,0.3);
}

.table-head-blue th {
    color:#1e3a8a;
    font-weight:600;
}

tbody tr:hover {
    background: rgba(78,115,223,0.05);
}
</style>
</head>

<body class="flex">

<!-- SIDEBAR -->
<div class="w-64 sidebar text-white p-5 flex flex-col">

    <!-- LOGO -->
    <div class="flex items-center gap-2 mb-2">
        <div class="bg-white/20 p-2 rounded-md">
            <i data-feather="truck" style="width:17px;height:17px;"></i>
        </div>
        <div class="text-sm font-semibold tracking-wide">
            PETUGAS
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
            Dashboard
        </h1>

        <div class="profile-box">
            <div class="text-right">
                <div class="text-sm font-semibold text-gray-700">Petugas</div>
                <div class="text-xs text-gray-500">Admin Parkir</div>
            </div>
            <div class="profile-avatar">
                P
            </div>
        </div>
    </div>

    <div class="p-8 space-y-8">

        <!-- SUMMARY -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="stat-card p-6 border-blue-500">
                <div class="text-xs text-blue-600 font-bold uppercase">Parkir Aktif</div>
                <div class="text-2xl font-bold mt-2">{{ count($in) }}</div>
                <i data-feather="truck" class="stat-icon text-blue-600"></i>
            </div>

            <div class="stat-card p-6 border-green-500">
                <div class="text-xs text-green-600 font-bold uppercase">Menunggu Bayar</div>
                <div class="text-2xl font-bold mt-2">{{ count($out) }}</div>
                <i data-feather="dollar-sign" class="stat-icon text-green-600"></i>
            </div>

            <div class="stat-card p-6 border-yellow-500">
                <div class="text-xs text-yellow-600 font-bold uppercase">Selesai</div>
                <div class="text-2xl font-bold mt-2">{{ count($done) }}</div>
                <i data-feather="check-circle" class="stat-icon text-yellow-600"></i>
            </div>

            <div class="stat-card p-6 border-red-500">
                <div class="text-xs text-red-600 font-bold uppercase">Biaya Parkir</div>
                <div class="text-2xl font-bold mt-2">Rp 2.000</div>
                <i data-feather="credit-card" class="stat-icon text-red-600"></i>
            </div>
        </div>
        
        <!-- PARKIR AKTIF -->
        <div class="table-card p-6">
            <h2 class="text-lg font-semibold mb-4 text-gray-700">
                Parkir Aktif
            </h2>

            <table class="min-w-full text-sm">
                <thead class="table-head-blue">
                    <tr>
                        <th class="px-4 py-3 text-left">ID Kartu</th>
                        <th class="px-4 py-3 text-left">Jam Masuk</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($in as $data)
                    <tr>
                        <td class="px-4 py-3">{{ $data->card_id }}</td>
                        <td class="px-4 py-3">{{ $data->checkin_time }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center py-4 text-gray-400">
                            Tidak ada kendaraan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- MENUNGGU PEMBAYARAN -->
        <div class="table-card p-6">
            <h2 class="text-lg font-semibold mb-4 text-gray-700">
                Menunggu Pembayaran
            </h2>

            <table class="min-w-full text-sm">
                <thead class="table-head-blue">
                    <tr>
                        <th class="px-4 py-3 text-left">ID Kartu</th>
                        <th class="px-4 py-3 text-left">Waktu Keluar</th>
                        <th class="px-4 py-3 text-left">Durasi</th>
                        <th class="px-4 py-3 text-left">Biaya</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($out as $data)
                    <tr>
                        <td class="px-4 py-3">{{ $data->card_id }}</td>
                        <td class="px-4 py-3">{{ $data->checkout_time }}</td>
                        <td class="px-4 py-3">{{ $data->duration }} jam</td>
                        <td class="px-4 py-3 font-semibold text-blue-600">
                            Rp {{ number_format($data->fee) }}
                        </td>
                        <td class="px-4 py-3">
                            <form action="/pay/{{ $data->id }}" method="POST">
                                @csrf
                                <button type="button"
                                    onclick="confirmOpen(this)"
                                    class="bg-green-600 text-white px-4 py-1 rounded-lg text-xs hover:bg-green-700 transition">
                                    Buka Palang
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-gray-400">
                            Tidak ada transaksi
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- LOG RIWAYAT -->
        <div class="table-card p-6">
            <h2 class="text-lg font-semibold mb-4 text-gray-700">
                Log Riwayat
            </h2>

            <table class="min-w-full text-sm">
                <thead class="table-head-blue">
                    <tr>
                        <th class="px-4 py-3 text-left">ID Kartu</th>
                        <th class="px-4 py-3 text-left">Masuk</th>
                        <th class="px-4 py-3 text-left">Keluar</th>
                        <th class="px-4 py-3 text-left">Durasi</th>
                        <th class="px-4 py-3 text-left">Biaya</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($done as $data)
                    <tr>
                        <td class="px-4 py-3">{{ $data->card_id }}</td>
                        <td class="px-4 py-3">{{ $data->checkin_time }}</td>
                        <td class="px-4 py-3">{{ $data->checkout_time }}</td>
                        <td class="px-4 py-3">{{ $data->duration }} jam</td>
                        <td class="px-4 py-3">
                            Rp {{ number_format($data->fee) }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-3 py-1 bg-gray-100 rounded-full text-xs">
                                {{ $data->status }}
                            </span>
                        </td>
                        <!-- CETAK STRUK -->
                        <td class="px-4 py-3">
                            <a href="/struk/{{ $data->id }}" target="_blank"
                            class="bg-blue-600 text-white px-3 py-1 rounded-lg text-xs hover:bg-blue-700">
                            Cetak struk
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-gray-400">
                            Belum ada data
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

<script>
function confirmOpen(button) {
    if (confirm("buka palang?")) {
        button.closest("form").submit();
    }
}
</script>

<script>
setTimeout(function(){
    location.reload();
}, 5000); 
</script>

</body>
</html>