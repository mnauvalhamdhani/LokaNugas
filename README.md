# LokaNugas — Pelacak Vibe & Kebisingan Spot Nugas

Aplikasi web berbasis **Laravel** dan **MySQL** untuk melacak tingkat kebisingan (dB), kestabilan WiFi, ketersediaan colokan listrik, suhu AC, dan pola jam ramai tempat nugas (kafe, perpustakaan, coworking space, sudut kampus, hingga ruang terbuka).

## Fitur Utama

- **Ringkasan Kondisi Hari Ini (`/`)**: Menampilkan KPI agregat dari MySQL, grafik batang pola kebisingan per jam (`07:00–23:00`), peringkat spot paling kondusif berdasarkan *Skor Fokus*, dan *feed* laporan terbaru.
- **Direktori & Filter Multi-Kriteria (`/spots`)**: Kartu filter kategori dengan jumlah lokasi aktif, pencarian teks, filter area, batas kebisingan (`<= 50 dB` / `<= 62 dB`), ketersediaan colokan, kestabilan WiFi, serta filter jam operasional (buka sekarang / buka malam & 24 jam).
- **Detail Spot & Profil Jam Rawan Ramai (`/spots/{slug}`)**: Agregasi SQL per jam (`GROUP BY checkin_hour`) untuk melihat jam paling tenang vs jam paling ramai, distribusi vibe pengunjung, dan form check-in langsung.
- **Laporan Check-in Live (`/checkins`)**: Linimasa laporan pengunjung dengan filter tag vibe (*Deep Work*, *Skripsi / Laptop Santai*, *Meeting Online*, *Diskusi Kelompok*, *Ramai / Bising*) dan form check-in cepat.
- **Daftarkan Spot Baru (`/spots/create`)**: Tambah lokasi baru lengkap dengan opsi langsung menyertakan laporan check-in pertama.

## Struktur Database MySQL

- `spots`: Data utama lokasi dan metrik agregat terindeks (`avg_noise_db`, `avg_wifi_mbps`, `avg_wifi_stability`, `avg_crowd_level`, `focus_score`, `checkins_count`).
- `spot_checkins`: Riwayat laporan pengunjung dengan indeks komposit `(spot_id, checkin_hour)` dan `(spot_id, checked_in_at)`. Setiap laporan baru otomatis menghitung ulang skor agregat spot di dalam `DB::transaction()`.

## Cara Menjalankan di Root Proyek

1. Pastikan **MySQL** di Laragon aktif (`port 3306`) dan database `spot_nugas` sudah tersedia (sudah dikonfigurasi di `.env`).
2. Jalankan migrasi & seeder jika ingin reset ulang data contoh:
   ```bash
   php artisan migrate:fresh --seed
   ```
3. Jalankan server lokal Laravel langsung dari root folder:
   ```bash
   php artisan serve
   ```
4. Buka `http://127.0.0.1:8000` di browser.

## Menjalankan Pengujian

Pastikan database `spot_nugas_test` tersedia di MySQL, lalu jalankan:
```bash
php artisan test
```
