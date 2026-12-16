# pbo-laravel-19-rumahsakit
Tugas Besar PBO x Laravel (Kelas PBO - A) — Sistem Informasi Rumah Sakit (RS Sehat Sentosa) dengan penerapan 14 konsep PBO.




# 🏥 Sistem Informasi Rumah Sakit (RS Sehat Sentosa)

Aplikasi web **Sistem Informasi Rumah Sakit (RS Sehat Sentosa)** dibangun menggunakan Laravel sebagai proyek tugas besar mata kuliah **Pemrograman Berorientasi Objek (PBO)** pada kelas **PBO - A**, dengan penerapan 14 konsep PBO secara terstruktur.

## 📌 Deskripsi Aplikasi

Aplikasi **RS Sehat Sentosa** dirancang untuk mendukung operasional pelayanan rawat jalan dan administrasi rumah sakit, mulai dari pengelolaan data master pasien, dokter, dan poliklinik, pendaftaran serta pemantauan antrean kunjungan, pencetakan tiket dan kuitansi, hingga rekapitulasi laporan kunjungan dan keuangan.

Sistem ini disusun dengan memisahkan logika domain dan layanan dari controller melalui penerapan 14 konsep PBO serta dilengkapi pengujian otomatis menggunakan PHPUnit.

## 🎓 Identitas Mahasiswa

* **Nama:** Wiwik Midianingsih
* **NIM:** 2025606601021
* **Kelas:** PBO - A
* **Repositori GitHub:** https://github.com/wiwikmidianingsih-debug/pbo-laravel-19-rumahsakit

## ✨ Fitur Utama

1. **🔐 Autentikasi & Portal Peran**
   * Login pengguna ke portal pasien maupun sistem pengelola rumah sakit.
   * Pendaftaran akun mandiri pasien baru (NIK, nama lengkap, jenis kelamin, tanggal lahir, no. HP/WhatsApp, alamat, email, dan password).
   * Pemisahan tampilan dan menu antara peran Pasien dan Administrator RS.

2. **🏥 Katalog Layanan, Dokter & Antrean**
   * **Halaman Beranda:** Ringkasan layanan digital rumah sakit serta akses cepat ke pendaftaran kunjungan online dan pemantauan antrean hari ini.
   * **Layanan Poliklinik:** Daftar unit poliklinik rawat jalan beserta pencarian berdasarkan nama, kode, atau layanan poliklinik.
   * **Katalog Dokter & Spesialis:** Daftar dokter umum/gigi dan spesialis beserta pencarian nama/spesialisasi/SIP serta filter poliklinik.
   * **Monitor Antrean Poliklinik:** Pemantauan antrean per poliklinik, pelacakan kode antrean, tanggal, dan filter poliklinik.

3. **📋 Kunjungan, Tiket, Administrasi & Laporan**
   * **Portal Pasien:** Ringkasan riwayat kunjungan, tagihan belum dibayar, antrean aktif, serta akses dokumen tiket dan kuitansi.
   * **Dashboard Pengelola (Admin):** Ringkasan metrik total pasien, dokter aktif, poliklinik, kunjungan hari ini, tagihan belum dibayar, pendapatan lunas, kunjungan terbaru, dan antrean poliklinik hari ini.
   * **Laporan Rekapitulasi Kunjungan & Keuangan:** Rekap data kunjungan dan pendapatan dengan filter tanggal, poliklinik, dan status, ringkasan angka, tabel rekap, serta tombol cetak laporan.

## 🛠️ Teknologi yang Digunakan

* **Backend & Core:** PHP `^8.3`, Laravel `^13.0`
* **Database:** MySQL (`db_rumah_sakit`)
* **Dependency & Version Control:** Composer, Git
* **Testing:** PHPUnit `^11.5`

## 🧩 Pemetaan Implementasi 14 Konsep PBO

| No. | Konsep PBO | Ketentuan Implementasi Minimal | Implementasi pada Proyek & Lokasi File |
| :--- | :--- | :--- | :--- |
| 1–2 | Class & Object | Minimal 5 class buatan sendiri yang merepresentasikan domain bisnis. | Class domain & layanan seperti `MedicalStaff`, `SpecialistDoctor`, `GeneralNurse`, `PatientRegistration`, `VisitService`, `BillingService`, `StaffDirectoryService` di `app/Domain/` dan `app/Services/` |
| 3 | Property & Method | Atribut dan fungsi proses bisnis yang relevan di dalam class. | Properti dan method proses bisnis pendaftaran kunjungan, antrean, jadwal praktik, dan penagihan pada class di `app/Domain/` dan `app/Services/` |
| 4 | Constructor & Destructor | Minimal 1 class menerapkan `__construct()` untuk inisialisasi data/state objek. | Inisialisasi state/dependensi objek menggunakan `__construct()` pada class domain dan service di `app/Domain/` dan `app/Services/` |
| 5 | Encapsulation | Penggunaan modifier `private` dan `protected` secara tepat disertai getter/setter. | Properti `private` / `protected` beserta getter/setter dan validasi data pada class domain di `app/Domain/` |
| 6 | Inheritance | Minimal 1 parent class yang diturunkan ke 2 child class relevan (`extends`). | `MedicalStaff` sebagai parent class yang diturunkan (`extends`) ke `SpecialistDoctor` dan `GeneralNurse` di `app/Domain/` |
| 7 | Polymorphism | Minimal 2 implementasi perilaku berbeda (overriding method) dari parent/interface. | Overriding method pada class turunan staf medis (`SpecialistDoctor`, `GeneralNurse`) dan implementasi perilaku berbeda antar class di `app/Domain/` |
| 8 | Abstraction | Minimal 1 abstract class yang tidak dapat diinstansiasi langsung. | Abstract class dengan method abstrak di `app/Domain/` yang tidak diinstansiasi secara langsung |
| 9 | Interface | Minimal 1 interface sebagai kontrak perilaku antarkelas (`implements`). | Interface seperti `BillingInterface` di `app/Domain/` yang diimplementasikan (`implements`) oleh class terkait |
| 10 | Static, Final, & Trait | Minimal 1 trait untuk reusable behavior serta 1 implementasi `static` atau `final`. | Trait seperti `HasMedicalLog` di `app/Domain/` serta penggunaan method/properti `static` atau keyword `final` (misalnya `VisitQueueSummary`) |
| 11 | Exception Handling | Penanganan kesalahan proses bisnis menggunakan `try-catch` dan Custom Exception. | Custom exception seperti `BillingException`, `ScheduleUnavailableException` di `app/Exceptions/` serta penanganan `try-catch` di service/controller |
| 12 | Relasi Objek & Database | Relasi antarobjek yang terintegrasi dengan relasi model Eloquent ORM. | Relasi antarobjek domain dan relasi Eloquent ORM (`hasMany`, `belongsTo`, dll.) pada model di `app/Models/` |
| 13 | MVC & Service Layer | Pemisahan bersih antara Routing, Controller, Service (logika PBO), Model, dan View. | Pemisahan rute di `routes/`, controller tipis di `app/Http/Controllers/`, logika bisnis di `app/Services/`, model di `app/Models/`, dan tampilan Blade di `resources/views/` |
| 14 | Testing & Publikasi | Pengujian fitur dasar, riwayat commit Git bertahap, dokumentasi `README.md`, dan video demo. | Unit & feature test pada `tests/Unit/PboDomainTest.php` dan `tests/Feature/HospitalSystemTest.php`, riwayat commit bertahap, `README.md`, dan video demonstrasi |

## 🚀 Panduan Instalasi & Konfigurasi Database dari Awal

1. **Prasyarat Sistem**
   Pastikan perangkat sudah terinstal:
   * PHP `^8.3`
   * Composer
   * Database Server (MySQL)

2. **Langkah-Langkah Instalasi**
   * **Clone Repository:**
     ```bash
     git clone [https://github.com/wiwikmidianingsih-debug/pbo-laravel-19-rumahsakit.git](https://github.com/wiwikmidianingsih-debug/pbo-laravel-19-rumahsakit.git)
     cd pbo-laravel-19-rumahsakit
     ```
   * **Install Dependensi PHP:**
     ```bash
     composer install
     ```
   * **Salin File Konfigurasi Environment:**
     ```bash
     cp .env.example .env
     ```
   * **Buat Database & Sesuaikan Konfigurasi `.env`:**
     Buat database MySQL bernama `db_rumah_sakit`, lalu sesuaikan konfigurasi database pada file `.env`:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=db_rumah_sakit
     DB_USERNAME=root
     DB_PASSWORD=
     ```
   * **Generate Application Key:**
     ```bash
     php artisan key:generate
     ```
   * **Jalankan Migrasi & Database Seeder:**
     ```bash
     php artisan migrate --seed
     ```
   * **Jalankan Pengujian Otomatis:**
     ```bash
     php artisan test
     ```
   * **Jalankan Server Lokal:**
     ```bash
     php artisan serve
     ```
     Buka browser dan akses `http://127.0.0.1:8000`.

## 🖼️ Screenshot Tampilan Aplikasi

* **Halaman Beranda:**
  
 <img width="959" height="479" alt="1" src="https://github.com/user-attachments/assets/3dceedaf-78cb-41d5-b253-07063a6aaf12" />

* **Halaman Masuk (Login):**
  
 <img width="923" height="455" alt="2 halaman masukpng" src="https://github.com/user-attachments/assets/2aef7693-65fd-4a8f-874d-61e986672650" />
 

* **Pendaftaran Akun Pasien (Register):**
  
 <img width="926" height="464" alt="3 halaman daftar" src="https://github.com/user-attachments/assets/e3b732ee-1e6e-4d4f-9308-94796ce3dfbf" />
 

* **Dashboard Pasien:**
  
<img width="956" height="470" alt="4 halaman pasien" src="https://github.com/user-attachments/assets/b52f9b40-eb47-4075-b0ec-b7cb4b420486" />


* **Dashboard Pengelola (Admin):**
* 
  **email: admin@rumahsakit.test:**
*
  **password: AdminRS2026**
<img width="956" height="481" alt="5 halaman admin" src="https://github.com/user-attachments/assets/2f4faf9e-072d-45d1-9263-a4ad9c0721f2" />


* **Layanan Poliklinik:**
  
 <img width="954" height="468" alt="6 halaman poliklinik" src="https://github.com/user-attachments/assets/23b1d1fa-9907-4221-beb6-fe71376cb2a4" />
 

* **Katalog Dokter & Spesialis:**
  
<img width="949" height="467" alt="7 halaman dokter jadwal" src="https://github.com/user-attachments/assets/451cce31-db26-40de-9663-9fd4066b7edf" />


* **Monitor Antrean Poliklinik:**
  
 <img width="899" height="453" alt="8 halaman antrean" src="https://github.com/user-attachments/assets/db637ee2-c02d-4804-b80e-27c9aed3e691" />
 

* **Laporan Rekapitulasi Kunjungan & Keuangan:**
  
<img width="950" height="470" alt="9 laporan" src="https://github.com/user-attachments/assets/337b8c86-ca3b-472b-8de3-72d8fb6760e7" />


## 🎥 Video Demonstrasi

**Tautan YouTube (15–20 Menit):** [Tambahkan tautan video demonstrasi YouTube di sini]
