<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MagangPro')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom Styles -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #0f0c14;
            color: white;
            background-image:
                radial-gradient(circle at 20% 30%, rgba(79, 70, 229, 0.1) 0%, transparent 20%),
                radial-gradient(circle at 80% 70%, rgba(147, 51, 234, 0.1) 0%, transparent 20%);
        }
        .gradient-bg {
            background: linear-gradient(135deg, #1e0b36, #0f0c14);
        }
        .btn-purple {
            @apply bg-transparent border border-purple-500 text-purple-300 hover:bg-purple-900/20 px-6 py-3 rounded-lg transition;
        }
        .btn-primary {
            @apply bg-purple-600 hover:bg-purple-700 text-white font-medium py-3 px-6 rounded-lg transition;
        }
        .card {
            @apply bg-gray-900/50 border border-gray-800 rounded-xl p-6 shadow-lg backdrop-blur-sm;
        }
        .nav-link {
            @apply text-gray-300 hover:text-white px-4 py-2 rounded-md transition;
        }
        .nav-link.active {
            @apply bg-purple-700 text-white;
        }
        .hero-title {
            font-size: 3.5rem;
            line-height: 1.1;
            font-weight: 700;
            letter-spacing: -0.02em;
        }
        .hero-title span {
            color: #a855f7;
            font-weight: 800;
            font-style: italic;
        }
        .feature-card {
            @apply bg-gray-900/70 border border-gray-800 rounded-xl p-6 hover:border-purple-500 transition;
        }
    </style>

    @yield('styles')
</head>
<body class="min-h-screen gradient-bg">
    <div class="container mx-auto px-4 py-6">
        <!-- Navbar -->
        <nav class="flex justify-between items-center mb-8">
    <div class="flex items-center space-x-2">
        <div class="w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
        </div>
        <span class="text-xl font-bold">MagangPro</span>
    </div>

    <div class="hidden md:flex space-x-6">
        @auth
            <a href="{{ route('student.absensi') }}" class="nav-link {{ request()->routeIs('student.absensi') ? 'active' : '' }}">Absensi</a>
            <a href="{{ route('student.riwayat') }}" class="nav-link {{ request()->routeIs('student.riwayat') ? 'active' : '' }}">Riwayat</a>
            <a href="{{ route('student.kegiatan') }}" class="nav-link {{ request()->routeIs('student.kegiatan') ? 'active' : '' }}">Kegiatan</a>
            <a href="{{ route('student.rekap-kegiatan') }}" class="nav-link {{ request()->routeIs('student.rekap-kegiatan') ? 'active' : '' }}">Rekap</a>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="nav-link">Logout</button>
            </form>
        @endauth
    </div>
</nav>

        <!-- Main Content -->
        <main class="py-6">
            @yield('content')
        </main>
    </div>

    @yield('scripts')
</body>
</html>
