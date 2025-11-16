@extends('layouts.app')

@section('title', 'Catat Kegiatan Harian')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-extrabold text-white">Catat Kegiatan Harian</h1>
        <div class="text-sm text-gray-400">
            Selamat datang, <span class="text-white font-medium">{{ Auth::user()->name }}</span>!
        </div>
    </div>

    <div class="card">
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

    <!-- Riwayat Kegiatan -->
    <div class="mt-8 card">
        <h2 class="text-xl font-semibold mb-4">Riwayat Kegiatan Terbaru</h2>
        <ul class="space-y-2">
            @foreach(Auth::user()->activities()->latest()->take(5)->get() as $act)
                <li class="p-3 bg-gray-800/50 rounded-lg border border-gray-700">
                    <div class="flex justify-between">
                        <span>{{ $act->date }}:</span>
                        <span class="flex-1 ml-2 truncate">{{ $act->description }}</span>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</div>
@endsection
