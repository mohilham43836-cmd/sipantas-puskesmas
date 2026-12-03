# SIPANTAS — Sistem Informasi Pelayanan dan Antrean Sehat

## 1. Nama dan Tujuan Aplikasi
SIPANTAS adalah aplikasi web layanan informasi dan manajemen antrean untuk mendukung pelayanan kesehatan di UPTD Puskesmas Sei Taiwan, mulai dari pengambilan nomor antrean hingga pemanggilan dan pencatatan riwayat antrean.

## 2. Masalah dan Pengguna Sasaran
* **Masalah:** Antrean layanan yang kurang terstruktur menyulitkan pemantauan status layanan dan pencatatan alur antrean secara tertib.
* **Pengguna Sasaran:** Warga/pasien, petugas pelayanan/loket/klaster, dan admin Puskesmas.

## 3. Fitur Utama
* Halaman informasi layanan dan klaster Puskesmas (`index.html`).
* Autentikasi pengguna (`login.html`, `register.html`, `api/login.php`) sesuai peran.
* Pengambilan dan pemantauan status nomor antrean (`antrean`).
* Pemanggilan, penyelesaian, dan pencatatan riwayat pelayanan (`riwayat_antrean`).
* Pengelolaan data klaster, layanan, petugas, tim klaster, warga, dan akun (`klaster`, `layanan`, `petugas`, `tim_klaster`, `warga`, `users`).

## 4. Arsitektur dan Stack
* **Frontend:** HTML5, CSS3, JavaScript.
* **Backend:** PHP dengan PDO.
* **Database:** MySQL / MariaDB (8 tabel: `antrean`, `klaster`, `layanan`, `petugas`, `riwayat_antrean`, `tim_klaster`, `users`, `warga`).
* **Lingkungan:** Laragon 5 (Apache, MySQL, PHP 8.4) untuk lokal; hosting web/MySQL untuk staging/production.

## 5. Persyaratan dan Instalasi (Laragon 5 + PHP 8.4)
1. Pasang dan jalankan **Laragon 5** dengan **PHP 8.4**, Apache, dan MySQL aktif.
2. Letakkan folder proyek di `C:\laragon\www\Proyek WEB` (atau folder proyek di `www`).
3. Buat database `sipantas` di MySQL/phpMyAdmin dan impor skema serta data awal ke 8 tabel.
4. Akses aplikasi melalui `http://localhost/Proyek%20WEB/index.html`.

### Langkah Fallback Demo Lokal (Laragon 5 + PHP 8.4)
Jika akses internet atau server hosting mengalami gangguan saat demonstrasi:
1. Pastikan Apache dan MySQL pada Laragon 5 berjalan dengan PHP 8.4 aktif.
2. Pastikan konfigurasi koneksi lokal (`localhost` / `127.0.0.1`, database `sipantas`, user `root`) digunakan pada lingkungan lokal.
3. Impor file SQL cadangan/data dummy yang aman jika perlu mengembalikan kondisi data awal.
4. Jalankan demonstrasi langsung dari `http://localhost/Proyek%20WEB/index.html`.

## 6. Konfigurasi Environment
* **Lokal (Laragon 5):** host `127.0.0.1` / `localhost`, database `sipantas`, user `root`, password kosong.
* **Staging / Production:** sesuaikan host, nama database, username, dan password database pada berkas konfigurasi PDO di server (jangan gunakan kredensial `root` di server hosting).

## 7. Skema Database / Migration
Sistem menggunakan 8 tabel utama:git add README.md
git commit -m "docs: update README.md with full project documentation"
git push origin main
* `users`: data akun login dan peran pengguna.
* `warga`: data profil warga/pasien.
* `petugas`: data petugas pelayanan.
* `klaster`: data klaster pelayanan Puskesmas.
* `layanan`: data jenis layanan per klaster.
* `tim_klaster`: pemetaan petugas/tim pada klaster.
* `antrean`: data antrean aktif dan status layanan.
* `riwayat_antrean`: arsip antrean yang telah selesai diproses.

## 8. Dokumentasi API
| Method | Endpoint | Tujuan | Auth/Role | Request | Response | Status Code |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `POST` | `/api/login.php` | Autentikasi pengguna | Publik | `username`, `password` | Status login & data user | `200`, `401` |
| `POST` | `/api/proses-antrean.php` | Simpan nomor antrean baru | Warga / User | Data layanan & antrean | Detail nomor antrean | `200`/`201`, `400` |

## 9. Akun Demo / Role
Gunakan akun uji non-produksi yang terdaftar pada tabel `users` sesuai peran (`admin`, `petugas`, `warga`) untuk keperluan pengujian dan demonstrasi.

## 10. Testing, Security, dan Deployment
* **URL Deployment:** `https://sipantas.free.nf` (Staging/Production) dan `http://localhost/Proyek%20WEB/index.html` (Lokal).
* **Ringkasan Testing & Security:** Pengujian fungsional dan regresi mencakup autentikasi, antrean, riwayat, dan koneksi PDO; *prepared statements* diterapkan untuk mencegah SQL injection dan kredensial dipisahkan antar-lingkungan.

### Security & Testing Evidence Before–After (Modul 13–14)
| Aspek | Before | After |
| :--- | :--- | :--- |
| **Koneksi Database (PDO)** | Error `[2002]` / `[1045]` akibat ketidaksesuaian host/kredensial antar-lingkungan | Koneksi PDO berjalan sesuai lingkungan aktif tanpa error host maupun autentikasi |
| **Aset Gambar (`index.html`)** | Gambar tampil rusak karena *path* atau penamaan/huruf belum selaras | Nama file di folder `gambar/` dan atribut `src` selaras sehingga gambar tampil |
| **Regresi & Validasi Alur** | Perlu verifikasi ulang setelah perbaikan konfigurasi dan aset | Alur beranda, login, pengambilan antrean, dan pencatatan data terverifikasi kembali |

### Screenshot Aplikasi
* `[Lampirkan screenshot halaman beranda SIPANTAS]`
* `[Lampirkan screenshot halaman login / dashboard / antrean]`

## 11. Kontributor
* **Moh Ilham** (NPM `2440304031`) — Teknik Komputer, Fakultas Teknik, Universitas Borneo Tarakan.

## 12. AI Usage Disclosure
Asisten AI digunakan untuk membantu menyusun struktur dokumentasi, pemetaan konsep, dan draf template; seluruh konfigurasi, pengujian, verifikasi hasil, dan penyesuaian akhir dilakukan dan divalidasi secara manual.

## 13. Lisensi dan Sumber Aset
* **Lisensi Proyek:** Proyek ini dirilis di bawah lisensi **MIT License** untuk keperluan akademik dan pengembangan sistem informasi layanan kesehatan. Kode sumber dapat dipelajari, dimodifikasi, dan dikembangkan kembali dengan tetap mencantumkan atribusi penulis asli (**Moh Ilham — NPM 2440304031**).
* **Aset Instansi (Logo & Foto Puskesmas):** Aset visual `gambar/logo-puskesmas.png` dan `gambar/Puskesmas.png` digunakan sebagai identitas dan ilustrasi objek studi kasus pada **UPTD Puskesmas Sei Taiwan** dalam rangka pengembangan akademik, bukan untuk distribusi komersial terpisah.
* **Pustaka & Perangkat Pendukung:** Menggunakan PHP, MySQL/MariaDB, HTML5, CSS3, JavaScript, serta pustaka pendukung yang tercantum pada `composer.json` sesuai lisensi masing-masing penyedia.

* MIT License

Copyright (c) 2026 Moh Ilham

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
