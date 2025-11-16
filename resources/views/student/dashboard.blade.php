@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-extrabold text-white">Dashboard Mahasiswa</h1>
        <div class="text-sm text-gray-400">
            Selamat datang, <span class="text-white font-medium">{{ Auth::user()->name }}</span>!
        </div>
    </div>

    <!-- Grid 2 Kolom: Absensi & Kegiatan -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <!-- Kolom 1: Absensi Hari Ini -->
        <div class="card">
            <h2 class="text-xl font-semibold mb-4">Absensi Hari Ini</h2>

            @php
                $today = now()->toDateString();
                $attendance = Auth::user()->attendances()
                    ->where('date', $today)
                    ->first();
            @endphp

            @if (!$attendance || !$attendance->check_in)
                <!-- Belum Absen Masuk -->
                <form action="{{ route('student.absen.masuk') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-3 px-4 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition">
                        Absen Masuk
                    </button>
                </form>
                <p class="mt-3 text-sm text-gray-400">Belum absen masuk hari ini.</p>
            @elseif ($attendance && $attendance->check_in && !$attendance->check_out)
                <!-- Sudah Absen Masuk, Tunggu Absen Pulang -->
                <form action="{{ route('student.absen.pulang') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-3 px-4 bg-yellow-600 hover:bg-yellow-700 text-white font-medium rounded-lg transition">
                        Absen Pulang
                    </button>
                </form>
                <p class="mt-3 text-sm text-gray-400">Anda sudah absen masuk pukul {{ $attendance->check_in->format('H:i') }}.</p>
            @else
                <!-- Sudah Absen Masuk & Pulang -->
                <div class="bg-gray-800/50 p-4 rounded-lg text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-green-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 6a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <p class="text-sm text-gray-300">Anda sudah menyelesaikan absensi hari ini.</p>
                </div>
            @endif
        </div>

        <!-- Kolom 2: Catat Kegiatan Harian -->
        <div class="card">
            <h2 class="text-xl font-semibold mb-4">Catat Kegiatan Harian</h2>
            <form action="{{ route('student.kegiatan.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Tanggal</label>
                    <input type="date" name="date" value="{{ now()->format('Y-m-d') }}"
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 text-white"
                           required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Deskripsi Kegiatan</label>
                    <textarea name="description" rows="4"
                              class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 text-white placeholder-gray-400"
                              placeholder="Contoh: Membuat API endpoint untuk absensi..." required></textarea>
                </div>
                <button type="submit" class="w-full py-3 px-4 bg-purple-600 hover:bg-purple-700 text-white font-medium rounded-lg transition">
                    Simpan Kegiatan
                </button>
            </form>
        </div>

    </div>

    <!-- Riwayat Terbaru -->
    <div class="mt-8 card">
        <h2 class="text-xl font-semibold mb-4">Riwayat Terbaru</h2>
        <div class="space-y-4">
            @if($attendances = Auth::user()->attendances()->latest()->take(3)->get())
                <h3 class="font-medium text-gray-300">Absensi</h3>
                <ul class="space-y-2">
                    @foreach($attendances as $att)
                        <li class="p-3 bg-gray-800/50 rounded-lg border border-gray-700">
                            <div class="flex justify-between">
                                <span>{{ $att->date }} - Masuk: {{ $att->check_in ? $att->check_in->format('H:i') : '-' }}</span>
                                <span>Pulang: {{ $att->check_out ? $att->check_out->format('H:i') : '-' }}</span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif

            @if($activities = Auth::user()->activities()->latest()->take(3)->get())
                <h3 class="font-medium text-gray-300 mt-4">Kegiatan</h3>
                <ul class="space-y-2">
                    @foreach($activities as $act)
                        <li class="p-3 bg-gray-800/50 rounded-lg border border-gray-700">
                            <div class="flex justify-between">
                                <span>{{ $act->date }}:</span>
                                <span class="flex-1 ml-2 truncate">{{ $act->description }}</span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
@endsection
