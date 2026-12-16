# Persiapan hosting SQT

Dokumen ini adalah daftar pemeriksaan untuk pemasangan Laravel di hosting. Jangan menyalin kata sandi, kunci aplikasi, database peserta, atau dokumen pribadi ke repositori Git.

## Sebelum penerbitan

- Simpan kode di repositori privat setelah meninjau seluruh file yang akan dikirim. Repositori GitHub lama bersifat publik.
- Pastikan hosting mendukung PHP 8.3 atau lebih baru beserta ekstensi Laravel 13, Composer 2, akses SSH, dan database yang sesuai.
- Tentukan domain pengujian dan lokasi project di cPanel. Hanya isi direktori `public` yang boleh dilayani sebagai situs; file konfigurasi dan folder penyimpanan privat harus berada di luar direktori publik.
- Siapkan konfigurasi server tersendiri: `APP_ENV=production`, `APP_DEBUG=false`, `LOCAL_DASHBOARD_ACCESS=false`, HTTPS, URL domain, database, serta kunci aplikasi baru. Jangan salin `.env` lokal ke Git.
- Jalankan migrasi database tanpa menghapus database yang telah ada. Jangan jalankan `DatabaseSeeder`: seeder tersebut berisi akun dan data contoh.
- Buat akun administrator dengan kredensial unik melalui prosedur aman; jangan gunakan akun atau password contoh.
- Alur pendaftaran lama masih menyimpan sebagian dokumen pada disk publik. Pindahkan dan lindungi dokumen lama serta perbaiki alurnya sebelum menerima data peserta di situs publik.
- Pastikan fitur dashboard yang menerima unggahan hanya dapat diakses oleh admin yang berwenang.
- Bangun aset website dan pastikan CSS, JavaScript, gambar, dan file katalog dapat dibuka. Folder `public/build` tidak masuk Git sehingga perlu dibangun atau disiapkan saat deployment.
- Jika data lokal akan dipakai, pindahkan database dan file yang diperlukan secara terpisah setelah persetujuan; periksa data pribadi dan kecocokan konfigurasinya. Jangan menyalin data ke repositori.
- Uji halaman, login, registrasi, dashboard, unggahan privat, email, dan backup database beserta file sebelum perubahan domain utama.
- Pertahankan konfigurasi email dan DNS domain yang telah aktif sampai rencana migrasi diverifikasi.
