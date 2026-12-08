<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Course;
use Illuminate\Support\Facades\Auth;

trait OwnsCourses
{
    /** Pastikan mata kuliah diampu oleh dosen yang sedang login. */
    protected function authorizeCourse(Course|int $course): Course
    {
        $id = $course instanceof Course ? $course->id : $course;

        return Course::where('id', $id)
            ->where('lecturer_id', Auth::id())
            ->firstOr(fn () => abort(403, 'Mata kuliah ini bukan milik kamu.'));
    }

    /** Pesan validasi bahasa Indonesia untuk seluruh halaman Kelola Mata Kuliah. */
    protected function validationMessages(): array
    {
        return [
            'required' => 'Kolom :attribute wajib diisi.',
            'string' => 'Kolom :attribute harus berupa teks.',
            'integer' => 'Kolom :attribute harus berupa angka bulat.',
            'date' => 'Kolom :attribute harus berupa tanggal yang valid.',
            'in' => 'Pilihan :attribute tidak valid.',
            'exists' => ':attribute yang dipilih tidak valid.',
            'array' => 'Kolom :attribute harus berupa daftar.',
            'size' => 'Kolom :attribute harus berisi :size item.',
            'min' => 'Kolom :attribute minimal :min.',
            'max' => 'Kolom :attribute tidak boleh lebih dari :max.',
            'distinct' => 'Kolom :attribute berisi data ganda.',
            'user_ids.required' => 'Pilih minimal satu mahasiswa.',
            'user_ids.min' => 'Pilih minimal satu mahasiswa.',
            'user_ids.*.exists' => 'Mahasiswa yang dipilih tidak valid atau bukan mahasiswa.',
            'choices.required' => 'Isi keempat pilihan jawaban.',
            'choices.size' => 'Pilihan jawaban harus berisi tepat 4 item.',
            'choices.*.required' => 'Setiap pilihan jawaban wajib diisi.',
            'choices.*.max' => 'Setiap pilihan jawaban maksimal 255 karakter.',
            'correct.in' => 'Pilih salah satu kunci jawaban A, B, C, atau D.',
            'correct_id.in' => 'Pilih salah satu kunci jawaban yang tersedia.',
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'title' => 'judul',
            'order' => 'urutan',
            'type' => 'jenis materi',
            'content' => 'isi materi',
            'text' => 'pertanyaan',
            'choices' => 'pilihan jawaban',
            'choices.*' => 'pilihan jawaban',
            'correct' => 'kunci jawaban',
            'correct_id' => 'kunci jawaban',
            'topic_id' => 'topik',
            'due_date' => 'batas pengumpulan',
            'user_ids' => 'mahasiswa',
            'user_ids.*' => 'mahasiswa',
        ];
    }
}
