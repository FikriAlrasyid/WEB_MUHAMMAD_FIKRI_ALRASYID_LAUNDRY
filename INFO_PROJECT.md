# Informasi Teknis Project - Laundry Supremacy

Dokumen ini berisi rangkuman teknis lengkap mengenai spesifikasi project **Laundry Supremacy**, yang mencakup bahasa pemrograman yang digunakan, framework, paket (packages), versi, dependensi, arsitektur, hingga pustaka eksternal pihak ketiga yang digunakan.

---

## 1. Identitas Project
* **Nama Project**: Laundry Supremacy
* **Jenis Aplikasi**: Sistem Informasi Manajemen Laundry (Point of Sale & Operasional)
* **Lisensi**: MIT License
* **Repository/Folder**: `C:\laragon\www\LaundrySupremacy` (Laragon) & `d:\Backup\htdocs\LaundrySupremacy` (Workspace)

---

## 2. Bahasa Pemrograman & Markup
Aplikasi ini dibangun menggunakan kombinasi bahasa pemrograman berikut:
* **PHP**: Versi `^8.3` (Sisi Server / Back-End)
* **SQL**: MySQL / SQLite (Bahasa Query Database)
* **HTML5**: Struktur halaman web (di-render via Blade Engine)
* **CSS3**: Kustomisasi UI premium (Vanilla CSS dengan variabel `:root` CSS)
* **JavaScript (ES6+)**: Interaktivitas dinamis (AJAX, kalkulasi nota real-time, manipulasi DOM)

---

## 3. Framework Utama (Back-End)
* **Framework**: **Laravel** (Versi Framework: `^13.8`)
* **Arsitektur**: Pola **MVC** (Model-View-Controller)
* **Templating Engine**: **Blade** (Mesin template bawaan Laravel)
* **Database Wrapper**: **Eloquent ORM** (Object-Relational Mapping)

---

## 4. Paket Dependensi Back-End (Composer Packages)
Berikut adalah daftar package PHP yang dipasang melalui `composer.json`:

### A. Dependensi Utama (Production)
| Nama Package | Versi | Fungsi / Kegunaan |
| :--- | :---: | :--- |
| `php` | `^8.3` | Versi bahasa PHP minimum yang didukung |
| `laravel/framework` | `^13.8` | Core Framework Laravel |
| `barryvdh/laravel-dompdf` | `^3.1` | Package untuk men-generate struk nota & laporan keuangan bulanan ke dalam format PDF |
| `laravel/tinker` | `^3.0` | Shell interaktif untuk berinteraksi dengan database Laravel via CLI |

### B. Dependensi Pengembangan (Development / Dev)
| Nama Package | Versi | Fungsi / Kegunaan |
| :--- | :---: | :--- |
| `fakerphp/faker` | `^1.23` | Library untuk generate data dummy/mock (pelanggan, transaksi) saat seeding |
| `laravel/pail` | `^1.2.5` | Log viewer interaktif untuk mempermudah debugging error di terminal |
| `laravel/pao` | `^1.0.6` | Tool bantu untuk integrasi AI coding agent |
| `laravel/pint` | `^1.27` | Alat otomatis untuk menyamakan gaya penulisan kode PHP (Code Style Fixer) |
| `mockery/mockery` | `^1.6` | Framework simulasi pengujian objek (testing mock) |
| `nunomaduro/collision` | `^8.6` | Handler visual untuk menampilkan pesan error di terminal secara rapi |
| `phpunit/phpunit` | `^12.5` | Framework pengujian unit testing otomatis |

---

## 5. Dependensi Front-End & Build Tooling (NPM)
Daftar aset front-end dan build tool yang diatur melalui `package.json`:

| Nama Package | Versi | Fungsi / Kegunaan |
| :--- | :---: | :--- |
| `vite` | `^8.0.0` | Build tool generasi baru yang sangat cepat untuk memaketkan aset CSS & JS |
| `tailwindcss` | `^4.0.0` | Utility-first CSS framework versi terbaru (V4) |
| `@tailwindcss/vite` | `^4.0.0` | Plugin integrasi resmi Tailwind CSS V4 dengan Vite compiler |
| `laravel-vite-plugin` | `^3.1` | Plugin integrasi Vite dengan sistem routing dan aset Laravel |
| `concurrently` | `^9.0.1` | Menjalankan server `php artisan serve` & compile asset `npm run dev` secara bersamaan |

---

## 6. Integrasi Pihak Ketiga (External CDNs)
Pustaka eksternal berikut diimpor secara langsung via Content Delivery Network (CDN) di dalam file [app.blade.php](file:///d:/Backup/htdocs/LaundrySupremacy/resources/views/layouts/app.blade.php):

* **Bootstrap 5 (v5.3.3)**: Kerangka kerja CSS untuk desain layout grid, form, tabel, modal, dan tombol agar responsif.
* **FontAwesome 6 (v6.4.0)**: Pustaka ikon vektor untuk mempercantik UI sidebar, tombol aksi, dan status transaksi.
* **DataTables & Responsive Extension (v1.13.6)**: Pustaka tabel interaktif yang menyediakan fitur pencarian, filter, pagination, dan sorting data secara instan di sisi klien.
* **SweetAlert2 (v11)**: Pustaka popup dialog modern untuk menampilkan notifikasi konfirmasi hapus data, peringatan, atau pesan sukses.
* **jQuery (v3.x)**: Pustaka JavaScript untuk memudahkan manipulasi DOM dan binding event pada kalkulasi form transaksi.

---

## 7. Arsitektur Basis Data
Aplikasi mendukung dual database (dapat dikonfigurasi melalui file `.env`):
1. **MySQL / MariaDB**: Digunakan untuk lingkungan production atau server lokal Laragon/XAMPP.
2. **SQLite**: Konfigurasi alternatif portabel menggunakan satu file `database.sqlite` di folder `database/`.

### Daftar Tabel Utama di Database:
* `users`: Menyimpan kredensial user & role (`admin`, `operator`, `pimpinan`).
* `customers`: Menyimpan biodata pelanggan laundry.
* `services`: Menyimpan jenis layanan, harga tarif, dan estimasi durasi pengerjaan.
* `transactions`: Menyimpan kepala transaksi (Grand total, pajak, status progres, status bayar).
* `transaction_details`: Tabel detail barang/layanan per transaksi (*pivot table*).
* `payments`: Log riwayat pembayaran transaksi (DP, cicil, pelunasan).
* `laundry_timelines`: Histori perubahan status cucian untuk keperluan tracking/lacak progres.
* `expenses` & `expense_categories`: Sistem pembukuan pengeluaran outlet.
* `settings`: Pengaturan konfigurasi dinamis (persentase pajak, mode pajak aktif/tidak).
* `activity_logs`: Log audit internal mencatat aktivitas login/logout user.

---

## 8. Perintah-Perintah Penting (Command Cheat Sheet)

Untuk melakukan inisialisasi awal atau migrasi data selama pengujian:

* **Setup Project Pertama Kali**:
  ```bash
  composer install
  npm install
  npm run build
  php artisan key:generate
  ```
* **Migrasi Database Fresh + Seed Data Awal**:
  ```bash
  php artisan migrate:fresh --seed
  ```
* **Menjalankan Server Lokal**:
  ```bash
  php artisan serve
  ```
* **Membersihkan Cache Konfigurasi & View**:
  ```bash
  php artisan config:clear
  php artisan cache:clear
  php artisan view:clear
  ```
