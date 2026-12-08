# LMS – Learning Management System

Aplikasi Learning Management System (LMS) berbasis web untuk mendukung proses pembelajaran mahasiswa, pemantauan hasil belajar, analisis penguasaan materi, dan rekomendasi pembelajaran.

## Teknologi

- Laravel 13
- PHP 8.5
- MySQL
- Blade
- Tailwind CSS
- JavaScript
- Vite

## Fitur Aplikasi

### 1. Mahasiswa
- Melihat mata kuliah dan materi pembelajaran.
- Mengikuti kuis dan melihat riwayat nilai.
- Melihat analisis hasil belajar dan penguasaan topik.
- Mendapatkan rekomendasi materi dan latihan soal.

### 2. Dosen
- Mengelola mata kuliah.
- Mengelola topik dan materi.
- Mengelola tugas dan soal kuis.
- Melihat data mahasiswa dan analisis pembelajaran kelas.
- Melihat laporan hasil belajar.

### 3. Administrator
- Mengelola pengguna.
- Mengelola mata kuliah.
- Mengatur ambang batas analisis pembelajaran dan rekomendasi.
- Melihat log aktivitas sistem.

## Alur Pembelajaran

Belajar → Kuis → Analisis → Identifikasi Kelemahan → Rekomendasi → Belajar Kembali → Kuis Remedial

## Akun Demo

Gunakan akun berikut untuk mencoba aplikasi:

| Role | Email | Password |
|---|---|---|
| Admin | admin@lms.local | Admin12345! |
| Dosen | dosen@test.com | Dosen12345! |
| Mahasiswa | andi@test.com | Mahasiswa12345! |

Catatan: Akun demo digunakan untuk keperluan pengujian dan demonstrasi aplikasi.

## Instalasi

1. Clone repository:

```bash
git clone https://github.com/23210184-eng/lms-analisis-pembelajaran.git
cd lms-analisis-pembelajaran
```

2. Install dependency:

```bash
composer install
npm install
```

3. Buat file konfigurasi:

```bash
cp .env.example .env
php artisan key:generate
```

4. Atur koneksi database MySQL pada file `.env`.

5. Jalankan migrasi dan seeder:

```bash
php artisan migrate --seed
```

6. Jalankan aplikasi:

```bash
npm run build
php artisan serve
```

Buka aplikasi melalui:

http://127.0.0.1:8000

## Repository

https://github.com/23210184-eng/lms-analisis-pembelajaran
