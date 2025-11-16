@extends('layouts.app')

@section('title', 'Selamat Datang di MagangPro')

@section('content')
<div class="relative overflow-hidden">
    <!-- Hero Section -->
    <div class="pt-16 pb-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="lg:grid lg:grid-cols-12 lg:gap-8">
                <!-- Left Side -->
                <div class="sm:text-center md:max-w-2xl md:mx-auto lg:col-span-6 lg:text-left">
                    <h1 class="hero-title">
                        The Abstraction <span>Layer</span><br>
                        <span>for</span> Intelligence
                    </h1>
                    <p class="mt-6 text-xl text-gray-300 max-w-3xl">
                        MagangPro adalah platform manajemen magang yang dirancang untuk mempermudah proses absensi, pelaporan kegiatan, dan monitoring progres mahasiswa secara real-time.
                    </p>
                    <div class="mt-10 sm:flex sm:justify-center lg:justify-start">
                        <div class="rounded-md shadow">
                            <a href="{{ route('login') }}" class="btn-primary">
                                Mulai Sekarang
                            </a>
                        </div>
                        <div class="mt-3 sm:mt-0 sm:ml-3">
                            <a href="#" class="btn-purple">
                                Pelajari Lebih Lanjut
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right Side -->
                <div class="mt-12 relative sm:max-w-lg sm:mx-auto lg:mt-0 lg:max-w-none lg:mx-0 lg:col-span-6 lg:flex lg:items-center">
                    <div class="relative mx-auto w-full rounded-lg shadow-lg lg:max-w-md">
                        <div class="relative block w-full bg-gray-800 rounded-lg overflow-hidden">
                            <img class="w-full h-64 object-cover" src="https://via.placeholder.com/800x450/1e0b36/ffffff?text=Dashboard+Preview" alt="Dashboard Preview">
                        </div>
                        <div class="absolute top-0 right-0 -mr-4 -mt-4 w-16 h-16 bg-purple-500 rounded-full opacity-70 animate-pulse"></div>
                        <div class="absolute bottom-0 left-0 -ml-4 -mb-4 w-12 h-12 bg-purple-600 rounded-full opacity-50"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="bg-gray-900/50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-extrabold text-white text-center mb-12">Fitur Unggulan</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="feature-card text-center p-6">
                    <div class="w-12 h-12 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Absensi Otomatis</h3>
                    <p class="text-gray-400">Catat masuk dan pulang dengan satu klik.</p>
                </div>
                <div class="feature-card text-center p-6">
                    <div class="w-12 h-12 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v6a2 2 0 002 2h2v4l6-6-6-6V7a2 2 0 002-2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Laporan Kegiatan</h3>
                    <p class="text-gray-400">Input harian aktivitas magang dengan detail.</p>
                </div>
                <div class="feature-card text-center p-6">
                    <div class="w-12 h-12 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Export PDF</h3>
                    <p class="text-gray-400">Cetak riwayat absensi & kegiatan dalam format PDF.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
