<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/feather-icons"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
    background:#f1f4f9;
    font-family: system-ui;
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
    margin:14px -10px;
}

/* CARD */
.card {
    background:white;
    border-radius:14px;
    box-shadow:0 0.2rem 1.5rem rgba(0,0,0,.1);
    padding:20px;
}

/* STAT */
.stat-card {
    border-left:5px solid;
    position:relative;
}

.stat-icon {
    position:absolute;
    right:15px;
    top:15px;
    opacity:.12;
    width:40px;
    height:40px;
}

/* TABLE */
.table-card {
    background:white;
    border-radius:14px;
    box-shadow:0 0.2rem 1.5rem rgba(0,0,0,.1);
}

canvas {
    width: 100% !important;
    height: 260px !important;
}

.card canvas {
    margin-top: 10px;
}
</style>
</head>

<body class="flex">
    @if(session('success'))
    <script>
        alert("{{ session('success') }}");
    </script>
    @endif

  

<!-- SIDEBAR -->
<div class="w-64 sidebar text-white p-6 flex flex-col">

    <div class="flex items-center gap-3">
        <div class="bg-white/20 p-2 rounded-md">
            <i data-feather="smile"></i>
        </div>
        <div class="text-base font-semibold">ADMIN</div>
    </div>

    <div class="sidebar-divider"></div>

    <nav class="space-y-3 text-sm">
        <a class="flex items-center gap-2">
            <i data-feather="home"></i>
            Dashboard
        </a>
    </nav>

    <div class="sidebar-divider"></div>

    <a href="/logout" class="flex items-center gap-2 text-red-200 hover:text-white mt-auto">
        <i data-feather="log-out"></i>
        Logout
    </a>

</div>

<!-- MAIN -->
<div class="flex-1">

<!-- HEADER -->
<div class="bg-white px-10 py-5 flex justify-between items-center border-b">
    <h1 class="text-xl font-semibold text-gray-700">Dashboard</h1>

    <div class="flex items-center gap-3">
        <div class="text-right">
            <div class="text-sm font-semibold">Admin</div>
            <div class="text-xs text-gray-500">Manajemen User</div>
        </div>
        <div class="w-10 h-10 bg-blue-600 text-white flex items-center justify-center rounded-full">
            A
        </div>
    </div>
</div>

<div class="p-10 space-y-8">

<!-- STAT CARD -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-6">

    <div class="card stat-card border-blue-500">
        <div class="text-xs text-blue-600 font-bold uppercase">Total User</div>
        <div class="text-2xl font-bold mt-2">{{ count($users) }}</div>
        <i data-feather="users" class="stat-icon text-blue-600"></i>
    </div>

    <div class="card stat-card border-green-500">
        <div class="text-xs text-green-600 font-bold uppercase">Admin</div>
        <div class="text-2xl font-bold mt-2">
            {{ $users->where('role','admin')->count() }}
        </div>
        <i data-feather="shield" class="stat-icon text-green-600"></i>
    </div>

    <div class="card stat-card border-yellow-500">
        <div class="text-xs text-yellow-600 font-bold uppercase">Petugas</div>
        <div class="text-2xl font-bold mt-2">
            {{ $users->where('role','petugas')->count() }}
        </div>
        <i data-feather="user-check" class="stat-icon text-yellow-500"></i>
    </div>

    <div class="card stat-card border-purple-500">
        <div class="text-xs text-purple-600 font-bold uppercase">Owner</div>
        <div class="text-2xl font-bold mt-2">
            {{ $users->where('role','owner')->count() }}
        </div>
        <i data-feather="user" class="stat-icon text-purple-500"></i>
    </div>

</div>

<!-- CHART (TIDAK DIUBAH STRUKTUR, HANYA TERPENGARUH CSS) -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <div class="card">
        <h3 class="text-sm font-semibold text-gray-700">
            Statistik User
        </h3>
        <canvas id="userChart"></canvas>
    </div>

    <div class="card">
        <h3 class="text-sm font-semibold text-gray-700">
            Distribusi Role
        </h3>
        <canvas id="roleChart"></canvas>
    </div>


</div>


<div class="table-card p-6 overflow-x-auto">

<!-- HEADER TABLE -->
<div class="flex justify-between items-center mb-4">
    <h2 class="text-lg font-semibold text-gray-700">Data User</h2>

    <a href="/admin/create" 
       class="bg-blue-600 text-white px-5 py-2 rounded-lg text-sm hover:bg-blue-700">
       + Tambah User
    </a>
</div>

<table class="min-w-full text-sm border border-gray-200 rounded-lg overflow-hidden">

<thead class="bg-blue-100">
<tr>
    <th class="px-5 py-3 text-left">Nama</th>
    <th class="px-5 py-3 text-left">Email</th>
    <th class="px-5 py-3 text-left">Role</th>
    <th class="px-5 py-3 text-left">Aksi</th>
</tr>
</thead>

<tbody class="divide-y">

@forelse($users as $user)
<tr class="hover:bg-gray-50">

    <td class="px-5 py-3">{{ $user->name }}</td>
    <td class="px-5 py-3">{{ $user->email }}</td>

    <td class="px-5 py-3">
        <span class="px-3 py-1 bg-gray-100 rounded-full text-xs">
            {{ $user->role }}
        </span>
    </td>

    <td class="px-5 py-3 flex gap-2">
        <a href="/admin/edit/{{ $user->id }}"
           class="bg-yellow-500 text-white px-3 py-1 rounded text-xs">
            Ubah
        </a>

        <form action="/admin/delete/{{ $user->id }}" method="POST" 
            onsubmit="return confirm('Yakin mau hapus user ini?')">
            @csrf
            <button class="bg-red-600 text-white px-3 py-1 rounded text-xs">
                Hapus
            </button>
        </form>
    </td>

</tr>
@empty
<tr>
    <td colspan="4" class="text-center py-5 text-gray-400">
        Tidak ada data user
    </td>
</tr>
@endforelse

</tbody>
</table>


</div>
<div class="table-card p-6 mt-8">
    <h2 class="text-lg font-semibold text-gray-700 mb-4">Log Aktivitas</h2>

    <table class="min-w-full text-sm border border-gray-200 rounded-lg overflow-hidden">
        <thead class="bg-blue-100">
            <tr>
                <th class="px-5 py-3 text-left">Waktu</th>
                <th class="px-5 py-3 text-left">Aktivitas</th>
            </tr>
        </thead>

        <tbody class="divide-y">
            @forelse($logs as $log)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 whitespace-nowrap">
                    {{ $log->waktu_aktivitas }}
                </td>
                <td class="px-5 py-3">
                    {{ $log->aktivitas }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="2" class="text-center py-5 text-gray-400">
                    Belum ada aktivitas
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

const admin = {{ $users->where('role','admin')->count() }};
const petugas = {{ $users->where('role','petugas')->count() }};
const owner = {{ $users->where('role','owner')->count() }};

new Chart(document.getElementById('userChart'), {
    type: 'bar',
    data: {
        labels: ['Admin','Petugas','Owner'],
        datasets: [{
            data: [admin, petugas, owner]
        }]
    }
});

new Chart(document.getElementById('roleChart'), {
    type: 'doughnut',
    data: {
        labels: ['Admin','Petugas','Owner'],
        datasets: [{
            data: [admin, petugas, owner]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false, 
        plugins: {
            legend: {
                position: 'top'
            }
        }
    }
});


</script>

</body>
</html>