
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan {{ $course->name }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #222; font-size: 12px; margin: 30px; }
        h1 { font-size: 21px; margin-bottom: 5px; }
        h2 { font-size: 15px; margin-top: 25px; }
        p { margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 7px; text-align: left; }
        th { background: #f1f5f9; }
        .summary { display: flex; gap: 25px; margin: 20px 0; }
        .summary div { border: 1px solid #ddd; padding: 10px; flex: 1; }
        .muted { color: #666; }
        .print-button { margin-bottom: 20px; padding: 9px 15px; cursor: pointer; }
        @media print {
            body { margin: 12mm; }
            .print-button { display: none; }
            tr { page-break-inside: avoid; }
        }
    </style>
</head>
<body>
    <button class="print-button" onclick="window.print()">Cetak / Simpan PDF</button>

    <h1>Laporan Hasil Pembelajaran</h1>
    <p><strong>{{ $course->name }}</strong> ({{ $course->code }})</p>
    <p class="muted">Dosen: {{ $course->lecturer?->name ?? '-' }}</p>
    <p class="muted">Tanggal: {{ now()->translatedFormat('d-m-Y H:i') }}</p>

    <h2>Ringkasan Kelas</h2>
    <table>
        <tbody>
            <tr><th>Jumlah Mahasiswa</th><td>{{ $summary['student_count'] }}</td></tr>
            <tr><th>Mahasiswa Memiliki Nilai</th><td>{{ $summary['scored_count'] }}</td></tr>
            <tr><th>Rata-rata Kelas</th><td>@score($summary['mean'] ?? null)</td></tr>
            <tr><th>Median</th><td>@score($summary['median'] ?? null)</td></tr>
            <tr><th>Tingkat Kelulusan</th><td>{{ $summary['pass_rate'] !== null ? $summary['pass_rate'] . '%' : '-' }}</td></tr>
            <tr><th>Nilai Minimal Lulus</th><td>{{ $summary['pass_score'] }}</td></tr>
        </tbody>
    </table>

    <h2>Status Mahasiswa</h2>
    <table>
        <thead><tr><th>Status</th><th>Jumlah</th></tr></thead>
        <tbody>
            @foreach ($summary['status_counts'] as $status => $count)
                <tr><td>{{ $status }}</td><td>{{ $count }}</td></tr>
            @endforeach
        </tbody>
    </table>

    <h2>Daftar Nilai Mahasiswa</h2>
    <table>
        <thead>
            <tr>
                <th>No</th><th>Nama</th><th>Email</th>
                <th>Rata-rata</th><th>Progres</th><th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $student)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $student['name'] }}</td>
                    <td>{{ $student['email'] }}</td>
                    <td>@score($student['average'] ?? null)</td>
                    <td>{{ $student['progress'] }}%</td>
                    <td>{{ $student['status'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Analisis Penguasaan Topik</h2>
    <table>
        <thead>
            <tr>
                <th>Topik</th><th>Rata-rata</th><th>Mengerjakan</th>
                <th>Belum Mengerjakan</th><th>Lulus</th><th>Kelulusan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($topics['topics'] as $topic)
                <tr>
                    <td>{{ $topic['title'] }}</td>
                    <td>@score($topic['average'] ?? null)</td>
                    <td>{{ $topic['attempted'] }}</td>
                    <td>{{ $topic['not_attempted'] }}</td>
                    <td>{{ $topic['pass'] }}</td>
                    <td>{{ $topic['pass_rate'] !== null ? $topic['pass_rate'] . '%' : '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="muted" style="margin-top: 25px;">
        Laporan ini menggunakan data yang tersedia pada saat laporan dibuat.
        Rata-rata nilai mahasiswa dihitung dari seluruh percobaan kuis; rata-rata kelas dihitung dari rata-rata tiap mahasiswa.
    </p>
</body>
</html>

