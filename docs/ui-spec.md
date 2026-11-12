# Spesifikasi UI LMS
## Token
- Font: Plus Jakarta Sans 400-800, fallback system-ui.
- Warna: latar #F4F6F5; permukaan #FFFFFF; border #DDE5E1; teks #14231F; teks sekunder #52625C; aksen #0F6B5E (hover #0B5A4F); aksen lembut #DDF1EC dengan teks #0B5D51; waspada lembut #FFE3B0 dengan teks #6B3A00; bahaya lembut #FFD9D2 dengan teks #7A1F10; bar peringatan #B45309; netral lembut #E8EFEC; panel saran latar #FFF8EA border #F0C98A.
- Ukuran: h1 26px/800; h2 18px/800; isi 14-15px; label 13px; angka statistik 30px/800. Radius: kartu 16px, kontrol 10px, chip 999px. Padding kartu 22px. Jarak antar kartu 16px, antar bagian 20px.
## Layout
- Dosen dan mahasiswa: sidebar kiri 232px putih, menu aktif latar #DDF1EC teks #0B5D51, badge peran dan nama di bawah. Di HP sidebar bisa dibuka-tutup.
- Mengerjakan kuis: layout fokus tanpa sidebar.
- Konten: grid repeat(auto-fit, minmax(340px,1fr)); kartu statistik minmax(200px,1fr). Tabel selalu di dalam overflow-x-auto. Uji di lebar 375px.
## Status
- Penguasaan (ambang dari config/lms.php): 80 ke atas = Dikuasai (hijau), 60-79 = Perlu Latihan (kuning), di bawah 60 = Belum Dikuasai (merah). Selalu teks + warna. Tidak ada data = "Belum ada data" (netral), jangan tampilkan 0%. Skor null = "Belum dinilai".
## Data
- Tampilkan hanya data dari controller. Tidak ada backend untuk: kehadiran, NIM, jam belajar, Tugas & Jadwal, batal daftar, catatan dosen, kirim pesan, jadwal konsultasi, timer kuis. Jangan dibuat, jangan dinonaktifkan; hilangkan dari tampilan.
## Bahasa
- Semua teks Bahasa Indonesia. Dosen disapa "Anda", mahasiswa "kamu". Pesan error jelas dan menyebut langkah perbaikan.
## Aksesibilitas
- Tombol dan link tinggi minimal 44px. Setiap input punya label. Status tidak hanya warna. Kontras teks minimal 4.5:1. Navigasi keyboard lengkap. Aksi berbahaya (hapus) memakai dialog konfirmasi.
## Grafik
- Chart.js lewat resources/js/charts.js (canvas[data-chart]). Selalu ada angka atau teks pendamping. Warna mengikuti token.
## Pola halaman
- Header: judul + subjudul di kiri, aksi atau pemilih di kanan. Lalu kartu ringkasan, lalu isi, lalu panel saran. Empty state memakai x-empty-state dengan ajakan langkah berikutnya.
