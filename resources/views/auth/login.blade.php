<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Cloudy Memory Match</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-sky-100 via-blue-50 to-indigo-100 min-h-screen flex items-center justify-center p-4 font-sans text-slate-700">

    <div class="bg-white/90 backdrop-blur-md w-full max-w-md rounded-3xl shadow-xl p-8 border border-sky-100">
        <div class="text-center mb-6">
            <div class="text-4xl mb-2">☁️</div>
            <h1 class="text-2xl font-bold text-sky-600">Cloudy Memory Match</h1>
            <p class="text-sm text-slate-500 mt-1">Login dulu yuk sebelum mulai main &amp; catat rank kamu!</p>
        </div>

        @if (session('status'))
            <div class="mb-4 text-sm text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-xl px-4 py-2.5">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 text-sm text-rose-700 bg-rose-50 border border-rose-200 rounded-xl px-4 py-2.5">
                Email atau password belum sesuai. Cek lagi atau daftar akun baru dulu.
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                    class="w-full px-4 py-2.5 rounded-xl border border-sky-200 bg-sky-50/40 focus:outline-none focus:ring-2 focus:ring-sky-400 focus:bg-white transition">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    class="w-full px-4 py-2.5 rounded-xl border border-sky-200 bg-sky-50/40 focus:outline-none focus:ring-2 focus:ring-sky-400 focus:bg-white transition">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-sky-300 text-sky-500 focus:ring-sky-400">
                    <span>Ingat saya</span>
                </label>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="font-semibold text-sky-600 hover:text-sky-700 hover:underline">
                        Belum punya akun? Daftar
                    </a>
                @endif
            </div>

            <button type="submit"
                class="w-full bg-sky-500 hover:bg-sky-600 text-white font-bold py-3 rounded-xl shadow-md transition cursor-pointer">
                Masuk &amp; Mulai Main
            </button>
        </form>
    </div>

</body>
</html>