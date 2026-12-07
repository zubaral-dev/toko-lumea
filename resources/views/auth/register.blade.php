<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - LUMÉA Accessories</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-stone-100 flex items-center justify-center p-5">

    <div class="bg-white w-full max-w-md p-8 shadow-xl rounded-xl">

        <div class="text-center mb-8">
            <h1 class="text-3xl font-black tracking-widest">
                LUMÉA
            </h1>
            <p class="text-gray-500 mt-2">Buat akun pelanggan baru</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-5 text-sm">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ url('/register') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block mb-2 font-medium">Nama Lengkap</label>
                <input type="text" name="name"
                    value="{{ old('name') }}"
                    placeholder="Nama lengkap"
                    required
                    class="w-full border p-3 rounded-lg">
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-medium">Email</label>
                <input type="email" name="email"
                    value="{{ old('email') }}"
                    placeholder="Email aktif"
                    required
                    class="w-full border p-3 rounded-lg">
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-medium">Password</label>
                <input type="password" name="password"
                    placeholder="Minimal 8 karakter"
                    required
                    class="w-full border p-3 rounded-lg">
            </div>

            <div class="mb-6">
                <label class="block mb-2 font-medium">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                    placeholder="Ulangi password"
                    required
                    class="w-full border p-3 rounded-lg">
            </div>

            <button type="submit"
                class="w-full bg-gray-900 text-white py-3 rounded-lg hover:bg-amber-700 transition">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-6">
            Sudah punya akun?
            <a href="{{ url('/login') }}" class="text-amber-700 font-bold">
                Login
            </a>
        </p>

    </div>

</body>
</html>
