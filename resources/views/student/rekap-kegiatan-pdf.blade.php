<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekap Kegiatan - {{ date('F Y', strtotime($year . '-' . $month . '-01')) }}</title>
    <style>
        @page {
            margin: 1in;
            size: A4;
        }
        body {
            font-family: 'Times New Roman', serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo-section {
            margin-bottom: 15px;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 5px;
        }
        .company-tagline {
            font-size: 14px;
            color: #666;
            font-style: italic;
        }
        .report-title {
            font-size: 18px;
            font-weight: bold;
            color: #1f2937;
            margin: 20px 0 10px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .report-subtitle {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 20px;
        }
        .info-section {
            display: table;
            width: 100%;
            margin-bottom: 30px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            overflow: hidden;
        }
        .info-row {
            display: table-row;
        }
        .info-cell {
            display: table-cell;
            padding: 12px 15px;
            border-bottom: 1px solid #e5e7eb;
        }
        .info-cell:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: bold;
            color: #374151;
            width: 120px;
        }
        .stats-section {
            display: table;
            width: 100%;
            margin-bottom: 30px;
            border-collapse: separate;
            border-spacing: 10px;
        }
        .stat-box {
            display: table-cell;
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            border: 2px solid #3b82f6;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            width: 33%;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .stat-number {
            font-size: 28px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 5px;
        }
        .stat-label {
            font-size: 11px;
            color: #3730a3;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 11px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        th {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            padding: 15px 10px;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 10px;
        }
        td {
            padding: 12px 10px;
            border-bottom: 1px solid #e5e7eb;
            background: white;
        }
        tr:nth-child(even) {
            background-color: #f9fafb;
        }
        tr:hover {
            background-color: #f3f4f6;
        }
        .status-complete {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            color: #166534;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: 1px solid #16a34a;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #e5e7eb;
            text-align: center;
            font-size: 10px;
            color: #6b7280;
        }
        .signature-section {
            margin-top: 60px;
            display: table;
            width: 100%;
        }
        .signature-box {
            display: table-cell;
            text-align: center;
            width: 50%;
            padding: 20px;
        }
        .signature-line {
            border-bottom: 1px solid #6b7280;
            width: 200px;
            margin: 40px auto 10px auto;
        }
        .signature-title {
            font-size: 11px;
            font-weight: 600;
            color: #374151;
        }
        .activity-description {
            max-width: 300px;
            word-wrap: break-word;
            line-height: 1.3;
        }
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="logo-section">
            <div class="company-name">MagangPro</div>
            <div class="company-tagline">Sistem Manajemen Magang Terintegrasi</div>
        </div>
        <div class="report-title">Laporan Rekap Kegiatan</div>
        <div class="report-subtitle">Periode {{ date('F Y', strtotime($year . '-' . $month . '-01')) }}</div>
    </div>

    <!-- Student Information -->
    <div class="info-section">
        <div class="info-row">
            <div class="info-cell">
                <span class="info-label">Nama Mahasiswa:</span>
                {{ Auth::user()->name }}
            </div>
            <div class="info-cell">
                <span class="info-label">Email:</span>
                {{ Auth::user()->email }}
            </div>
        </div>
        <div class="info-row">
            <div class="info-cell">
                <span class="info-label">NIM:</span>
                {{ Auth::user()->id }}
            </div>
            <div class="info-cell">
                <span class="info-label">Tanggal Cetak:</span>
                {{ now()->format('d F Y H:i') }}
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="stats-section">
        <div class="stat-box">
            <div class="stat-number">{{ $stats['total_activities'] }}</div>
            <div class="stat-label">Total Kegiatan</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">{{ $stats['this_month'] }}</div>
            <div class="stat-label">Bulan Ini</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">{{ $stats['avg_per_month'] }}</div>
            <div class="stat-label">Rata-rata/Bulan</div>
        </div>
    </div>

    <!-- Activities Table -->
    <table>
        <thead>
            <tr>
                <th style="width: 18%;">Tanggal</th>
                <th style="width: 18%;">Hari</th>
                <th style="width: 50%;">Deskripsi Kegiatan</th>
                <th style="width: 14%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($activities as $activity)
                <tr>
                    <td style="font-weight: 600;">{{ \Carbon\Carbon::parse($activity->date)->format('d/m/Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($activity->date)->format('l') }}</td>
                    <td class="activity-description">{{ $activity->description }}</td>
                    <td><span class="status-complete">Selesai</span></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Summary Section -->
    <div style="margin-top: 30px; background: #f8fafc; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0;">
        <h3 style="margin: 0 0 15px 0; color: #1e293b; font-size: 14px; font-weight: 600;">Ringkasan Kegiatan</h3>
        <div style="display: table; width: 100%;">
            <div style="display: table-cell; width: 50%; text-align: center;">
                <div style="font-size: 20px; font-weight: bold; color: #059669;">{{ $stats['total_activities'] }}</div>
                <div style="font-size: 10px; color: #64748b;">Total Kegiatan Keseluruhan</div>
            </div>
            <div style="display: table-cell; width: 50%; text-align: center;">
                <div style="font-size: 20px; font-weight: bold; color: #2563eb;">{{ $stats['completion_rate'] }}%</div>
                <div style="font-size: 10px; color: #64748b;">Tingkat Penyelesaian</div>
            </div>
        </div>
    </div>

    <!-- Signature Section -->
    <div class="signature-section">
        <div class="signature-box">
            <div class="signature-line"></div>
            <div class="signature-title">Mahasiswa</div>
        </div>
        <div class="signature-box">
            <div class="signature-line"></div>
            <div class="signature-title">Pembimbing/Mentor</div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p><strong>MagangPro</strong> - Sistem Manajemen Magang Terintegrasi</p>
        <p>Laporan ini dibuat secara otomatis oleh sistem pada {{ now()->format('d/m/Y H:i:s') }}</p>
        <p style="margin-top: 10px; font-style: italic;">Dokumen ini bersifat resmi dan dapat digunakan sebagai bukti kegiatan magang</p>
    </div>
</body>
</html>
