<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — TokoKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background: linear-gradient(135deg, #f97316 0%, #ea580c 50%, #c2410c 100%); }
        .card { animation: slideUp .4s ease; }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .input-field:focus { border-color: #f97316; box-shadow: 0 0 0 3px rgba(249,115,22,.15); }
        .strength-bar { transition: width .3s ease, background .3s ease; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="card w-full max-w-md">

        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white rounded-2xl shadow-lg mb-4">
                <i class="fa-solid fa-store text-orange-500 text-2xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-white">TokoKu</h1>
            <p class="text-orange-100 text-sm mt-1">Bergabung Dan Mulai Belanja</p>
        </div>

        <div class="bg-white rounded-3xl shadow-2xl p-8">
            <h2 class="text-xl font-bold text-gray-800 mb-1">Buat Akun Baru</h2>
            <p class="text-gray-400 text-sm mb-6">Isi Data Diri Kamu Untuk Mendaftar</p>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4 text-sm">
                    <p class="font-semibold flex items-center gap-2 mb-1">
                        <i class="fa-solid fa-circle-exclamation"></i> Terjadi Kesalahan :
                    </p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Nama Lengkap
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                            <i class="fa-solid fa-user text-sm"></i>
                        </span>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama Lengkap Kamu" required autofocus class="input-field w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm outline-none transition bg-gray-50 focus:bg-white">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Email
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                            <i class="fa-solid fa-envelope text-sm"></i>
                        </span>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com" required class="input-field w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm outline-none transition bg-gray-50 focus:bg-white">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Password
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                            <i class="fa-solid fa-lock text-sm"></i>
                        </span>
                        <input type="password" name="password" id="password" placeholder="Min. 8 Karakter" required oninput="checkStrength(this.value)" class="input-field w-full pl-10 pr-11 py-3 border border-gray-200 rounded-xl text-sm outline-none transition bg-gray-50 focus:bg-white">
                        <button type="button" onclick="togglePass('password','eye1')" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <i id="eye1" class="fa-solid fa-eye text-sm"></i>
                        </button>
                    </div>
                    <div class="mt-2 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                        <div id="strength-bar" class="strength-bar h-full w-0 rounded-full"></div>
                    </div>
                    <p id="strength-label" class="text-xs text-gray-400 mt-1"></p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Konfirmasi Password
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                            <i class="fa-solid fa-shield-halved text-sm"></i>
                        </span>
                        <input type="password" name="password_confirmation" id="password2" placeholder="Ulangi Password" required class="input-field w-full pl-10 pr-11 py-3 border border-gray-200 rounded-xl text-sm outline-none transition bg-gray-50 focus:bg-white">
                        <button type="button" onclick="togglePass('password2','eye2')" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <i id="eye2" class="fa-solid fa-eye text-sm"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-start gap-2 text-sm text-gray-500">
                    <input type="checkbox" required
                           class="w-4 h-4 mt-0.5 accent-orange-500 cursor-pointer">
                    <span>Saya Menyetujui
                        <span class="text-orange-500 font-semibold cursor-pointer">
                            Syarat & Ketentuan
                        </span>
                        Yang Berlaku
                    </span>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-orange-500 to-orange-600 text-white font-bold py-3.5 rounded-xl shadow-lg hover:from-orange-600 hover:to-orange-700 active:scale-95 transition-all duration-200">
                    <i class="fa-solid fa-user-plus mr-2"></i>
                    Daftar Sekarang
                </button>
            </form>

            <div class="flex items-center gap-3 my-6">
                <div class="flex-1 h-px bg-gray-200"></div>
                <span class="text-xs text-gray-400 font-medium">ATAU</span>
                <div class="flex-1 h-px bg-gray-200"></div>
            </div>

            <p class="text-center text-sm text-gray-500">
                Sudah Punya Akun?
                <a href="{{ route('login') }}" class="text-orange-500 font-bold hover:text-orange-600 transition">
                    Masuk Di Sini
                </a>
            </p>
        </div>

        <p class="text-center text-orange-200 text-xs mt-6">
            © {{ date('Y') }} TokoKu. All Rights Reserved
        </p>
    </div>

    <script>
        function togglePass(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon  = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        function checkStrength(val) {
            const bar   = document.getElementById('strength-bar');
            const label = document.getElementById('strength-label');
            let score = 0;

            if (val.length >= 8) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            const levels = [
                { w: '0%', bg: '', text: '' },
                { w: '25%', bg: '#EF4444', text: '🔴 Lemah' },
                { w: '50%', bg: '#F97316', text: '🟠 Cukup' },
                { w: '75%', bg: '#EAB308', text: '🟡 Kuat' },
                { w: '100%', bg: '#22C55E', text: '🟢 Sangat Kuat' },
            ];

            bar.style.width = levels[score].w;
            bar.style.background = levels[score].bg;
            label.textContent = levels[score].text;
        }
    </script>
</body>
</html>