# 🥛 Yoghurt Sehati - Premium Homemade Yogurt

> Website e-commerce untuk produk yogurt homemade premium dengan sistem manajemen produk dan pemesanan.

![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=flat&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat&logo=mysql)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=flat&logo=tailwind-css)

## 📖 Tentang Project

**Yoghurt Sehati** adalah website e-commerce yang menjual produk yogurt homemade premium dengan berbagai varian rasa. Website ini dilengkapi dengan:

-   🛒 Katalog produk yogurt dengan detail lengkap
-   📱 Formulir pemesanan yang mudah
-   👤 Dashboard admin untuk manajemen produk dan pesanan
-   📊 Sistem inquiry/pemesanan
-   🎨 Design modern dan responsive

**Live Demo:** [https://yoghurtsehatipwt.web.id](https://yoghurtsehatipwt.web.id)

---

## ✨ Fitur Utama

### 🌐 Frontend (Customer)

-   **Homepage** dengan banner hero dan section produk
-   **Halaman Produk** dengan filter kategori dan varian rasa
-   **Detail Produk** dengan informasi lengkap (komposisi, nilai gizi, harga)
-   **Formulir Pemesanan** dengan pilihan flavor dan quantity
-   **Halaman Tentang** dengan informasi produk dan manfaat
-   **Design Responsive** (mobile-friendly)

### 🔐 Admin Panel

-   **Login Authentication** untuk admin
-   **Dashboard** dengan statistik pesanan
-   **Manajemen Produk** (CRUD: Create, Read, Update, Delete)
-   **Manajemen Pesanan/Inquiry** dengan status tracking
-   **Update Status Pesanan** (unpaid/paid)
-   **Manajemen Stock** otomatis saat pesanan dibayar

---

## 🛠️ Tech Stack

| Frontend                                                                                                   | Backend                                                                                               | Database                                                                                    | Tools                                                                                              |
| ---------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- |
| ![HTML](https://img.shields.io/badge/HTML5-E34F26?style=flat&logo=html5&logoColor=white)                   | ![Laravel](https://img.shields.io/badge/Laravel_11-FF2D20?style=flat&logo=laravel&logoColor=white)    | ![MySQL](https://img.shields.io/badge/MySQL_8-4479A1?style=flat&logo=mysql&logoColor=white) | ![Git](https://img.shields.io/badge/Git-F05032?style=flat&logo=git&logoColor=white)                |
| ![CSS](https://img.shields.io/badge/CSS3-1572B6?style=flat&logo=css3&logoColor=white)                      | ![PHP](https://img.shields.io/badge/PHP_8.2+-777BB4?style=flat&logo=php&logoColor=white)              |                                                                                             | ![Composer](https://img.shields.io/badge/Composer-885630?style=flat&logo=composer&logoColor=white) |
| ![Tailwind](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=flat&logo=tailwind-css&logoColor=white) | ![Blade](https://img.shields.io/badge/Blade_Templates-FF2D20?style=flat&logo=laravel&logoColor=white) |                                                                                             | ![NPM](https://img.shields.io/badge/NPM-CB3837?style=flat&logo=npm&logoColor=white)                |

---

## 📦 Instalasi

### Prerequisites

-   PHP >= 8.2
-   Composer
-   MySQL/MariaDB
-   Node.js & NPM (untuk Vite)

### Step 1: Clone Repository

```bash
git clone https://github.com/mriya23/yoghurt-sehati.git
cd yoghurt-sehati
```

### Step 2: Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install NPM dependencies
npm install
```

### Step 3: Environment Setup

```bash
# Copy .env file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 4: Database Configuration

Edit file `.env` dan sesuaikan dengan database Anda:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=yoghurt_db
DB_USERNAME=root
DB_PASSWORD=
```

### Step 5: Database Migration

```bash
# Run migrations
php artisan migrate

# Seed data (optional)
php artisan db:seed
```

### Step 6: Build Assets

```bash
# Development
npm run dev

# Production
npm run build
```

### Step 7: Run Application

```bash
# Run local server
php artisan serve
```

Buka browser: `http://localhost:8000`

---

## 🗂️ Struktur Database

### Tabel: `products`

| Column      | Type    | Description               |
| ----------- | ------- | ------------------------- |
| id          | BIGINT  | Primary Key               |
| name        | VARCHAR | Nama produk               |
| slug        | VARCHAR | URL-friendly name         |
| category_id | BIGINT  | Foreign Key ke categories |
| image       | VARCHAR | Path gambar produk        |
| price       | DECIMAL | Harga produk              |
| stock       | INTEGER | Stok tersedia             |
| description | TEXT    | Deskripsi produk          |

### Tabel: `inquiries` (Pesanan)

| Column     | Type    | Description             |
| ---------- | ------- | ----------------------- |
| id         | BIGINT  | Primary Key             |
| product_id | BIGINT  | Foreign Key ke products |
| name       | VARCHAR | Nama pemesan            |
| phone      | VARCHAR | Nomor telepon           |
| address    | VARCHAR | Alamat pengiriman       |
| qty        | INTEGER | Jumlah pesanan          |
| message    | TEXT    | Catatan (flavor, dll)   |
| status     | ENUM    | unpaid/paid             |

---

## 👤 Admin Access

**URL:** `/admin/login`

**Default Credentials:**

-   Email: `admin@yoghurtsehati.com`
-   Password: `password123`

⚠️ **PENTING:** Ganti password default setelah instalasi!

---

## 📸 Screenshots

### Homepage

![Homepage](https://via.placeholder.com/800x400?text=Homepage+Screenshot)

### Detail Produk

![Product Detail](https://via.placeholder.com/800x400?text=Product+Detail+Screenshot)

### Admin Dashboard

![Admin Dashboard](https://via.placeholder.com/800x400?text=Admin+Dashboard+Screenshot)

---

## 🚀 Deployment

Website ini di-deploy di **Rumahweb** dengan konfigurasi:

-   **Hosting:** Shared Hosting
-   **PHP Version:** 8.2
-   **SSL:** Let's Encrypt (HTTPS)
-   **Domain:** yoghurtsehatipwt.web.id

### File Structure di Hosting:

```
/home/yogc8563/
├── laravel_yoghurt/        # Main Laravel files
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   └── ...
└── public_html/            # Document root
    ├── index.php           # Points to laravel_yoghurt/public
    └── .htaccess
```

---

## 🤝 Kontribusi

Kontribusi sangat diterima! Silakan:

1. Fork repository ini
2. Buat branch baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

---

## 📝 License

Project ini dibuat untuk keperluan **pameran/demo**.

---

## 📞 Kontak

**Developer:** Mriya  
**GitHub:** [@mriya23](https://github.com/mriya23)  
**Website:** [yoghurtsehatipwt.web.id](https://yoghurtsehatipwt.web.id)

---

## 🙏 Acknowledgments

-   [Laravel](https://laravel.com) - Web Framework
-   [Tailwind CSS](https://tailwindcss.com) - CSS Framework
-   [Rumahweb](https://rumahweb.com) - Hosting Provider
-   [Font Awesome](https://fontawesome.com) - Icons

---

<div align="center">
  
**⭐ Jangan lupa beri star jika project ini bermanfaat! ⭐**

Made with ❤️ by Mriya

</div>
