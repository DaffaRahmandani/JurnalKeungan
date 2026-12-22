<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Jurnal Keuangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="h-screen flex overflow-hidden bg-white">

    <div class="w-full lg:w-1/2 flex items-center justify-center bg-white p-8 lg:p-24 overflow-y-auto">
        <div class="w-full max-w-md">

            <div class="mb-10">
                <h3 class="text-3xl font-semibold text-gray-800 mb-2">Login Jurnal Keuangan</h3>
                <p class="text-gray-500 font-light text-sm">Masuk untuk mengelola laporan dan arus kas.</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 bg-red-50 text-red-600 p-3 rounded text-sm border border-red-100">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Email</label>
                    <input type="email" name="email"
                        class="w-full px-4 py-3 rounded border border-gray-300 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors bg-gray-50"
                        placeholder="nama@perusahaan.com" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kata Sandi</label>
                    <input type="password" name="password"
                        class="w-full px-4 py-3 rounded border border-gray-300 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors bg-gray-50"
                        placeholder="Masukan sandi anda" required>
                </div>

                <div class="flex items-center justify-between text-sm">
                    <div class="flex items-center">
                        <input type="checkbox" name="remember" id="remember" class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                        <label for="remember" class="ml-2 text-gray-600">Ingat Saya</label>
                    </div>
                    <a href="#" class="text-indigo-600 hover:text-indigo-800 font-medium">Lupa Password?</a>
                </div>

                <button type="submit"
                    class="w-full bg-slate-900 text-white font-medium py-3 rounded hover:bg-slate-800 transition duration-300 shadow-lg">
                    Masuk Sekarang
                </button>
            </form>

            <div class="mt-8 text-center text-sm text-gray-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-indigo-600 font-medium hover:underline">Daftar disini</a>
            </div>
            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-300"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-2 bg-white text-gray-500">Atau masuk dengan</span>
                </div>
            </div>

            <a href="{{ route('google.login') }}"
               class="w-full flex items-center justify-center gap-3 bg-white text-gray-700 border border-gray-300 font-medium py-3 rounded hover:bg-gray-50 transition duration-300 shadow-sm">
                <svg class="w-5 h-5" viewBox="0 0 24 24">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                Google Account
            </a>
        </div>
    </div>

    <div class="hidden lg:block w-1/2 relative">
        <img class="absolute inset-0 h-full w-full object-cover"
             src="https://images.unsplash.com/photo-1497215728101-856f4ea42174?q=80&w=2070&auto=format&fit=crop"
             alt="Office Setup">

        <div class="absolute inset-0 bg-slate-900 opacity-10"></div>
    </div>

</body>
</html>
