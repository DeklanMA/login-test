````markdown
# Laravel Login & Register System (MySQL + Session Authentication)

Project ini merupakan contoh sederhana sistem **Login**, **Register**, dan **Logout** menggunakan **Laravel 11**, **MySQL**, dan **Session Authentication**.  
Termasuk fitur:

- Form Login
- Form Register
- Validasi Form Request
- Password Hashing
- Session Login
- Middleware Proteksi Halaman
- Flash Message (Berhasil / Gagal)
- Bootstrap 5 UI

---

## 🚀 1. Persyaratan Sistem

Pastikan sudah menginstall:

- PHP >= 8.1
- Composer
- MySQL
- Node.js & NPM (opsional untuk UI)
- Git (opsional)

---

## 📦 2. Cara Install Project

Clone project:

```bash
git clone https://github.com/DeklanMA/login-test.git
cd login-test
````

Install dependencies:

```bash
composer install
```

---

## ⚙️ 3. Konfigurasi Environment

Copy file `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

Generate key Laravel:

```bash
php artisan key:generate
```

Atur database di file `.env`:

```
DB_DATABASE=login_hc
DB_USERNAME=root
DB_PASSWORD=
```

Buat database di MySQL:

```sql
CREATE DATABASE login_hc;
```

---

## 🗄️ 4. Migrasi & Seeder

Jalankan migrasi tabel:

```bash
php artisan migrate
```

Isi data user default (admin / 12345):

```bash
php artisan db:seed
```

Akun default:

* **Username:** admin
* **Password:** 12345

---

## ▶️ 5. Menjalankan Aplikasi

Jalankan server Laravel:

```bash
php artisan serve
```

Akses aplikasi di browser:

```
http://127.0.0.1:8000
```

---

## 🔐 6. Fitur Autentikasi

### Login

* Username
* Password
* Validasi wajib diisi
* Password diverifikasi dengan `Hash::check`
* Menyimpan session:

  * user_id
  * username
  * name

### Register

* name (required)
* username (unique)
* password + password_confirmation
* Password terenkripsi menggunakan Hash

### Logout

Membersihkan session dan kembali ke halaman login.

### Middleware

Halaman `/home` hanya dapat diakses setelah login.

---

## 📂 7. Struktur Folder Penting

```
app/
 └── Http/
     ├── Controllers/
     │    └── AuthController.php
     ├── Middleware/
     │    └── SessionAuth.php
     └── Requests/
          ├── LoginRequest.php
          └── RegisterRequest.php

resources/
 └── views/
      ├── login.blade.php
      ├── register.blade.php
      └── home.blade.php
```

---

## 🎨 8. Tampilan UI

Project menggunakan **Bootstrap 5 CDN** agar form tampil rapi tanpa setup tambahan.

---
