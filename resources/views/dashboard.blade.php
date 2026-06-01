<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

<!-- Sidebar -->
<div class="w-72 bg-gradient-to-b from-red-800 to-orange-600  text-white p-8">

    <!-- Logo -->
    <div class="flex items-center gap-3 mb-8">

        <div class="text-5xl">
            📘
        </div>

        <h1 class="text-3xl font-extrabold leading-tight">
            Buku Tamu Digital
        </h1>

    </div>

    <!-- User Info -->
    <div class="flex items-center gap-3 mb-6">

        <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-blue-700 text-xl">
            👤
        </div>

        <div>
            <p class="font-bold">
                {{ auth()->user()->name }}
            </p>

            <p class="text-blue-200 text-sm">
                {{ auth()->user()->role }}
            </p>
        </div>

    </div>

    <p class="text-blue-200 mb-8">
        {{ now()->format('d M Y') }}
    </p>

    <!-- User -->
    <p class="text-blue-100 mb-10">
        Halo, {{ auth()->user()->name }}
    </p>

    <ul class="space-y-5">

            <!-- Dashboard -->
            <li>
                <a
                    href="/dashboard"
                    class="block bg-white text-red-600 p-4 rounded-2xl hover:bg-orange-100 hover:text-orange-700 hover:translate-x-2 duration-300 transition-all text-lg"
                >
                    📊 Dashboard
                </a>
            </li>

            <!-- Attendance -->
            <li>
                <a
                    href="/attendances"
                    class="block bg-white text-red-600 p-4 rounded-2xl hover:bg-orange-100 hover:text-orange-700 hover:translate-x-2 duration-300 transition-all text-lg"
                >
                    👥 Kehadiran
                </a>
            </li>

            <!-- Users -->
@if(auth()->user()->role == 'admin')

<li>
    <a
        href="/users"
        class="block bg-white text-red-600 p-4 rounded-2xl hover:bg-orange-100 hover:text-orange-700 hover:translate-x-2 duration-300 transition-all text-lg"
    >
        👤 Users
    </a>
</li>

@endif

            <!-- Logout -->
            <li>
                <div class="bg-white/10 rounded-2xl p-4 text-sm">

    <p>
        👤 User: {{ $totalUser }}
    </p>

    <p class="mt-2">
        📅 Kehadiran: {{ $totalAttendance }}
    </p>

</div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        class="w-full bg-red-500 hover:bg-red-600 hover:scale-105 duration-300 transition-all p-4 rounded-2xl text-left"
                    >
                        ⎋ Keluar
                    </button>

                </form>

            </li>
            <div class="mt-10 text-center text-blue-200 text-sm">

    Buku Tamu Digital v1.0

</div>

        </ul>

        <!-- Footer -->
        <div class="mt-20 text-sm text-blue-200">
            senggol dong• Buku Tamu Digital
        </div>

    </div>

    <!-- Content -->
    <div class="flex-1 p-10">

        <!-- Header -->
        <div class="mb-10">

            <h1 class="text-5xl font-extrabold mb-2">
                Dashboard Admin
            </h1>

            <p class="text-gray-500 text-lg">
                Selamat datang di sistem buku tamu
            </p>

            <p class="text-blue-700 font-bold mt-2 text-xl">
                Role:
                {{ auth()->user()->role }}
            </p>

        </div>

        <!-- Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

@if(auth()->user()->role == 'admin')

<!-- User Card -->
<a
    href="/users"
    class="bg-white rounded-3xl p-8 shadow-lg hover:scale-105 transition block"
>

    <div class="flex items-center justify-between">

        <div>

            <h2 class="text-gray-500 text-xl">
                Total Pengguna
            </h2>

            <p class="text-6xl font-extrabold text-blue-700 mt-4">
                {{ $totalUser }}
            </p>

        </div>

        <div class="text-6xl">
            👤
        </div>

    </div>

</a>

@endif
            <!-- Attendance Card -->
            <a
                href="/attendances"
                class="bg-white rounded-3xl p-8 shadow-lg hover:scale-105 hover:-translate-y-2 duration-300 transition-all block"
            >

                <div class="flex items-center justify-between">

                    <div>

                        <h2 class="text-gray-500 text-xl">
                            Total Kehadiran
                        </h2>

                        <p class="text-6xl font-extrabold text-green-600 mt-4">
                            {{ $totalAttendance }}
                        </p>

                    </div>

                    <div class="text-6xl">
                        📅
                    </div>

                </div>

            </a>

            <!-- Chart Card -->
            <a
                href="/attendances"
                class="bg-white rounded-3xl p-8 shadow-lg hover:scale-105 transition block"
            >

                <h2 class="text-2xl font-bold mb-5">
                    📈 Grafik Kehadiran
                </h2>

                <canvas id="attendanceChart"></canvas>

            </a>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('attendanceChart');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: [
            'Senin',
            'Selasa',
            'Rabu',
            'Kamis',
            'Jumat'
        ],

        datasets: [{

            label: 'Jumlah Kehadiran',

            data: [12, 19, 8, 15, 10],

            borderWidth: 1

        }]

    },

    options: {
        responsive: true
    }

});

</script>

</body>
</html>