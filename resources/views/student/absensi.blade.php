@extends('layouts.app')

@section('title', 'Absensi Mahasiswa')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-extrabold text-white">Absensi Manual</h1>
        <div class="text-sm text-gray-400">
            Selamat datang, <span class="text-white font-medium">{{ Auth::user()->name }}</span>!
        </div>
    </div>

    @if (session('success'))
        <div class="mb-8 bg-green-900/50 border border-green-500 text-green-300 p-4 rounded-lg">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-8 bg-red-900/50 border border-red-500 text-red-300 p-4 rounded-lg">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Absensi Masuk Manual -->
    <div class="card mb-8">
        <h2 class="text-xl font-semibold mb-4">Absensi Masuk Manual</h2>
        <form action="{{ route('student.absen.masuk') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-2">Tanggal Masuk</label>
                    <input type="date" name="date" value="{{ now()->format('Y-m-d') }}"
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500 text-white"
                           required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Jam Masuk</label>
                    <input type="time" name="check_in" value="08:00"
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500 text-white"
                           required>
                </div>
            </div>
            <div class="mt-6">
                <button type="submit" class="w-full py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg">
                    Simpan Absensi Masuk
                </button>
            </div>
        </form>
    </div>

    <!-- Form Absensi Pulang Manual -->
    <div class="card mb-8">
        <h2 class="text-xl font-semibold mb-4">Absensi Pulang Manual</h2>
        <form action="{{ route('student.absen.pulang') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-2">Tanggal Pulang</label>
                    <input type="date" name="date" value="{{ now()->format('Y-m-d') }}"
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500 text-white"
                           required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Jam Pulang</label>
                    <input type="time" name="check_out" value="17:00"
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500 text-white"
                           required>
                </div>
            </div>
            <div class="mt-6">
                <button type="submit" class="w-full py-3 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg">
                    Simpan Absensi Pulang
                </button>
            </div>
        </form>
    </div>

    <!-- Riwayat Absensi Terbaru -->
    <div class="card">
        <h2 class="text-xl font-semibold mb-4">Riwayat Absensi Terbaru</h2>
        @if($attendances->count() > 0)
            <div class="space-y-3">
                @foreach($attendances as $att)
                    <div class="p-4 bg-gray-800/50 rounded-lg border border-gray-700">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="text-sm font-medium text-white mb-2">
                                    {{ \Carbon\Carbon::parse($att->date)->format('l, d F Y') }}
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                                        <span class="text-xs text-gray-300">Masuk:</span>
                                        <span class="text-sm text-white ml-1">
                                            {{ $att->check_in ? $att->check_in->format('H:i') : 'Belum absen' }}
                                        </span>
                                    </div>
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-red-500 rounded-full mr-2"></div>
                                        <span class="text-xs text-gray-300">Pulang:</span>
                                        <span class="text-sm text-white ml-1">
                                            {{ $att->check_out ? $att->check_out->format('H:i') : 'Belum absen' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                @if($att->check_in && $att->check_out)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Lengkap
                                    </span>
                                @elseif($att->check_in)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        Masuk Saja
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        Belum Absen
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <div class="text-gray-400 mb-2">
                    <svg class="mx-auto h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <p class="text-gray-400">Belum ada riwayat absensi</p>
            </div>
        @endif
    </div>
</div>
@endsection
