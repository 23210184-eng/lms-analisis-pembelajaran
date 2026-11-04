<?php

namespace Database\Seeders;

use App\Models\Competency;
use App\Models\Material;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    /**
     * Seed learning materials linked to each competency.
     */
    public function run(): void
    {
        $materials = [
            'HTML & CSS' => [
                ['title' => 'Pengenalan Struktur HTML', 'description' => 'Dasar tag, elemen, dan atribut pada HTML.', 'content' => 'HTML (HyperText Markup Language) digunakan untuk menyusun struktur halaman web...'],
                ['title' => 'Tata Letak dengan CSS Flexbox', 'description' => 'Mengatur layout responsif menggunakan flexbox.', 'content' => 'Flexbox memudahkan pengaturan tata letak satu dimensi...'],
            ],
            'JavaScript Dasar' => [
                ['title' => 'Variabel, Tipe Data, dan Operator', 'description' => 'Dasar sintaks JavaScript.', 'content' => 'JavaScript mengenal var, let, dan const untuk mendeklarasikan variabel...'],
                ['title' => 'Manipulasi DOM', 'description' => 'Mengubah elemen halaman melalui JavaScript.', 'content' => 'document.getElementById() dan querySelector() digunakan untuk memilih elemen...'],
            ],
            'PHP & Laravel' => [
                ['title' => 'Dasar PHP dan Routing Laravel', 'description' => 'Menghubungkan route dengan controller.', 'content' => 'Laravel menyediakan file routes/web.php untuk mendefinisikan route...'],
                ['title' => 'Eloquent ORM', 'description' => 'Berinteraksi dengan basis data lewat model.', 'content' => 'Eloquent memetakan setiap tabel ke sebuah model...'],
            ],
            'Perancangan ERD' => [
                ['title' => 'Entitas, Atribut, dan Relasi', 'description' => 'Menyusun ERD dari kebutuhan sistem.', 'content' => 'Entitas direpresentasikan sebagai persegi panjang...'],
            ],
            'SQL Query' => [
                ['title' => 'SELECT, WHERE, dan JOIN', 'description' => 'Query pengambilan data.', 'content' => 'SELECT digunakan untuk mengambil kolom dari tabel...'],
                ['title' => 'Agregasi dan GROUP BY', 'description' => 'Meringkas data menggunakan agregasi.', 'content' => 'COUNT, SUM, AVG, MIN, dan MAX digunakan untuk agregasi...'],
            ],
            'Normalisasi' => [
                ['title' => 'Ketergantungan Fungsional dan 1NF-3NF', 'description' => 'Tahapan normalisasi basis data.', 'content' => 'Normalisasi bertujuan mengurangi redundansi data...'],
            ],
            'Array & Linked List' => [
                ['title' => 'Operasi pada Array', 'description' => 'Penelusuran dan pencarian elemen array.', 'content' => 'Array menyimpan elemen pada alamat memori berurutan...'],
                ['title' => 'Singly Linked List', 'description' => 'Struktur node dan pointer.', 'content' => 'Setiap node menyimpan data dan pointer ke node berikutnya...'],
            ],
            'Stack & Queue' => [
                ['title' => 'Konsep LIFO dan FIFO', 'description' => 'Perbedaan stack dan queue.', 'content' => 'Stack menerapkan LIFO sedangkan queue menerapkan FIFO...'],
            ],
            'Sorting & Searching' => [
                ['title' => 'Bubble Sort dan Selection Sort', 'description' => 'Algoritma pengurutan dasar.', 'content' => 'Bubble sort membandingkan pasangan elemen bersebelahan...'],
                ['title' => 'Binary Search', 'description' => 'Pencarian pada data terurut.', 'content' => 'Binary search membagi ruang pencarian menjadi dua setiap langkah...'],
            ],
            'Model OSI' => [
                ['title' => 'Tujuh Lapisan OSI', 'description' => 'Fungsi tiap lapisan model OSI.', 'content' => 'Model OSI terdiri dari physical, data link, network, transport, session, presentation, dan application...'],
            ],
            'Subnetting IP' => [
                ['title' => 'Subnet Mask dan CIDR', 'description' => 'Perhitungan subnetting IPv4.', 'content' => 'CIDR notation seperti /24 menentukan jumlah host pada sebuah subnet...'],
            ],
            'Routing & Switching' => [
                ['title' => 'Static dan Dynamic Routing', 'description' => 'Konfigurasi dasar routing.', 'content' => 'Routing menentukan jalur paket menuju jaringan tujuan...'],
            ],
        ];

        foreach ($materials as $competencyName => $items) {
            $competency = Competency::where('name', $competencyName)->first();

            if (! $competency) {
                continue;
            }

            foreach ($items as $item) {
                Material::updateOrCreate(
                    [
                        'competency_id' => $competency->id,
                        'title' => $item['title'],
                    ],
                    [
                        'course_id' => $competency->course_id,
                        'description' => $item['description'],
                        'content' => $item['content'],
                    ]
                );
            }
        }
    }
}
