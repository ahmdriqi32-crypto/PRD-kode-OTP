# PRD — Generator Kode OTP

## 1. Informasi Produk

**Nama:** OTP Generator
**Platform:** Web
**Framework:** Laravel
**Target:** Tugas kuliah / project sederhana

## 2. Tujuan

Membuat aplikasi web sederhana yang dapat menghasilkan kode OTP secara acak untuk simulasi verifikasi pengguna.

## 3. Fitur Utama

* Generate kode OTP secara random.
* Pilihan panjang OTP: 4 atau 6 digit.
* Menampilkan OTP hasil generate.
* Tombol **Generate OTP**.
* Tombol **Copy** untuk menyalin OTP.

## 4. Alur Pengguna

1. Pengguna membuka halaman OTP Generator.
2. Pengguna memilih panjang OTP.
3. Pengguna menekan **Generate OTP**.
4. Sistem menghasilkan kode secara random.
5. OTP ditampilkan pada halaman.
6. Pengguna dapat menekan **Copy**.

## 5. Tampilan

```text
OTP GENERATOR

Panjang OTP
[ 6 Digit ▼ ]

[ GENERATE OTP ]

Kode OTP
┌──────────────┐
│    482917    │
└──────────────┘

[ COPY ]
```

## 6. Aturan Sistem

* OTP hanya terdiri dari angka.
* Panjang OTP hanya 4 atau 6 digit.
* Setiap generate menghasilkan kode baru.
* OTP tidak perlu disimpan ke database untuk versi MVP.
* Jika belum melakukan generate, area OTP menampilkan `------`.

## 7. Teknologi

* Laravel
* PHP
* Blade
* HTML
* CSS
* JavaScript
* Laravel Routing
* Controller

**Database:** Tidak diperlukan untuk MVP.

## 8. Struktur Sederhana Laravel

```text
routes/web.php
app/Http/Controllers/OtpController.php
resources/views/otp.blade.php
```

## 9. Acceptance Criteria

* [ ] Halaman OTP Generator dapat dibuka.
* [ ] Pengguna dapat memilih panjang OTP.
* [ ] Tombol Generate menghasilkan OTP.
* [ ] OTP terdiri dari angka.
* [ ] OTP memiliki panjang sesuai pilihan.
* [ ] Tombol Copy dapat menyalin OTP.
* [ ] Tidak membutuhkan login atau database.

## 10. Scope MVP

**Termasuk:**

* Generate OTP
* Pilihan 4/6 digit
* Tampilan hasil
* Copy OTP

**Tidak termasuk:**

* Login/register
* Pengiriman OTP melalui SMS
* Email OTP
* Database
* Expired OTP
* Integrasi API

## 11. Target Hasil

Aplikasi dapat selesai dengan cepat dan dapat didemonstrasikan melalui alur:

**Buka aplikasi → pilih 6 digit → Generate → OTP muncul → Copy.**
