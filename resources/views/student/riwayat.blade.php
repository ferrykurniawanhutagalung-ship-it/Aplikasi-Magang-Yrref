@extends('layouts.app')

@section('title', 'Riwayat Absensi')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-extrabold text-white">Riwayat Absensi Lengkap</h1>
        <div class="text-sm text-gray-400">
            Selamat datang, <span class="text-white font-medium">{{ Auth::user()->name }}</span>!
        </div>
    </div>

    <!-- Filter Bulan & Tahun -->
    <div class="card mb-8">
        <h2 class="text-xl font-semibold mb-4">Filter Riwayat</h2>
        <form method="GET" action="{{ route('student.riwayat') }}" class="flex flex-wrap gap-4">
            <div>
                <label class="block text-sm font-medium mb-2">Bulan</label>
                <select name="month" class="bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500 text-white">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                            {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                        </option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">Tahun</label>
                <select name="year" class="bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500 text-white">
                    @for($y = date('Y') - 2; $y <= date('Y'); $y++)
                        <option value="{{ $y }}" {{ request('year', date('Y')) == $y ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-medium py-2 px-6 rounded-lg">
                    Filter
                </button>
                <a href="{{ route('student.riwayat.pdf', request()->query()) }}" class="bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-6 rounded-lg inline-flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Export PDF
                </a>
            </div>
        </form>
    </div>

    <!-- Statistik Absensi -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="card text-center">
            <div class="text-2xl font-bold text-blue-400">{{ $stats['total_days'] }}</div>
            <div class="text-sm text-gray-400">Total Hari</div>
        </div>
        <div class="card text-center">
            <div class="text-2xl font-bold text-green-400">{{ $stats['present_days'] }}</div>
            <div class="text-sm text-gray-400">Hadir Lengkap</div>
        </div>
        <div class="card text-center">
            <div class="text-2xl font-bold text-yellow-400">{{ $stats['partial_days'] }}</div>
            <div class="text-sm text-gray-400">Hadir Sebagian</div>
        </div>
    </div>

    <!-- Tabel Riwayat Absensi -->
    <div class="card">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold">Detail Riwayat Absensi</h2>
            <div class="text-sm text-gray-400">
                Periode: {{ date('F Y', strtotime(request('year', date('Y')) . '-' . request('month', date('m')) . '-01')) }}
            </div>
        </div>

        @if($attendances->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-left border-b border-gray-700">
                        <tr>
                            <th class="pb-3 text-gray-300">Tanggal</th>
                            <th class="pb-3 text-gray-300">Hari</th>
                            <th class="pb-3 text-gray-300">Jam Masuk</th>
                            <th class="pb-3 text-gray-300">Jam Pulang</th>
                            <th class="pb-3 text-gray-300">Durasi Kerja</th>
                            <th class="pb-3 text-gray-300">Status</th>
                            <th class="pb-3 text-gray-300">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        @foreach($attendances as $att)
                            <tr class="hover:bg-gray-800/30">
                                <td class="py-4 text-white font-medium">
                                    {{ \Carbon\Carbon::parse($att->date)->format('d/m/Y') }}
                                </td>
                                <td class="py-4 text-gray-300">
                                    {{ \Carbon\Carbon::parse($att->date)->format('l') }}
                                </td>
                                <td class="py-4 text-green-400">
                                    {{ $att->check_in ? $att->check_in->format('H:i') : '-' }}
                                </td>
                                <td class="py-4 text-red-400">
                                    {{ $att->check_out ? $att->check_out->format('H:i') : '-' }}
                                </td>
                                <td class="py-4 text-blue-400">
                                    @if($att->check_in && $att->check_out)
                                        {{ $att->check_in->diff($att->check_out)->format('%H:%I') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="py-4">
                                    @if($att->check_in && $att->check_out)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Lengkap
                                        </span>
                                    @elseif($att->check_in)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            Masuk Saja
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            Tidak Hadir
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 text-gray-400">
                                    @if(!$att->check_in && !$att->check_out)
                                        Tidak ada catatan kehadiran
                                    @elseif(!$att->check_out)
                                        Belum melakukan absen pulang
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $attendances->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <div class="text-gray-400 mb-4">
                    <svg class="mx-auto h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <p class="text-gray-400 text-lg">Belum ada data absensi untuk periode ini</p>
                <p class="text-gray-500 mt-2">Silakan pilih bulan dan tahun lain atau lakukan absensi terlebih dahulu.</p>
            </div>
        @endif
    </div>

    <!-- Ringkasan Bulanan -->
    <div class="card mt-8">
        <h2 class="text-xl font-semibold mb-4">Ringkasan Bulanan</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="text-3xl font-bold text-green-400 mb-2">{{ number_format($stats['total_hours'], 1) }}</div>
                <div class="text-sm text-gray-400">Total Jam Kerja</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-blue-400 mb-2">{{ number_format($stats['avg_daily_hours'], 1) }}</div>
                <div class="text-sm text-gray-400">Rata-rata Jam/Hari</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-purple-400 mb-2">{{ $stats['attendance_percentage'] }}%</div>
                <div class="text-sm text-gray-400">Persentase Kehadiran</div>
            </div>
        </div>
    </div>
</div>
@endsection
