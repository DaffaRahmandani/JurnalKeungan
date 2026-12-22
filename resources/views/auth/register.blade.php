<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Jurnal Keuangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="h-screen flex overflow-hidden bg-white">

    <div class="w-full lg:w-1/2 flex items-center justify-center bg-white p-8 lg:p-24 overflow-y-auto">
        <div class="w-full max-w-md">

            <div class="mb-8">
                <h3 class="text-3xl font-semibold text-gray-800 mb-2">Buat Akun Baru</h3>
                <p class="text-gray-500 font-light text-sm">Bergabunglah untuk mulai mencatat keuangan.</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 bg-red-50 text-red-600 p-3 rounded text-sm border border-red-100">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                    <input type="text" name="name"
                        class="w-full px-4 py-3 rounded border border-gray-300 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors bg-gray-50"
                        placeholder="Nama Anda" required>
                </div>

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
                        placeholder="Minimal 6 karakter" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Ulangi Kata Sandi</label>
                    <input type="password" name="password_confirmation"
                        class="w-full px-4 py-3 rounded border border-gray-300 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors bg-gray-50"
                        placeholder="Masukan ulang sandi" required>
                </div>

                <button type="submit"
                    class="w-full bg-slate-900 text-white font-medium py-3 rounded hover:bg-slate-800 transition duration-300 shadow-lg mt-4">
                    Daftar Sekarang
                </button>
            </form>

            <div class="mt-8 text-center text-sm text-gray-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-indigo-600 font-medium hover:underline">Masuk disini</a>
            </div>
        </div>
    </div>

    <div class="hidden lg:block w-1/2 relative">
        <img class="absolute inset-0 h-full w-full object-cover"
             src="https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?q=80&w=2070&auto=format&fit=crop"
             alt="Financial Planning">

        <div class="absolute inset-0 bg-slate-900 opacity-10"></div>
    </div>

</body>
</html>
