# Fresh Consultant — Custom WordPress Theme

Custom WordPress theme untuk *take-home test* **Fresh Consultant** menggunakan WordPress, Bootstrap 5, Bootstrap Icons, PHP, dan JavaScript.

## Cara Install & Menjalankan di Lokal (Laragon)
1. Pastikan **Laragon** (Apache, MySQL, PHP) sudah berjalan dan WordPress sudah terpasang di lokal (contoh: `http://fresh-consultant.test`).
2. Salin atau *clone* folder tema ini ke direktori tema WordPress:
   ```text
   C:\laragon\www\fresh-consultant\wp-content\themes\fresh-consultant

1. Buka WP Admin > Tampilan (Appearance) > Tema (Themes), lalu aktifkan tema Fresh Consultant.

2. Buka WP Admin > Pengaturan (Settings) > Permalink, pilih Nama tulisan (/%postname%/), lalu klik Simpan Perubahan agar rute /pelatihan/, /pendaftaran-pelatihan/, dan /kontak/ berjalan normal.

3. (Opsional) Tambahkan data program melalui menu Pelatihan di WP Admin untuk menggantikan data fallback bawaan.

Penjelasan Penggunaan AI

->Penyusunan draf awal struktur template WordPress (front-page.php, archive-pelatihan.php, single-pelatihan.php, page-daftarkan-pelatihan.php, page-kontak.php).

->Integrasi komponen Bootstrap 5 dan Bootstrap Icons serta penulisan logika JavaScript untuk validasi form dan perpindahan step pada form pendaftaran multi-step.

->Debugging error PHP/JS serta penyusunan aturan routing template_include di functions.php.

Bagian yang disesuaikan & dikerjakan sendiri:

->Penyesuaian struktur folder, penamaan file aset (assets/css/custom.css, assets/js/custom.js), serta pemindahan inline CSS/JS ke file aset terpusat.

->Penyesuaian desain tampilan agar sesuai dengan referensi desain, konfigurasi menu navigasi di header.php, serta pengujian langsung di lingkungan lokal Laragon.