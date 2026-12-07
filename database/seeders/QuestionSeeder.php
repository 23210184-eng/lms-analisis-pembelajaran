<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\Topic;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $bank = [
            'HTML & CSS' => [
                ['Tag HTML yang digunakan untuk membuat tautan (hyperlink) adalah...', ['<a>', '<link>', '<href>', '<url>'], 0],
                ['Properti CSS untuk mengubah warna teks adalah...', ['font-color', 'color', 'text-color', 'foreground'], 1],
                ['Tag HTML untuk judul dengan tingkat paling besar adalah...', ['<head>', '<title>', '<h1>', '<heading>'], 2],
            ],
            'PHP Dasar' => [
                ['Variabel di PHP diawali dengan simbol...', ['@', '#', '&', '$'], 3],
                ['Perintah PHP untuk menampilkan teks ke halaman adalah...', ['echo', 'console.log', 'write', 'print_screen'], 0],
                ['Operator untuk menggabungkan dua string di PHP adalah...', ['+', '.', '&', ','], 1],
            ],
            'Laravel Dasar' => [
                ['Perintah Artisan untuk membuat controller baru adalah...', ['php artisan new:controller', 'php artisan create:controller', 'php artisan make:controller', 'php artisan add:controller'], 2],
                ['File tempat route halaman web didefinisikan di Laravel adalah...', ['routes/web.php', 'app/routes.php', 'config/routes.php', 'public/web.php'], 0],
                ['Template engine bawaan Laravel bernama...', ['Twig', 'Smarty', 'Blade', 'Mustache'], 2],
            ],
            'Database MySQL' => [
                ['Perintah SQL untuk mengambil data dari tabel adalah...', ['GET', 'FETCH', 'TAKE', 'SELECT'], 3],
                ['Kolom yang mengidentifikasi setiap baris secara unik disebut...', ['Primary Key', 'Foreign Key', 'Trigger', 'View'], 0],
                ['Klausa SQL untuk memfilter baris berdasarkan kondisi adalah...', ['ORDER BY', 'WHERE', 'GROUP BY', 'JOIN'], 1],
            ],
        ];

        foreach ($bank as $topicTitle => $items) {
            $topics = Topic::where('title', $topicTitle)->get();

            foreach ($topics as $topic) {
                foreach ($items as [$text, $options, $correctIndex]) {
                    $question = Question::updateOrCreate(
                        [
                            'topic_id' => $topic->id,
                            'text' => $text,
                        ],
                        []
                    );

                    foreach ($options as $i => $option) {
                        $question->choices()->updateOrCreate(
                            [
                                'text' => $option,
                            ],
                            [
                                'is_correct' => $i === $correctIndex,
                            ]
                        );
                    }
                }
            }
        }
    }
}
