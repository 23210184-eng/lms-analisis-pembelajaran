<?php

namespace Database\Seeders;

use App\Models\Competency;
use App\Models\Course;
use Illuminate\Database\Seeder;

class CompetencySeeder extends Seeder
{
    /**
     * Seed competencies for each course.
     */
    public function run(): void
    {
        $competencies = [
            'PW101' => [
                ['name' => 'HTML & CSS', 'description' => 'Mampu menyusun struktur halaman dan tata letak menggunakan HTML dan CSS.'],
                ['name' => 'JavaScript Dasar', 'description' => 'Memahami sintaks, DOM manipulation, dan event handling pada JavaScript.'],
                ['name' => 'PHP & Laravel', 'description' => 'Mampu membangun aplikasi web menggunakan PHP dan framework Laravel.'],
            ],
            'BD201' => [
                ['name' => 'Perancangan ERD', 'description' => 'Mampu memodelkan kebutuhan data ke dalam Entity Relationship Diagram.'],
                ['name' => 'SQL Query', 'description' => 'Mampu menulis query SQL untuk pengambilan dan manipulasi data.'],
                ['name' => 'Normalisasi', 'description' => 'Memahami tahapan normalisasi hingga bentuk normal ketiga.'],
            ],
            'SD301' => [
                ['name' => 'Array & Linked List', 'description' => 'Memahami representasi dan operasi pada array serta linked list.'],
                ['name' => 'Stack & Queue', 'description' => 'Mampu mengimplementasikan struktur data stack dan queue.'],
                ['name' => 'Sorting & Searching', 'description' => 'Memahami algoritma pengurutan dan pencarian beserta kompleksitasnya.'],
            ],
            'JK401' => [
                ['name' => 'Model OSI', 'description' => 'Memahami tujuh lapisan model OSI beserta fungsinya.'],
                ['name' => 'Subnetting IP', 'description' => 'Mampu melakukan perhitungan subnetting pada pengalamatan IPv4.'],
                ['name' => 'Routing & Switching', 'description' => 'Memahami konsep routing dan switching pada jaringan.'],
            ],
        ];

        foreach ($competencies as $courseCode => $items) {
            $course = Course::where('code', $courseCode)->firstOrFail();

            foreach ($items as $item) {
                Competency::updateOrCreate(
                    [
                        'course_id' => $course->id,
                        'name' => $item['name'],
                    ],
                    [
                        'description' => $item['description'],
                    ]
                );
            }
        }
    }
}
