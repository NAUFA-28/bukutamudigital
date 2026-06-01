<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Buku Tamu</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-br from-red-800 via-red-600 to-orange-400 min-h-screen text-white">
<div class="min-h-screen flex items-center justify-center px-10 gap-16">

    <!-- Kiri -->
    <div class="hidden lg:block max-w-xl text-white">

        <h1 class="text-6xl font-extrabold mb-6">
            Buku Tamu Digital
        </h1>

        <p class="text-2xl text-blue-100 mb-8">
            Sistem pengelolaan tamu, pengguna, dan kehadiran berbasis Laravel.
        </p>

        <div class="space-y-4 text-lg mb-8">
            <div>✅ Dashboard Admin</div>
            <div>✅ Manajemen Pengguna</div>
            <div>✅ Data Kehadiran</div>
            <div>✅ Laporan Buku Tamu</div>
        </div>

        <img
            src="https://images.unsplash.com/photo-1521791136064-7986c2920216?q=80&w=1200&auto=format&fit=crop"
            class="rounded-3xl shadow-2xl hover:scale-105 transition duration-500"
        >

    </div>

    <!-- Login Card -->
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-10">

        <div class="text-center mb-10">

             <h1 class="text-5xl font-extrabold text-red-700 mb-3">
                Buku Tamu
            </h1>

            <p class="text-gray-500 text-lg">
                Silakan login ke dashboard
            </p>

        </div>

        @if ($errors->any())
            <div class="bg-red-500 text-white p-4 rounded-2xl mb-5">
                Email atau password salah
            </div>
        @endif

        @if (session('status'))
            <div class="bg-green-500 text-white p-4 rounded-2xl mb-5">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">

            @csrf

            <!-- Email -->
            <div class="mb-5">

                <label class="block mb-2 font-bold text-gray-700">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    class="w-full p-4 rounded-2xl border border-gray-300 text-black bg-white focus:outline-none focus:ring-4 focus:ring-orange-300"
                >

            </div>

            <!-- Password -->
            <div class="mb-5">

                <label class="block mb-2 font-bold text-gray-700">
                    Password
                </label>

                <div class="relative">

                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        class="w-full p-4 rounded-2xl border border-gray-300 text-black bg-white focus:outline-none focus:ring-4 focus:ring-orange-300"
                        placeholder="Masukkan password"
                    >

                    <button
                        type="button"
                        onclick="togglePassword()"
                        class="absolute right-4 top-4 text-gray-500"
                    >
                        👁️
                    </button>

                </div>

            </div>

            <!-- Remember -->
            <div class="flex items-center mb-6">

                <input
                    type="checkbox"
                    name="remember"
                    class="rounded border-gray-300 text-blue-600 shadow-sm"
                >

                <span class="ml-2 text-gray-600">
                    Ingat saya
                </span>

            </div>

            <!-- Button -->
            <button
                type="submit"
                class="w-full bg-red-600 hover:bg-orange-500 transition duration-300 text-white font-bold py-4 rounded-2xl text-lg shadow-lg"
            >
                Login
            </button>

        </form>

    </div>

</div>

<script>

function togglePassword() {

    const password = document.getElementById('password');

    if (password.type === 'password') {
        password.type = 'text';
    } else {
        password.type = 'password';
    }

}

</script>

</body>
</html>