<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Portal Akademik SMAN Nusantara</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="max-w-md w-full p-4">
        <nav class="flex justify-center gap-6 mb-4 text-sm font-medium text-gray-600">
            <a href="{{ route('welcome') }}" class="hover:text-blue-600">Home</a>
            <a href="{{ route('profil.index') }}" class="hover:text-blue-600">Profil Sekolah</a>
        </nav>
        <div class="bg-white rounded-2xl shadow-xl p-8 md:p-12">
            <!-- Logo -->
            <div class="flex justify-center mb-8">
                <div class="bg-blue-600 text-white p-3 rounded-xl">
                    <i class="fas fa-school text-2xl"></i>
                </div>
            </div>

            <h2 class="text-2xl font-bold text-center text-gray-800 mb-2">Portal Akademik</h2>
            <p class="text-center text-gray-600 mb-8">Masuk untuk mengakses sistem sekolah</p>

            @if (session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email / NIP / NIS</label>
                    <input type="email" name="email" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="remember" id="remember" class="rounded text-blue-600 focus:ring-blue-500">
                        <label for="remember" class="text-sm text-gray-600">Ingat Saya</label>
                    </div>
                    <a href="#" class="text-sm text-blue-600 hover:underline">Lupa Sandi?</a>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white font-semibold py-3 rounded-lg hover:bg-blue-700 transition flex items-center justify-center gap-2">
                    <i class="fas fa-sign-in-alt"></i> MASUK
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-8">
                Akun guru, siswa, dan staf dibuat oleh Admin.
            </p>
            <p class="mt-2 text-center text-sm text-gray-500">
                Calon siswa baru? <a href="{{ route('ppdb.index') }}" class="font-semibold text-blue-600 hover:underline">Daftar PPDB di sini</a>.
            </p>
        </div>
    </div>

</body>
</html>