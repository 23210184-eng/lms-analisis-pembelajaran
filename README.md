# LMS Analisis dan Rekomendasi Pembelajaran Mahasiswa

Aplikasi Learning Management System (LMS) berbasis Laravel yang tidak hanya
menyajikan materi dan kuis, tetapi juga **menganalisis penguasaan kompetensi
mahasiswa** dan memberikan **rekomendasi materi pembelajaran** yang diprioritaskan.

## Fitur

### Mahasiswa
- Mendaftar (register) dan login.
- Melihat dan mengikuti mata kuliah (enrollment).
- Membaca materi yang dikelompokkan per kompetensi.
- Mengerjakan kuis pilihan ganda dengan penilaian otomatis.
- Melihat hasil kuis dan riwayat pengerjaan.
- **Analisis penguasaan kompetensi** per mata kuliah (Dikuasai / Perlu Latihan /
  Belum Dikuasai) beserta **rekomendasi materi** dan akses remedial.
- **Progress kompetensi** yang diurutkan dari yang paling lemah.
- Dashboard ringkas berisi statistik dan grafik (Chart.js).

### Dosen
- Mengelola mata kuliah, kompetensi, materi, kuis, soal, dan pilihan jawaban.
- Melihat rekap nilai mahasiswa.
- **Analisis kompetensi kelas** (kuat/lemah per kompetensi).
- Dashboard statistik dengan grafik rata-rata nilai per mata kuliah.

### Alur Pembelajaran
`Belajar → Quiz → Analisis → Rekomendasi → Remedial`

## Teknologi
- PHP 8.3+ & Laravel 13
- MySQL (default) / SQLite untuk testing
- Blade, Tailwind CSS, Alpine.js, Chart.js
- Vite
- Pest (pengujian)

## Instalasi

```bash
# 1. Dependensi PHP
composer install

# 2. Konfigurasi environment
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database pada `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_lms
DB_USERNAME=root
DB_PASSWORD=
```

```bash
# 3. Migrasi + data contoh (dosen, mahasiswa, mata kuliah, kuis, dll.)
php artisan migrate:fresh --seed

# 4. Dependensi & build frontend
npm install
npm run build

# 5. Jalankan
php artisan serve
```

Aplikasi berjalan di `http://127.0.0.1:8000`.

## Akun Demo

Semua akun memakai password: `password`.

| Peran     | Email          |
| --------- | -------------- |
| Dosen     | budi@lms.test  |
| Dosen     | siti@lms.test  |
| Mahasiswa | andi@lms.test  |
| Mahasiswa | bunga@lms.test |
| Mahasiswa | citra@lms.test |
| Mahasiswa | dimas@lms.test |
| Mahasiswa | eka@lms.test   |

## Konfigurasi Penguasaan

Ambang batas status penguasaan diatur di `config/lms.php` dan dapat dioverride
lewat `.env`:

```env
LMS_MASTERY_MASTERED=80
LMS_MASTERY_PRACTICE=60
```

- `>= mastered` → **Dikuasai**
- `>= practice` → **Perlu Latihan**
- `< practice` → **Belum Dikuasai**

## Peran & Keamanan
- Autentikasi Breeze dengan kolom `role` (`dosen` / `mahasiswa`).
- Middleware `role:` membatasi akses per peran.
- Middleware `course.owner` memastikan dosen hanya mengakses mata kuliah miliknya.
- Nested resource memakai *scoped binding* (anak harus milik parent).
- Mahasiswa hanya dapat mengerjakan kuis pada mata kuliah yang diikutinya.

## Pengujian

```bash
php artisan test
```

## Lisensi
MIT.
