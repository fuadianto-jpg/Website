# Panduan push dan hosting Website ICS

Gunakan panduan ini saat diminta “push ke GitHub dan hosting ICS”. Tujuannya:

- GitHub privat: https://github.com/fuadianto-jpg/Website-ICS, cabang `main`.
- Website: https://icsinergi.web.id/.
- cPanel Dewaweb: akun yang memuat domain `icsinergi.web.id`.
- Direktori aplikasi: `/home/saranaqt/icsinergi.web.id/release`; document root: `release/public`.

**Jangan gunakan repositori Website-SQT atau direktori `public_html` untuk ICS.** Jangan force push atau mengganti konfigurasi, `.env`, database, `storage`, atau `vendor` produksi tanpa alasan dan pemeriksaan khusus. File lokal `scratch`, arsip, kredensial, data pribadi, dan file sementara tidak boleh otomatis dimasukkan ke commit.

## Status dan commit

Jalankan dari folder proyek di Command Prompt atau PowerShell:

```bat
deploy-ics.cmd status
```

Tinjau `git status` dan `git diff`, termasuk file baru. Tambahkan **hanya** file yang memang bagian dari perubahan website dengan `git add <nama-file>`, lalu commit dengan pesan yang sesuai. Skrip tidak membuat commit atau menjalankan `git add` otomatis. Pastikan tidak ada rahasia atau data pribadi di file maupun riwayat yang akan dikirim. File yang masih untracked tidak ikut.

## Push GitHub

```bat
deploy-ics.cmd push
```

Skrip memeriksa URL `origin`, cabang `main`, perubahan tracked yang belum dikomit, dan mengambil keadaan terbaru dari GitHub. Jika `main` telah berubah di GitHub, gabungkan dan periksa konflik dahulu; jangan force push. Pastikan hasil push berhasil sebelum menyiapkan hosting.

## Siapkan paket hosting

Gunakan **commit yang benar-benar sudah terpasang di hosting** sebagai titik awal, bukan sekadar commit terakhir yang dibuat. Setelah pembaruan layout kontak tanggal 15 November 2026, commit acuannya adalah `4eb8cd3` (ubah acuan ini setelah deployment berikutnya berhasil). Jika tidak yakin, periksa catatan deployment atau keadaan server terlebih dahulu; jangan menebak.

```bat
deploy-ics.cmd package 4eb8cd3
```

Skrip memeriksa bahwa `HEAD` sama dengan `origin/main`, membangun aset dengan `npm run build`, lalu membuat ZIP dan daftar file di `scratch`. Paket berisi perubahan file aplikasi sejak commit acuan dan `public/build`; ZIP **tidak** memasang apa pun secara otomatis. Skrip berhenti untuk penghapusan file atau perubahan di luar direktori aplikasi yang memerlukan penanganan manual. Perubahan backend, dependensi, migrasi, cache, dan konfigurasi server tetap harus ditinjau dan diuji secara khusus. Jangan jalankan migrasi atau seeder tanpa memahami dampaknya.

## Pasang di hosting

1. Di cPanel, pastikan domain ICS dan document root di atas. Buka File Manager pada `icsinergi.web.id/release`.
2. Buat dan verifikasi cadangan file yang akan ditimpa, di luar `release/public`. Jika deployment menyentuh database atau data, siapkan cadangan dan rencana pemulihannya juga.
3. Tinjau daftar file paket. Unggah ZIP ke `release`, lalu ekstrak **ke `release`**, sehingga `resources/...` dan `public/...` masuk ke direktori yang sesuai. Ekstraksi dapat menimpa file yang ada. Jangan mengekstraknya ke `public_html` atau `release/public`.
4. Periksa hasil ekstraksi untuk error. Uji https://icsinergi.web.id/, halaman terkait perubahan, gambar, CSS/JS, dan interaksi penting. Untuk perubahan backend, jalankan pemeriksaan Laravel/server yang sesuai dan verifikasi cache. Jika terjadi masalah, pulihkan dari cadangan dan periksa log server.
5. Setelah berhasil, catat tanggal, commit penuh (`git rev-parse HEAD`), nama paket, nama cadangan, dan hasil pengujian. Perbarui commit acuan di panduan ini untuk deployment berikutnya. Jangan menganggap push GitHub otomatis memperbarui hosting.

## Kebutuhan

Windows dengan Git, Node.js/npm, PowerShell dan `tar.exe`. Akses GitHub harus dapat push ke Website-ICS; akses cPanel harus tersedia. Jika PHP tersedia, jalankan pemeriksaan Laravel yang relevan sebelum penerbitan. Skrip ini bukan pengganti pengujian aplikasi dan tidak menyimpan kata sandi.
