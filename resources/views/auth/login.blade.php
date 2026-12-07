<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LUMÉA Accessories</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-stone-100 flex items-center justify-center p-5">

    <div class="bg-white w-full max-w-md p-8 shadow-xl rounded-xl">

        <div class="text-center mb-8">
            <h1 class="text-3xl font-black tracking-widest">
                LUMÉA
            </h1>
            <p class="text-gray-500 mt-2">Silakan login ke akun kamu</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-5 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label class="block mb-2 font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    required
                    class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-amber-600 outline-none">
            </div>

            <div class="mb-6">
                <label class="block mb-2 font-medium">Password</label>
                <input type="password" name="password"
                    placeholder="Masukkan password"
                    required
                    class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-amber-600 outline-none">
            </div>

            <button type="submit"
                class="w-full bg-gray-900 text-white py-3 rounded-lg hover:bg-amber-700 transition">
                Login
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-6">
            Belum punya akun?
            <a href="{{ url('/register') }}" class="text-amber-700 font-bold">
                Daftar sekarang
            </a>
        </p>

        <a href="/" class="block text-center text-sm text-gray-400 mt-5">
            ← Kembali ke beranda
        </a>

    </div>

</body>
</html>
