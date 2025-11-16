<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller as BaseController;
use Barryvdh\DomPDF\Facade\Pdf;

class StudentController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (Auth::user()->role !== 'mahasiswa') {
                abort(403, 'Akses ditolak.');
            }
            return $next($request);
        });
    }

    // Dashboard - redirect ke absensi
    public function dashboard()
    {
        return redirect()->route('student.absensi');
    }

    // Halaman Absensi
    public function absensi()
    {
        $attendances = Auth::user()->attendances()->orderBy('date', 'desc')->take(5)->get();
        return view('student.absensi', compact('attendances'));
    }

    // Simpan Absensi Manual
    public function storeAbsensi(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'check_in' => 'required|date_format:H:i',
        ]);

        // Gabungkan date + time
        $checkInDateTime = \Carbon\Carbon::parse($request->date . ' ' . $request->check_in);

        Attendance::create([
            'user_id' => Auth::id(),
            'date' => $request->date,
            'check_in' => $checkInDateTime,
            'check_out' => null, // Tidak ada check_out
        ]);

        return back()->with('success', 'Absensi berhasil disimpan.');
    }

    // Absen Masuk Manual
    public function checkIn(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'check_in' => 'required|date_format:H:i',
        ]);

        // Gabungkan date + time
        $checkInDateTime = \Carbon\Carbon::parse($request->date . ' ' . $request->check_in);

        // Cek apakah sudah ada record untuk tanggal tersebut
        $attendance = Attendance::where('user_id', Auth::id())->where('date', $request->date)->first();

        if ($attendance && $attendance->check_in) {
            return back()->withErrors(['message' => 'Anda sudah absen masuk untuk tanggal ini.']);
        }

        if (!$attendance) {
            Attendance::create([
                'user_id' => Auth::id(),
                'date' => $request->date,
                'check_in' => $checkInDateTime,
            ]);
        } else {
            $attendance->update(['check_in' => $checkInDateTime]);
        }

        return back()->with('success', 'Absen masuk berhasil.');
    }

    // Absen Pulang Manual
    public function checkOut(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'check_out' => 'required|date_format:H:i',
        ]);

        // Gabungkan date + time
        $checkOutDateTime = \Carbon\Carbon::parse($request->date . ' ' . $request->check_out);

        // Cek apakah sudah absen masuk untuk tanggal tersebut
        $attendance = Attendance::where('user_id', Auth::id())->where('date', $request->date)->first();

        if (!$attendance || !$attendance->check_in) {
            return back()->withErrors(['message' => 'Anda belum absen masuk untuk tanggal ini.']);
        }

        if ($attendance->check_out) {
            return back()->withErrors(['message' => 'Anda sudah absen pulang untuk tanggal ini.']);
        }

        $attendance->update(['check_out' => $checkOutDateTime]);

        return back()->with('success', 'Absen pulang berhasil.');
    }

    // Halaman Riwayat Absensi Lengkap
    public function riwayat(Request $request)
    {
        $month = $request->get('month', date('m'));
        $year = $request->get('year', date('Y'));

        // Ambil data absensi untuk bulan dan tahun tertentu
        $attendances = Auth::user()->attendances()
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->orderBy('date', 'desc')
            ->paginate(31);

        // Hitung statistik
        $stats = $this->calculateAttendanceStats($year, $month);

        return view('student.riwayat', compact('attendances', 'stats'));
    }

    // Export Riwayat Absensi ke PDF
    public function exportRiwayatPDF(Request $request)
    {
        $month = $request->get('month', date('m'));
        $year = $request->get('year', date('Y'));

        // Ambil semua data absensi untuk bulan dan tahun tertentu (tanpa pagination)
        $attendances = Auth::user()->attendances()
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->orderBy('date', 'desc')
            ->get();

        // Hitung statistik
        $stats = $this->calculateAttendanceStats($year, $month);

        $pdf = Pdf::loadView('student.riwayat-pdf', compact('attendances', 'stats', 'month', 'year'));
        $filename = 'riwayat-absensi-' . $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '.pdf';

        return $pdf->download($filename);
    }

    // Helper method untuk menghitung statistik absensi
    private function calculateAttendanceStats($year, $month)
    {
        $user = Auth::user();

        $attendances = $user->attendances()
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->get();

        $totalDays = $attendances->count(); // Hanya hitung hari yang ada record
        $presentDays = 0;
        $partialDays = 0;
        $absentDays = 0; // Tidak ada absent karena hanya hitung yang ada record
        $totalHours = 0;
        $workedDays = 0;

        foreach ($attendances as $att) {
            if ($att->check_in && $att->check_out) {
                $presentDays++;
                $workedDays++;
                $hours = $att->check_in->diffInHours($att->check_out);
                $totalHours += $hours;
            } elseif ($att->check_in) {
                $partialDays++;
                $workedDays++;
            }
        }

        $avgDailyHours = $workedDays > 0 ? $totalHours / $workedDays : 0;
        $attendancePercentage = $totalDays > 0 ? round((($presentDays + $partialDays) / $totalDays) * 100, 1) : 0;

        return [
            'total_days' => $totalDays,
            'present_days' => $presentDays,
            'partial_days' => $partialDays,
            'absent_days' => $absentDays,
            'total_hours' => $totalHours,
            'avg_daily_hours' => $avgDailyHours,
            'attendance_percentage' => $attendancePercentage,
        ];
    }

    // Halaman Rekap Kegiatan Lengkap
    public function rekapKegiatan(Request $request)
    {
        $month = $request->get('month', date('m'));
        $year = $request->get('year', date('Y'));

        // Ambil data kegiatan untuk bulan dan tahun tertentu
        $activities = Auth::user()->activities()
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->orderBy('date', 'desc')
            ->paginate(31);

        // Hitung statistik
        $stats = $this->calculateActivityStats($year, $month);

        return view('student.rekap-kegiatan', compact('activities', 'stats'));
    }

    // Export Rekap Kegiatan ke PDF
    public function exportRekapKegiatanPDF(Request $request)
    {
        $month = $request->get('month', date('m'));
        $year = $request->get('year', date('Y'));

        // Ambil semua data kegiatan untuk bulan dan tahun tertentu (tanpa pagination)
        $activities = Auth::user()->activities()
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->orderBy('date', 'desc')
            ->get();

        // Hitung statistik
        $stats = $this->calculateActivityStats($year, $month);

        $pdf = Pdf::loadView('student.rekap-kegiatan-pdf', compact('activities', 'stats', 'month', 'year'));
        $filename = 'rekap-kegiatan-' . $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '.pdf';

        return $pdf->download($filename);
    }

    // Helper method untuk menghitung statistik kegiatan
    private function calculateActivityStats($year, $month)
    {
        $user = Auth::user();

        $activities = $user->activities()
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->get();

        $totalActivities = $user->activities()->count();
        $thisMonth = $activities->count();
        $avgPerMonth = $totalActivities > 0 ? round($totalActivities / 12, 1) : 0; // Asumsi 12 bulan
        $completionRate = 100; // Semua kegiatan dianggap selesai

        return [
            'total_activities' => $totalActivities,
            'this_month' => $thisMonth,
            'avg_per_month' => $avgPerMonth,
            'completion_rate' => $completionRate,
        ];
    }

    // Halaman Kegiatan
    public function kegiatan()
    {
        return view('student.kegiatan');
    }

    // Simpan Kegiatan
    public function storeActivity(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
            'date' => 'required|date',
        ]);

        Activity::create([
            'user_id' => Auth::id(),
            'description' => $request->description,
            'date' => $request->date,
        ]);

        return back()->with('success', 'Kegiatan berhasil disimpan.');
    }
}
