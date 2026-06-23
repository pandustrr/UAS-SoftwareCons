# UAS Microservices - E-Commerce System

Proyek ini adalah implementasi arsitektur microservices untuk sistem E-Commerce sederhana guna memenuhi penilaian UAS (Project Akhir).

Sistem terdiri dari **3 service independen** dengan teknologi kombinasi Express.js dan Laravel 12, yang saling berkomunikasi satu sama lain melalui protokol HTTP (REST API). Seluruh tampilan disajikan secara responsif menggunakan Tailwind CSS v3 Play CDN, menggunakan ikon **Heroicons**, dan font stack **Segoe UI** system font.

> [!IMPORTANT]
> **Dokumentasi Visual & Skema Basis Data:**
> - 📊 **[Diagram Arsitektur & Service Map (diagram.html)](file:///D:/KULIAH/SEMESTER%206/Sofware%20cons/UAS/diagram.html)**
> - 🗄️ **[Entity Relationship Diagram (ERD.html)](file:///D:/KULIAH/SEMESTER%206/Sofware%20cons/UAS/ERD.html)**
> - 🔄 **[Panduan Alur Kerja Interaktif (alur_sistem.html)](file:///D:/KULIAH/SEMESTER%206/Sofware%20cons/UAS/alur_sistem.html)**
> - 🎙️ **[Panduan & Outline Video Penjelasan (panduan_video.html)](file:///D:/KULIAH/SEMESTER%206/Sofware%20cons/UAS/panduan_video.html)**
> - 🧪 **[Postman Collection API (UAS_Microservices.postman_collection.json)](file:///D:/KULIAH/SEMESTER%206/Sofware%20cons/UAS/UAS_Microservices.postman_collection.json)**
> 
> Silakan buka file `diagram.html`, `ERD.html`, `alur_sistem.html`, dan `panduan_video.html` pada root direktori ini langsung di browser Anda untuk mempermudah pengerjaan demonstrasi, dokumentasi, dan pembuatan video penjelasan UAS Anda. Koleksi Postman juga dapat diimpor langsung ke aplikasi Postman.

---

## 🔄 Alur Kerja Sistem (Workflow & Communication Flow)

Sistem ini menunjukkan bagaimana 3 service yang terpisah secara fisik (berjalan di port berbeda) dan menggunakan database yang berbeda, dapat saling bekerja sama secara dinamis:

```mermaid
sequenceDiagram
    autonumber
    actor Client as Client/Frontend (Browser)
    participant Auth as Auth Service (Port 3001)
    participant Product as Product Service (Port 8000)
    participant Order as Order Service (Port 3003)

    %% 1. Autentikasi
    Note over Client, Auth: 1. Proses Registrasi & Login
    Client->>Auth: POST /api/auth/register (Nama Lengkap, Username, Telepon, Password)
    Auth-->>Client: Akun dibuat & Role 'user' Disematkan (Status 201)
    Client->>Auth: POST /api/auth/login (Username, Password)
    Auth-->>Client: Mengirim JWT Token & Detail User (Status 200)

    %% 2. Katalog Produk & Admin Actions
    Note over Client, Product: 2. Menampilkan & Mengelola Produk
    Client->>Product: GET /api/products (Mengambil Katalog)
    Product-->>Client: Daftar Produk & Sisa Stok (Status 200)
    Client->>Product: POST /api/products (Tambah Produk Baru + JWT Admin di Header)
    Product->>Auth: GET /api/auth/verify (Kirim JWT via Header)
    Auth-->>Product: Kembalikan data user & role valid (admin) (Status 200)
    Product-->>Client: Produk Baru Disimpan ke MySQL (Status 201)

    %% 3. Pembelian & Checkout
    Note over Client, Order: 3. Proses Checkout
    Client->>Order: POST /api/orders (Kirim data checkout + JWT di Header)
    
    Note over Order, Auth: Komunikasi Antar-Service (Verifikasi User)
    Order->>Auth: GET /api/auth/verify (Kirim JWT via Header)
    Auth-->>Order: Kembalikan data user yang valid (Status 200)
    
    Note over Order, Product: Komunikasi Antar-Service (Cek & Kurangi Stok)
    Order->>Product: GET /api/products/{id} (Cek stok barang)
    Product-->>Order: Detail produk & jumlah stok saat ini
    Order->>Product: POST /api/products/{id}/reduce-stock (Potong stok)
    Product-->>Order: Konfirmasi stok berhasil dikurangi (Status 200)

    Note over Order: Simpan data pemesanan ke database MySQL lokal
    Order-->>Client: Transaksi Berhasil & Riwayat Order Disimpan (Status 201)
```

### Penjelasan Detil Alur:
1.  **Registrasi & Login**:
    *   Pengguna mendaftar melalui form registrasi di **Auth Service** dengan menginput **Nama Lengkap**, **Nomor Telepon**, **Username**, **Password**, dan **Konfirmasi Password**. 
    *   Setiap user baru yang mendaftar melalui form ini secara default akan diberi role `user`.
    *   Auth Service mengenkripsi kata sandi menggunakan `bcryptjs` dan menyimpan user ke database `uas_auth_service`.
    *   Pada saat login, pengguna memasukkan **Username** dan **Password**. Jika valid, Auth Service mengembalikan detail user beserta **JWT Token**.
2.  **Katalog Produk & Otorisasi CRUD Admin**:
    *   **Product Service** (Laravel) melayani katalog produk secara terbuka melalui endpoint `GET /api/products`.
    *   Untuk menambah produk baru (`POST /api/products`), client harus mengirimkan JWT Token di header `Authorization`.
    *   Product Service akan memverifikasi token tersebut ke Auth Service melalui HTTP GET `/api/auth/verify`. Jika token valid dan role user tersebut adalah `admin`, produk baru disimpan ke database `uas_product_service`. Jika bukan admin, server akan mengembalikan respon `403 Forbidden`.
3.  **Proses Checkout & Pengurangan Stok (Inter-service Call)**:
    *   Ketika pengguna menekan tombol "Checkout", data keranjang belanja dan token JWT dikirim ke **Order Service** (Express.js).
    *   **Order Service** memverifikasi token JWT ke **Auth Service** melalui HTTP.
    *   Setelah user tervalidasi, **Order Service** mengirim request HTTP ke **Product Service** (Laravel) untuk memverifikasi stok barang.
    *   Jika stok mencukupi, **Order Service** menginstruksikan **Product Service** untuk mengurangi stok barang di database produk (`POST /api/products/{id}/reduce-stock`).
    *   Terakhir, **Order Service** menyimpan riwayat transaksi tersebut di databasenya sendiri (`uas_order_service`) dan mengirimkan respon sukses ke pembeli.

---

## 📁 Struktur Folder & Berkas yang Dibuat / Diedit

Berikut adalah pohon direktori proyek secara keseluruhan beserta keterangan file-file penting:

```text
UAS/
├── auth-service/                           # Service Autentikasi (Express.js)
│   ├── src/
│   │   ├── config/
│   │   │   └── db.js                       # Koneksi ke MySQL database 'uas_auth_service' via Sequelize
│   │   ├── controllers/
│   │   │   └── authController.js           # Logika Register (Nama Lengkap, Telepon, Username), Login, & Verifikasi JWT
│   │   ├── middleware/
│   │   │   └── authMiddleware.js           # Validasi Bearer JWT token
│   │   ├── models/
│   │   │   └── User.js                     # Model tabel 'users' MySQL (name, email/username, phone, password, role)
│   │   └── app.js                          # Inisialisasi Express, routing, & auto-seeder Admin
│   ├── .env                                # Konfigurasi MySQL Host, User, Pass & JWT
│   ├── .env.example                        # Template konfigurasi env
│   └── package.json                        # Dependencies (express, bcryptjs, jsonwebtoken, sequelize, mysql2)
│
├── product-service/                        # Service Produk (Laravel 12)
│   ├── app/
│   │   ├── Http/Controllers/
│   │   │   └── ProductController.php       # API Get Produk, Tambah Produk (Verifikasi Admin via Auth Service), & Potong Stok
│   │   └── Models/
│   │       └── Product.php                 # Model Product dengan properti fillable
│   ├── database/
│   │   └── migrations/
│   │       └── 2026_06_21_164735_create_products_table.php # Skema tabel 'products'
│   ├── routes/
│   │   └── api.php                         # Rute API untuk produk (/api/products)
│   ├── resources/
│   │   └── views/
│   │       ├── welcome.blade.php           # Halaman utama dashboard frontend
│   │       └── partials/                   # UI modular partials
│   │           ├── header.blade.php        # Navigasi & user badge dengan Heroicons
│   │           ├── styles.blade.php        # Desain Sistem CSS (Segoe UI stack, Tailwind Play CDN)
│   │           ├── catalog.blade.php       # Katalog produk & admin product form
│   │           ├── order.blade.php         # Keranjang belanja & riwayat transaksi
│   │           ├── auth.blade.php          # Form login & registrasi (Nama Lengkap, Telepon, Username, Password, Konfirmasi)
│   │           ├── logic.blade.php         # Logic JavaScript AJAX (Login, Register, Cart, Order, Admin Product CRUD)
│   │           └── footer.blade.php        # Copyright footer
│   └── .env                                # Setting database 'uas_product_service'
│
├── order-service/                          # Service Pemesanan (Express.js)
│   ├── src/
│   │   ├── config/
│   │   │   └── db.js                       # Koneksi ke MySQL database 'uas_order_service'
│   │   ├── controllers/
│   │   │   └── orderController.js          # Logika Checkout, hubungi Auth & Product Service
│   │   ├── middleware/
│   │   │   └── authMiddleware.js           # Verifikasi JWT dengan memanggil Auth Service via HTTP
│   │   ├── models/
│   │   │   ├── Order.js                    # Model tabel 'orders'
│   │   │   └── OrderItem.js                # Model tabel 'order_items'
│   │   └── app.js                          # Inisialisasi Express & routing Order Service
│   ├── .env                                # URL service tujuan & konfigurasi MySQL
│   ├── .env.example                        # Template konfigurasi env
│   └── package.json                        # Dependencies (express, axios, sequelize, mysql2)
│
├── package.json                            # Script root npm run dev (menggunakan concurrently)
├── .gitignore                              # Mengabaikan vendor, node_modules, database & .env
└── README.md                               # Dokumentasi proyek lengkap ini
```

---

## 🗄️ Persiapan Database MySQL

Proyek ini menggunakan **MySQL** lokal (sangat cocok untuk pengguna **Laragon** atau **XAMPP**). 

### Konfigurasi Koneksi Database:
*   **Host**: `127.0.0.1`
*   **Port**: `3306`
*   **Username**: `root`
*   **Password**: *(kosong)*

### Daftar Database Terpisah (Database-per-Service):
1.  **`uas_auth_service`**: Digunakan oleh `auth-service` (Express.js) untuk menyimpan data user.
2.  **`uas_product_service`**: Digunakan oleh `product-service` (Laravel) untuk menyimpan katalog produk.
3.  **`uas_order_service`**: Digunakan oleh `order-service` (Express.js) untuk menyimpan riwayat transaksi pembelian.

---

## 🎨 Keunggulan Desain UI/UX (Aesthetics)
Tampilan web dilayani secara elegan oleh Laravel menggunakan:
*   **Tema Warna Earthtone**: Kombinasi warna krem hangat (`#fcfbfa`), cokelat tanah terracotta (`#b45309`), dan hijau hutan (`#15803d`) untuk kenyamanan visual yang modern dan premium.
*   **Font Stack Segoe UI**: Menggunakan font bawaan `'Segoe UI', Tahoma, Geneva, Verdana, sans-serif` untuk tulisan yang bersih dan tajam tanpa perlu memuat resource eksternal lambat.
*   **Heroicons Integration**: Seluruh navigasi, tombol, dan status indikator dilengkapi dengan ikon **Heroicons SVG** inline asli berukuran konsisten.
*   **Marketplace Promo Banner**: Banner promosi interaktif yang memukau di atas katalog untuk memberikan nuansa e-commerce profesional.

---

## 🚀 Cara Menjalankan Aplikasi

Pastikan Anda sudah berada di terminal root folder proyek (`UAS/`).

### Langkah 1: Jalankan Semua Service Sekaligus
Ketik perintah berikut di terminal root Anda:
```bash
npm run dev
```
Perintah ini akan secara otomatis membuka tiga layanan sekaligus di latar belakang:
*   `Auth Service` di port `3001`
*   `Order Service` di port `3003`
*   `Product Service` (Laravel serve) di port `8000`

### Langkah 2: Buka Antarmuka Aplikasi (UI)
Buka browser Anda dan kunjungi alamat berikut:
👉 **[http://localhost:8000](http://localhost:8000)**

Halaman web ini dilayani langsung oleh **Product Service (Laravel)** melalui template Blade `welcome.blade.php`, dan berfungsi sebagai frontend utama sistem untuk menghubungkan seluruh alur transaksi.

---

## 🧪 Skenario Pengujian untuk Demo / Video UAS

Buka browser Anda ke **[http://localhost:8000](http://localhost:8000)** untuk mendemonstrasikan hal berikut:

1.  **Daftar Akun Baru (User Biasa)**
    *   Buka tab **Masuk / Daftar**.
    *   Klik **Daftar sekarang** untuk beralih ke form registrasi.
    *   Masukkan data pendaftaran:
        *   **Nama Lengkap**: *Pandu Satria*
        *   **Username**: *pandusatria*
        *   **Nomor Telepon**: *081234567890*
        *   **Password**: *user123*
        *   **Konfirmasi Password**: *user123*
    *   Klik **Daftar Akun Baru**. Sistem akan memberi notifikasi registrasi berhasil.
    *   Pindah kembali ke tab **Masuk** dan login menggunakan username `pandusatria` dan password `user123`.
    *   Nama Anda akan muncul di pojok kanan atas navbar dengan label `(user)`.

2.  **Menguji Otorisasi Produk (CRUD Admin Lock)**
    *   Sebagai user biasa (`pandusatria`), tombol **Tambah Produk (Admin)** tidak akan muncul di katalog.
    *   Jika Anda mencoba mengirim request `POST` secara manual ke `http://localhost:8000/api/products` dengan token user biasa ini, Laravel akan mengembalikan respon `403 Forbidden`.

3.  **Proses Checkout & Pengurangan Stok (Order Service & Komunikasi Antar Service)**
    *   Pada salah satu produk (misalnya: *Laptop Asus ROG*), masukkan jumlah kuantiti (misal: 2 unit) lalu klik **Beli** untuk menambahkan ke keranjang belanja.
    *   Pindah ke tab **Keranjang**.
    *   Klik tombol **Selesaikan Pembelian (Checkout)**.
    *   **Proses di latar belakang**:
        *   `Order Service` (Port 3003) menerima request.
        *   Ia memanggil `Auth Service` (Port 3001) via HTTP untuk memvalidasi token JWT user.
        *   Ia memanggil `Product Service` (Port 8000) untuk memotong stok Laptop sebanyak 2 unit di database Laravel.
        *   Jika sukses, order disimpan ke database `Order Service`.
    *   Pindah ke tab **Riwayat Order**. Anda akan melihat detail pesanan Anda yang baru saja berhasil di-checkout.
    *   Kembali ke tab **Katalog** untuk memastikan stok produk tersebut telah berkurang secara dinamis.

4.  **Login Sebagai Admin (Seeded Account)**
    *   Klik tombol **Logout** di navbar.
    *   Pergi ke tab **Masuk / Daftar**.
    *   Masuk menggunakan akun admin bawaan (otomatis disemai pada saat server berjalan):
        *   **Username**: `admin`
        *   **Password**: `admin123`
    *   Setelah masuk, Anda akan melihat label `Admin Toko (admin)` di pojok kanan atas navbar.
    *   Tombol **Tambah Produk (Admin)** akan muncul di bagian katalog.
    *   Klik tombol tersebut untuk membuka form, isi Nama Produk, Deskripsi, Harga, dan Stok, lalu klik **Simpan Produk**. Produk baru akan tersimpan di database Laravel dan langsung muncul di daftar katalog secara real-time.

---

## 📑 API Contract (Kontrak API)

Dokumentasi spesifikasi endpoint formal yang diimplementasikan di masing-masing service:

### 1. Auth Service (`port: 3001`)

| Endpoint | Method | Headers / Auth | Request Body (JSON) | Response Success (200/201) | Response Error (400/401/409) |
|---|---|---|---|---|---|
| `/api/auth/register` | `POST` | None | `{ name, email, phone, password, confirmPassword }` | `201 Created`<br>`{ message: "Registrasi berhasil", user: { id, name, email, phone, role } }` | `400 Bad Request` (Missing fields / password mismatch)<br>`409 Conflict` (Username duplicate) |
| `/api/auth/login` | `POST` | None | `{ email, password }` | `200 OK`<br>`{ token: "JWT_TOKEN", user: { id, name, email, role } }` | `400 Bad Request` (Missing fields)<br>`401 Unauthorized` (Invalid credentials) |
| `/api/auth/verify` | `GET` | `Authorization: Bearer <token>` | None | `200 OK`<br>`{ valid: true, user: { id, name, email, phone, role } }` | `401 Unauthorized` (Token missing/expired/invalid) |

### 2. Product Service (`port: 8000`)

| Endpoint | Method | Headers / Auth | Request Body (JSON) | Response Success (200/201) | Response Error (400/403/404) |
|---|---|---|---|---|---|
| `/api/products` | `GET` | None | None | `200 OK`<br>`[ { id, name, description, price, stock, created_at, updated_at }, ... ]` | None |
| `/api/products/{id}` | `GET` | None | None | `200 OK`<br>`{ id, name, description, price, stock, ... }` | `404 Not Found` |
| `/api/products` | `POST` | `Authorization: Bearer <token>` (Admin Only) | `{ name, description, price, stock }` | `201 Created`<br>`{ id, name, description, price, stock, ... }` | `400 Bad Request` (Validation)<br>`403 Forbidden` (Not an admin) |
| `/api/products/{id}` | `PUT` | `Authorization: Bearer <token>` (Admin Only) | `{ name, description, price, stock }` | `200 OK`<br>`{ id, name, description, price, stock, ... }` | `400 Bad Request` (Validation)<br>`403 Forbidden` (Not an admin)<br>`404 Not Found` |
| `/api/products/{id}` | `DELETE` | `Authorization: Bearer <token>` (Admin Only) | None | `200 OK`<br>`{ message: "Produk berhasil dihapus" }` | `403 Forbidden` (Not an admin)<br>`404 Not Found` |
| `/api/products/{id}/reduce-stock` | `POST` | None (Internal call) | `{ quantity }` | `200 OK`<br>`{ success: true, message: "Stock reduced" }` | `400 Bad Request` (Insufficient stock)<br>`404 Not Found` |

### 3. Order Service (`port: 3003`)

| Endpoint | Method | Headers / Auth | Request Body (JSON) | Response Success (200/201) | Response Error (400/401) |
|---|---|---|---|---|---|
| `/api/orders` | `POST` | `Authorization: Bearer <token>` | `{ items: [ { product_id, quantity }, ... ] }` | `201 Created`<br>`{ id, user_id, total_price, status, items: [ ... ] }` | `400 Bad Request` (Out of stock)<br>`401 Unauthorized` (Invalid token) |
| `/api/orders` | `GET` | `Authorization: Bearer <token>` | None | `200 OK`<br>`[ { id, user_id, total_price, status, items: [ ... ] }, ... ]` | `401 Unauthorized` (Invalid token) |
| `/api/orders/{id}` | `GET` | `Authorization: Bearer <token>` | None | `200 OK`<br>`{ id, user_id, total_price, status, items: [ ... ] }` | `401 Unauthorized` (Invalid token)<br>`404 Not Found` |

