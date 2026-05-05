<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .sidebar-link { transition: all .2s; }
        .sidebar-link:hover { transform: translateX(4px); }
        .card-hover { transition: all .25s; }
        .card-hover:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0,0,0,.1); }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex font-sans">

    {{-- Sidebar --}}
    <aside class="w-64 bg-gradient-to-b from-indigo-900 to-indigo-800 text-white flex flex-col min-h-screen shadow-2xl">
        <div class="p-6 border-b border-indigo-700">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-indigo-500 rounded-xl flex items-center justify-center">
                    <i class="fa-solid fa-store text-white"></i>
                </div>
                <div>
                    <p class="font-bold text-lg leading-none">TokoKu</p>
                    <p class="text-indigo-300 text-xs mt-1">Admin Panel</p>
                </div>
            </div>
        </div>

        <nav class="flex flex-col gap-1 p-4 flex-1">
            <p class="text-indigo-400 text-xs font-semibold uppercase tracking-widest px-3 mb-2">Menu</p>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-white/20 text-white' : 'text-indigo-200 hover:bg-white/10 hover:text-white' }}">
                <i class="fa-solid fa-gauge-high w-4"></i> Dashboard
            </a>
            <a href="{{ route('admin.products.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('admin.products*') ? 'bg-white/20 text-white' : 'text-indigo-200 hover:bg-white/10 hover:text-white' }}">
                <i class="fa-solid fa-box w-4"></i> Manajemen Produk
            </a>
            <a href="{{ route('admin.orders') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('admin.orders*') ? 'bg-white/20 text-white' : 'text-indigo-200 hover:bg-white/10 hover:text-white' }}">
                <i class="fa-solid fa-bag-shopping w-4"></i> Daftar Pesanan
            </a>
        </nav>

        <div class="p-4 border-t border-indigo-700">
            <div class="flex items-center gap-3 px-3 mb-3">
                <div class="w-8 h-8 bg-indigo-500 rounded-full flex items-center justify-center text-sm font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div>
                    <p class="text-sm font-medium leading-none">{{ auth()->user()->name }}</p>
                    <p class="text-indigo-300 text-xs mt-1">Administrator</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="sidebar-link w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-indigo-200 hover:bg-red-500/20 hover:text-red-300 transition">
                    <i class="fa-solid fa-right-from-bracket w-4"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- Main --}}
    <div class="flex-1 flex flex-col">
        {{-- Topbar --}}
        <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between">
            <div>
                <h1 class="text-lg font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                <p class="text-xs text-gray-400 mt-0.5">@yield('page-sub', 'Selamat Datang Kembali!')</p>
            </div>
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <i class="fa-regular fa-clock"></i>
                <span id="clock"></span>
            </div>
        </header>

        <main class="flex-1 p-8">
            @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-green-500"></i>
                    {{ session('success') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>

    <script>
        const cl = document.getElementById('clock');
        if (cl) {
            const tick = () => cl.textContent = new Date().toLocaleTimeString('id-ID');
            tick(); setInterval(tick, 1000);
        }
    </script>
</body>
</html>