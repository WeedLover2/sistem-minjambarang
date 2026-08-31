# Struktur Proyek E-Lending

Dokumentasi lengkap struktur folder dan file proyek **Sistem Inventaris Sekolah** berbasis Custom PHP MVC Framework.

---

## 📁 Struktur Direktori Utama

```
sistem-minjambarang/
├── app/                          # Direktori aplikasi utama (MVC)
├── config/                       # File konfigurasi global
├── .git/                         # Repository Git
├── .gitignore                    # Git ignore rules
├── composer.json                 # Composer dependencies (root)
├── composer.lock                 # Composer lock file
└── index.php                     # Entry point (opsional)
```

---

## 📂 Direktori `/app` — Inti Aplikasi

```
app/
├── .env                          # Environment variables
├── .gitignore                    # Git ignore untuk app
├── composer.json                 # Dependencies PHP
├── composer.lock                 # Lock file
├── test_dispatch.php             # File testing route dispatch
├── config/                       # Konfigurasi aplikasi
│   ├── app.php                   # Konfigurasi app (name, timezone, etc)
│   └── database.php              # Konfigurasi koneksi database
├── Controllers/                  # Kontrol aplikasi
│   ├── AuthController.php        # Login, logout, auth logic
│   ├── LandingController.php     # Controller halaman landing (publik)
│   ├── Admin/                    # Controller admin (ROLE: ADMIN)
│   │   ├── DashboardController.php        # Dashboard admin
│   │   ├── ApprovalController.php         # Approval peminjaman
│   │   ├── ProposalController.php         # Proposal usulan barang
│   │   ├── InventoryController.php        # Master data barang, kategori, jurusan
│   │   ├── OverdueController.php          # Monitoring keterlambatan & denda
│   │   └── UserController.php             # Manajemen user
│   ├── Guru/                     # Controller guru (ROLE: GURU)
│   │   ├── CatalogController.php          # Lihat katalog barang
│   │   ├── ApprovalController.php         # Approval peminjaman guru
│   │   └── ProposalController.php         # Proposal usulan barang guru
│   └── Siswa/                    # Controller siswa (ROLE: MURID)
│       ├── CatalogController.php          # Lihat katalog barang
│       ├── ApprovalController.php         # Approval peminjaman siswa
│       └── ProposalController.php         # Proposal usulan barang siswa
├── Core/                         # Framework core (MVC foundation)
│   ├── Router.php                # Route matching & dispatcher
│   ├── Controller.php            # Base controller (helper methods)
│   └── Database.php              # Singleton PDO connection
├── database/                     # Database
│   └── schema.sql                # SQL schema & initial data
├── Middleware/                   # Middleware (request interceptors)
│   ├── AuthGuard.php             # Middleware check session auth
│   └── RoleGuard.php             # Middleware check user role
├── Models/                       # Data models (business logic & queries)
│   ├── Model.php                 # Base model class
│   ├── User.php                  # User model (authentication, role)
│   ├── Item.php                  # Item model (inventory, stock)
│   ├── Category.php              # Category model (kategori barang)
│   ├── Jurusan.php               # Jurusan model (departemen sekolah)
│   ├── Borrowing.php             # Borrowing model (peminjaman & tracking)
│   ├── ItemProposal.php          # ItemProposal model (usulan barang)
│   └── Setting.php               # Setting model (app configuration storage)
├── public/                       # Public web root (server document root)
│   ├── index.php                 # Application bootstrap
│   ├── .htaccess                 # Apache rewrite rules (URL routing)
│   └── assets/                   # Static assets
│       ├── css/
│       │   ├── style.css         # Main stylesheet (app UI)
│       │   └── landing.css       # Landing page stylesheet
│       └── js/
│           └── app.js            # Main JavaScript
├── routes/                       # Route definitions
│   └── web.php                   # Route registration (GET, POST, middleware)
├── vendor/                       # Composer packages (auto-loaded)
│   ├── autoload.php              # Composer autoload bootstrap
│   ├── composer/
│   │   ├── autoload_classmap.php
│   │   ├── autoload_namespaces.php
│   │   ├── autoload_psr4.php
│   │   ├── autoload_real.php
│   │   ├── autoload_static.php
│   │   ├── ClassLoader.php
│   │   ├── installed.json
│   │   ├── installed.php
│   │   ├── InstalledVersions.php
│   │   └── LICENSE
│   └── [other packages]
└── Views/                        # View templates (HTML + PHP)
    ├── landing.php               # Landing page (publik, guest)
    ├── layouts/
    │   ├── header.php            # Header layout (navbar, branding)
    │   └── footer.php            # Footer layout
    ├── auth/
    │   └── login.php             # Login form
    ├── errors/
    │   ├── 403.php               # Error 403 (Forbidden)
    │   └── 404.php               # Error 404 (Not Found)
    ├── admin/                    # Admin templates
    │   ├── dashboard.php         # Admin dashboard stats
    │   ├── inventory.php         # Inventory list view
    │   ├── inventory-create.php  # Create item form
    │   ├── inventory-master.php  # Master data (kategori, jurusan)
    │   ├── approvals.php         # Approval peminjaman
    │   ├── proposals.php         # Proposal usulan barang
    │   ├── overdue.php           # Overdue items & fine management
    │   ├── users.php             # User management list
    │   ├── user-create.php       # Create user form
    │   └── user-edit.php         # Edit user form
    ├── guru/                     # Guru templates
    │   ├── catalog.php           # Katalog barang
    │   ├── borrow-form.php       # Borrow item form
    │   ├── my-approvals.php      # My approvals status (with fine info)
    │   └── proposals.php         # Proposal usulan barang
    └── siswa/                    # Siswa templates
        ├── catalog.php           # Katalog barang
        ├── borrow-form.php       # Borrow item form
        ├── my-approvals.php      # My approvals status (with fine info)
        └── proposals.php         # Proposal usulan barang
```

---

## 📂 Direktori `/config` — Konfigurasi Global

```
config/
├── app.php                       # Konfigurasi aplikasi (nama, timezone)
└── database.php                  # Konfigurasi database (host, user, password, dbname)
```

---

## 🔑 Poin-Poin Penting

### User Roles (Roles dalam Sistem)
- **ADMIN** — Administrator sistem (full access)
- **GURU** — Pengajar (akses ke catalog dan approval)
- **MURID** — Siswa (akses ke catalog dan approval)

### Middleware
- **AuthGuard** — Memastikan user sudah login (session valid)
- **RoleGuard** — Memastikan user memiliki role yang sesuai

### Models & Features
| Model | Fungsi |
|-------|--------|
| `User` | Authentikasi, role management |
| `Item` | Inventory barang, stock management |
| `Category` | Kategori barang |
| `Jurusan` | Departemen/jurusan sekolah |
| `Borrowing` | Peminjaman barang, tracking pengembalian, overdue |
| `ItemProposal` | Usulan penambahan barang |
| `Setting` | Konfigurasi app (e.g., fine_per_day) |

### Database Tables
- `users` — User accounts (username, password, role)
- `items` — Inventory barang (nama, stok, kategori, jurusan, lokasi)
- `categories` — Kategori barang
- `jurusan` — Daftar jurusan
- `borrowings` — Peminjaman barang (item, user, tgl peminjaman, tgl pengembalian, status, denda)
- `item_proposals` — Usulan barang baru
- `settings` — Global app settings (fine_per_day, dll)

---

## 🚀 Alur Aplikasi

1. **Entry Point:** `app/public/index.php`
   - Load Composer autoload
   - Start session
   - Dispatch route

2. **Router:** `app/Core/Router.php`
   - Match URL ke route
   - Execute middleware (AuthGuard, RoleGuard)
   - Call controller method

3. **Controller:** `app/Controllers/*Controller.php`
   - Proses logic bisnis
   - Berinteraksi dengan Models
   - Return view atau JSON

4. **Model:** `app/Models/*.php`
   - Query database
   - Business logic
   - Return data

5. **View:** `app/Views/*.php`
   - Render HTML
   - Display data
   - Form submission

---

## 📋 File-File Kunci

| File | Fungsi |
|------|--------|
| `app/public/index.php` | Application bootstrap |
| `app/routes/web.php` | Route registration |
| `app/Core/Router.php` | Route dispatcher |
| `app/Core/Database.php` | Database singleton |
| `app/Controllers/AuthController.php` | Authentication |
| `app/Models/User.php` | User logic |
| `app/Views/layouts/header.php` | Main layout header |
| `app/Views/landing.php` | Public landing page |
| `composer.json` | PHP dependencies |
| `database/schema.sql` | Database schema |

---

## 🛠 Teknologi Stack

| Komponen | Teknologi |
|----------|-----------|
| **Runtime** | PHP 8.3.33 |
| **Database** | MySQL 8.4.3 |
| **Framework** | Custom PHP MVC |
| **Autoload** | Composer PSR-4 |
| **Server** | Apache (Laragon) |
| **Frontend** | HTML5, CSS3, Vanilla JS |

---

## 📝 Catatan

- Proyek menggunakan **custom MVC framework** (bukan framework populer seperti Laravel)
- **PSR-4 Autoloading** via Composer untuk organization class
- **PDO** untuk database operations (prepared statements)
- **Session-based authentication**
- **Middleware pattern** untuk access control
- **RESTful-style routing** (meski tidak full REST, mengikuti convention)

---

**Generated:** 2026-08-31
**Project:** Sistem Inventaris Sekolah (Custom PHP MVC)
