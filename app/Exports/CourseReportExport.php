<?php

namespace App\Exports;

use App\Models\Course;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;

class CourseReportExport implements FromArray, ShouldAutoSize, WithTitle
{
    public function __construct(
        private Course $course,
        private array $summary,
        private array $topics,
        private Collection $students,
    ) {
    }

    public function array(): array
    {
        $rows = [
            ['LAPORAN HASIL PEMBELAJARAN'],
            ['Mata Kuliah', $this->course->name],
            ['Kode Mata Kuliah', $this->course->code],
            ['Dosen', $this->course->lecturer?->name ?? '-'],
            ['Tanggal Laporan', now()->translatedFormat('d-m-Y H:i')],
            [],
            ['RINGKASAN KELAS'],
            ['Jumlah Mahasiswa', $this->summary['student_count']],
            ['Mahasiswa Memiliki Nilai', $this->summary['scored_count']],
            ['Rata-rata Kelas', $this->summary['mean'] ?? '-'],
            ['Median', $this->summary['median'] ?? '-'],
            ['Simpangan Baku', $this->summary['std'] ?? '-'],
            ['Tingkat Kelulusan (%)', $this->summary['pass_rate'] ?? '-'],
            ['Nilai Minimal Lulus', $this->summary['pass_score']],
            [],
            ['STATUS MAHASISWA'],
            ['Aman', $this->summary['status_counts']['Aman']],
            ['Perlu Perhatian', $this->summary['status_counts']['Perlu Perhatian']],
            ['Berisiko', $this->summary['status_counts']['Berisiko']],
            ['Belum Ada Data', $this->summary['status_counts']['Belum Ada Data']],
            [],
            ['DAFTAR NILAI MAHASISWA'],
            ['No', 'Nama Mahasiswa', 'Email', 'Rata-rata Nilai', 'Progres Materi (%)', 'Status'],
        ];

        foreach ($this->students->values() as $index => $student) {
            $rows[] = [
                $index + 1,
                $student['name'],
                $student['email'],
                $student['average'] ?? '-',
                $student['progress'],
                $student['status'],
            ];
        }

        $rows[] = [];
        $rows[] = ['ANALISIS PENGUASAAN TOPIK'];
        $rows[] = [
            'Topik',
            'Rata-rata Nilai',
            'Sudah Mengerjakan',
            'Belum Mengerjakan',
            'Jumlah Lulus',
            'Tingkat Kelulusan (%)',
        ];

        foreach ($this->topics['topics'] as $topic) {
            $rows[] = [
                $topic['title'],
                $topic['average'] ?? '-',
                $topic['attempted'],
                $topic['not_attempted'],
                $topic['pass'],
                $topic['pass_rate'] ?? '-',
            ];
        }

        return $rows;
    }

    public function title(): string
    {
        return 'Laporan Kelas';
    }
}

