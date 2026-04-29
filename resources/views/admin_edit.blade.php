<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit User</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/feather-icons"></script>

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

/* GARIS */
.sidebar-divider {
    height:1px;
    background: rgba(255,255,255,0.25);
    margin:14px -10px;
}
</style>
</head>

<body class="flex">
    @if(session('success'))
<script>
    alert("{{ session('success') }}");
</script>
@endif

@if(session('error'))
<script>
    alert("{{ session('error') }}");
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
        <a href="/admin" class="flex items-center gap-2">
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

    <!-- CONTENT -->
    <div class="p-10 flex justify-center">

        <!-- CARD -->
        <div class="bg-white p-8 rounded-xl shadow w-full max-w-lg">

            <h2 class="text-xl font-semibold mb-6 text-center text-blue-600">
                Ubah User
            </h2>

            <!-- VALIDASI ERROR -->
            @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 mb-4 rounded text-sm">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- FORM -->
            <form method="POST" action="/admin/update/{{ $user->id }}">
            @csrf

            <!-- NAMA -->
            <label class="text-sm text-gray-600">Nama :</label>
            <input name="name" value="{{ $user->name }}"
            class="w-full bg-gray-100 px-3 py-3 mb-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">

            <!-- EMAIL -->
            <label class="text-sm text-gray-600">Email :</label>
            <input name="email" value="{{ $user->email }}"
            class="w-full bg-gray-100 px-3 py-3 mb-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">

            <!-- PASSWORD -->
            <label class="text-sm text-gray-600">Password :</label>
            <input name="password" type="password" placeholder="Kosongkan jika tidak diubah"
            class="w-full bg-gray-100 px-3 py-3 mb-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">

            <!-- ROLE -->
            <label class="text-sm text-gray-600">Role :</label>
            <select name="role"
            class="w-full bg-gray-100 px-3 py-3 mb-6 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">

                <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
                <option value="petugas" {{ $user->role=='petugas'?'selected':'' }}>Petugas</option>
                <option value="owner" {{ $user->role=='owner'?'selected':'' }}>Owner</option>

            </select>

            <!-- BUTTON -->
            <div class="flex justify-between">
                <a href="/admin" 
                   class="bg-blue-600 text-white px-6 py-2 rounded-full hover:bg-blue-700 transition">
                   Kembali
                </a>

                <button 
                class="bg-green-600 text-white px-6 py-2 rounded-full hover:bg-green-700 transition">
                    Ubah
                </button>
            </div>

            </form>

        </div>

    </div>

</div>

<script>
feather.replace()
</script>

</body>
</html>