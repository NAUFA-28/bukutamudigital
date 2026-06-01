<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Digital</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-br from-red-900 via-red-700 to-orange-500 min-h-screen text-white">
    <!-- Navbar -->
    <nav class="flex justify-between items-center px-10 py-6 backdrop-blur-md bg-white/10 sticky top-0 z-50">

        <h1 class="text-3xl font-extrabold">
            Buku Tamu Digital
        </h1>

        <a
            href="/login"
            class="bg-white text-blue-700 px-6 py-3 rounded-2xl font-bold hover:bg-gray-200 hover:scale-105 shadow-2xl transition duration-300"
        >
            Login
        </a>

    </nav>

    <!-- Hero -->
    <section class="flex flex-col md:flex-row items-center justify-between px-10 py-20">

        <!-- Text -->
        <div class="max-w-xl animate-pulse">

            <h1 class="text-6xl font-extrabold leading-tight mb-6">
                Sistem Buku Tamu Modern
            </h1>

            <p class="text-xl text-blue-100 mb-8">
                Kelola data tamu, kehadiran, dan dashboard admin
                dengan mudah dan modern.
            </p>

            <div class="flex gap-5">

                <a
                    href="/login"
                    class="bg-white text-blue-700 px-8 py-4 rounded-2xl font-bold hover:bg-gray-200 hover:scale-105 shadow-2xl transition duration-300"
                >
                    Login Sekarang
                </a>

            </div>

        </div>

        <!-- Image -->
        <div class="mt-16 md:mt-0">

            <img
                src="https://images.unsplash.com/photo-1521791136064-7986c2920216?q=80&w=1200&auto=format&fit=crop"
                class="w-[600px] rounded-3xl shadow-2xl hover:scale-105 transition duration-500"
            >

        </div>

    </section>

    <!-- Features -->
    <section class="px-10 pb-20">

        <h2 class="text-4xl font-extrabold text-center mb-14">
            Fitur Aplikasi
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <!-- Card 1 -->
            <div class="bg-white text-gray-800 p-8 rounded-3xl shadow-lg hover:scale-105 hover:-translate-y-2 transition duration-300">

                <div class="text-5xl mb-5">
                    📊
                </div>

                <h3 class="text-2xl font-bold mb-3">
                    Dashboard Modern
                </h3>

                <p>
                    Monitoring data tamu dan statistik kehadiran secara realtime.
                </p>

            </div>

            <!-- Card 2 -->
            <div class="bg-white text-gray-800 p-8 rounded-3xl shadow-lg hover:scale-105 hover:-translate-y-2 transition duration-300">

                <div class="text-5xl mb-5">
                    👥
                </div>

                <h3 class="text-2xl font-bold mb-3">
                    Manajemen Kehadiran
                </h3>

                <p>
                    Tambah, edit, hapus, dan cari data tamu dengan mudah.
                </p>

            </div>

            <!-- Card 3 -->
            <div class="bg-white text-gray-800 p-8 rounded-3xl shadow-lg hover:scale-105 hover:-translate-y-2 transition duration-300">

                <div class="text-5xl mb-5">
                    🔐
                </div>

                <h3 class="text-2xl font-bold mb-3">
                    Login Aman
                </h3>

                <p>
                    Sistem role admin dan petugas dengan keamanan Laravel.
                </p>

            </div>

        </div>

    </section>

    <!-- Footer -->
    <footer class="text-center text-white py-6 border-t border-white/20">
        © 2026 Buku Tamu Digital • SENGGOL DON
    </footer>

</body>
</html>