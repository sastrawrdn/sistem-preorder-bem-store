# BEM Store
### Sistem Informasi Pre-Order Atribut Kemahasiswaan Berbasis Web

## Deskripsi

BEM Store merupakan aplikasi berbasis web yang digunakan untuk mendukung operasional penjualan atribut kemahasiswaan Universitas Markandeya.

Aplikasi ini dibangun menggunakan konsep Object-Oriented Programming (OOP) dengan arsitektur MVC (Model View Controller) menggunakan PHP Native dan MySQL.

---

## Teknologi

- PHP 8.x
- MySQL / MariaDB
- HTML
- CSS
- Bootstrap 5
- JavaScript
- XAMPP

---

## Persyaratan

- PHP 8 atau lebih baru
- MySQL
- XAMPP
- Web Browser

---

## Cara Instalasi

### 1. Clone atau Copy Project

Letakkan project pada folder:

```
htdocs/
```

sehingga menjadi

```
htdocs/bem-store
```

---

### 2. Jalankan XAMPP

Aktifkan:

- Apache
- MySQL

---

### 3. Import Database

Buka

```
http://localhost/phpmyadmin
```

Buat database

```
bem_store
```

Kemudian import file

```
database.sql
```

---

### 4. Konfigurasi Database

Buka

```
app/Core/Database.php
```

Pastikan konfigurasi sesuai

```php
host = localhost
database = bem_store
username = root
password =
```

---

### 5. Jalankan Aplikasi

Buka browser

```
http://localhost/bem-store
```

---

# Akun Login

## Admin

Email

```
admin@gmail.com
```

Password

```
admin123
```

## User

Email

```
user@gmail.com
```

Password

```
user123
```

---

# Fitur Aplikasi

### Admin

- Login
- Dashboard
- Kelola Produk (CRUD)
- Kelola Kategori (CRUD)
- Kelola Pesanan
- Verifikasi Pembayaran
- Laporan Penjualan
- Export Excel

---

### User

- Registrasi
- Login
- Melihat Produk
- Pencarian Produk
- Detail Produk
- Keranjang Belanja
- Checkout
- Upload Bukti Pembayaran
- Riwayat Pesanan

---

# Struktur Folder

```
app/
│
├── Controllers
├── Models
├── Views
├── Core
├── Interfaces
└── Helpers

assets/
database/
routes/
```

---

# Konsep OOP

Aplikasi menerapkan konsep Object-Oriented Programming meliputi:

- Class
- Object
- Encapsulation
- Inheritance
- Interface
- Polymorphism
- Constructor
- MVC Architecture

---

# Database

Database menggunakan MySQL.

Tabel utama:

- users
- categories
- products
- orders
- order_items

---

# Catatan

Apabila gambar produk tidak tampil, pastikan folder berikut memiliki izin tulis.

```
assets/images/produk
```

Begitu juga folder pembayaran

```
assets/images/payment
```

---

# Pengembang

Nama Aplikasi

BEM Store

Sistem Informasi Pre-Order Atribut Kemahasiswaan Berbasis Web

Universitas Markandeya

2026