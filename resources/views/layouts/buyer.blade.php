<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .nav-link { transition: all .2s; }
        .nav-link:hover { transform: translateY(-1px); }
        .product-card { transition: all .25s; }
        .product-card:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(0,0,0,.1); }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

    {{-- Navbar --}}
    <nav class="bg-white shadow-sm sticky top-0 z-50 border-b border-gray-100">
        <div class="max-w-6xl mx-auto px-6 py-3 flex justify-between items-center">
            <a href="{{ route('buyer.home') }}" class="flex items-center gap-2">
                <div class="w-8 h-8 bg-orange-500 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-store text-white text-sm"></i>
                </div>
                <span class="text-xl font-bold text-gray-800">Toko<span class="text-orange-500">Ku</span></span>
            </a>

            <div class="flex items-center gap-1">
                <a href="{{ route('buyer.home') }}" class="nav-link px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('buyer.home') ? 'bg-orange-50 text-orange-600' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-house mr-1"></i> Beranda
                </a>
                <a href="{{ route('buyer.history') }}" class="nav-link px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('buyer.history') ? 'bg-orange-50 text-orange-600' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-clock-rotate-left mr-1"></i> Pesanan
                </a>
                <a href="{{ route('buyer.profile') }}" class="nav-link px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('buyer.profile') ? 'bg-orange-50 text-orange-600' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-user mr-1"></i> Profil
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline ml-2">
                    @csrf
                    <button class="nav-link px-4 py-2 rounded-lg text-sm font-medium text-red-500 hover:bg-red-50 transition">
                        <i class="fa-solid fa-right-from-bracket mr-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-6 py-8">
        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-green-500"></i>
                {{ session('success') }}
            </div>
        @endif
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="border-t border-gray-200 mt-16 py-8 text-center text-sm text-gray-400">
        © {{ date('Y') }} TokoKu — Belanja Mudah, Cepat & Aman
    </footer>
</body>
</html>