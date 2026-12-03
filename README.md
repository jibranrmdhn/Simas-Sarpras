# SIMAS - Sistem Informasi Sarana & Prasarana Kampus
### Fullstack Web Application: PHP Native (PDO) + SQLite + Tailwind CSS + JavaScript + RBAC

Aplikasi manajemen sarana dan prasarana kampus dengan **REST API PHP Native**, halaman **PHP + Tailwind CSS + Vanilla JavaScript**, database **SQLite**, serta pemisahan hak akses **4 Role (RBAC)**.

> Catatan: folder `app/`, `routes/`, `resources/views/`, `database/migrations/`, `artisan`, dan `composer.json` adalah **scaffold Laravel yang tidak dipakai** oleh aplikasi ini. Aplikasi berjalan dengan PHP native melalui `router.php` + `backend-php/`.

---

## 📂 1. Arsitektur & Struktur Folder

```text
├── pages/                    # Halaman frontend (PHP)
│   ├── login.php             # Login, registrasi & ACC akun
│   ├── index.php             # Dashboard (adaptif per role)
│   ├── aset.php              # Inventaris aset
│   ├── gedung.php            # Gedung & ruangan
│   ├── peminjaman.php        # Peminjaman & pengembalian
│   ├── antrean.php           # Antrean persetujuan
│   ├── tiket.php             # Pemeliharaan (Kanban)
│   ├── mutasi.php            # Mutasi aset
│   ├── stock.php             # Stock opname
│   ├── laporan.php           # Laporan & audit trail
│   ├── pengguna.php          # Kelola akun & ACC pendaftaran
│   └── ...                   # Halaman pendukung lainnya
├── js/                       # Logika frontend & RBAC client
│   ├── auth.js               # Sesi login & akun demo
│   ├── rbac.js               # Permission & proteksi halaman
│   ├── api.js                # Client REST API
│   ├── navigation.js         # Sidebar & tema
│   └── ...                   # Modul per halaman
├── css/                      # Stylesheet tambahan
├── backend-php/              # REST API PHP Native (dipakai saat ini)
│   ├── routes.php            # Seluruh endpoint /api/...
│   ├── db.php                # Koneksi PDO SQLite & seeding
│   └── helpers.php           # Helper JSON, CORS & log aktivitas
├── backend/                  # Alternatif backend Node.js Express
│   ├── server.js
│   └── db.js
├── data/
│   └── simas.db              # Database SQLite (dibuat otomatis)
├── assets/                   # Gambar aset & avatar
├── router.php                # Entry point PHP built-in server
├── index.php                 # Entry point untuk Apache/XAMPP
└── package.json              # Script Node (opsional)
```

**Alur aplikasi:**

```text
Browser (URL bersih: /login, /dashboard, /peminjaman, ...)
        ↓ fetch /api/...
PHP Native (router.php → backend-php/routes.php)
        ↓ PDO
SQLite (data/simas.db)
```

> URL yang dipakai browser tidak memakai ekstensi file. Router PHP, `.htaccess`, Five Server, dan server Express memetakan URL bersih seperti `/dashboard` ke file `pages/index.php`, `/peminjaman` ke `pages/peminjaman.php`, dan seterusnya. Akses langsung ke `pages/*.php` atau URL lama `*.html` dialihkan ke clean URL.

**Session & proteksi halaman PHP:**

- `backend-php/session.php` menyimpan user login di session PHP, memeriksa role sebelum halaman dikirim, dan menyediakan endpoint bantu `/api/auth/session` serta `/api/auth/logout`.
- `partials/page-bootstrap.php` dipanggil di awal setiap halaman untuk menjalankan guard dan mengirim data user ke HTML (`window.__SIMAS_USER__`). Data ini juga disinkronkan ke `localStorage` agar modul JavaScript lama tetap bekerja.
- Logout memakai `/logout` agar session server ikut dihapus, bukan hanya session browser.
- Saat halaman dirender lewat PHP CLI (Express/Five Server), guard server dilewati dan proteksi client-side di `js/rbac.js` tetap menjadi fallback.

---

## 🔐 2. Daftar 4 Akun Role (RBAC) & Batas Wewenangnya

| Role | Username | Password | Aktor Demo | Fitur & Batas Wewenang |
| :--- | :--- | :--- | :--- | :--- |
| **1. Admin Sarpras** | `admin` | `admin123` | Bambang Irawan, S.Kom | **Kontrol Penuh (6 Menu)**: Tambah/Edit/Hapus Aset & Ruangan, Setujui Pinjaman, Kelola Tiket Kanban, dan Cetak Laporan. |
| **2. Petugas Sarpras** | `petugas` | `petugas123` | Joko Supriyanto, A.Md | **Operasional & Teknisi (6 Menu)**: Tambah & Edit kondisi fisik aset/ruangan, verifikasi barang kembali, dan kerjakan tiket perbaikan Kanban. *(Dilarang menghapus aset & tidak bisa Approve pinjaman)*. |
| **3. Pimpinan Institusi** | `pimpinan` | `pimpinan123` | Dr. Ir. Hendro Wicaksono, M.T. | **Eksekutif & Otorisasi (6 Menu)**: Memantau nilai aset & okupansi (*Read-Only*), **Menyetujui / Menolak (`Approve / Reject`)** permohonan peminjaman, dan mengesahkan laporan. |
| **4. Peminjam (Dosen/Mhs)** | `peminjam` | `peminjam123` | Budi Santoso, M.Kom | **Portal Layanan Mandiri (4 Menu)**: Dashboard khusus Peminjam, cek katalog barang & ruangan kosong, ajukan peminjaman & pengembalian. *(Menu Pemeliharaan & Laporan ditutup)*. |

---

## 🚀 3. Cara Menjalankan Aplikasi

### A. PHP Built-in Server (utama)

```bash
php -S localhost:3000 router.php
```

Atau lewat npm:

```bash
npm run dev:php
```

Buka browser: **`http://localhost:3000/login`**

### B. XAMPP / Apache

Arahkan document root ke folder project ini. `.htaccess` memetakan URL bersih ke halaman `.php` di folder `pages/`, sedangkan `index.php` mengarahkan root ke `/login` dan meneruskan request `/api/...` ke `backend-php/routes.php`.

### C. Node.js Express (alternatif)

```bash
npm install
npm run dev
```

Express merender halaman PHP lewat PHP CLI. Pastikan perintah `php` tersedia di `PATH`, atau set `PHP_BIN` ke path executable PHP (misalnya `C:\xampp\php\php.exe`). Untuk pengembangan halaman PHP yang paling lengkap, tetap gunakan PHP built-in server atau Apache.

---

## 🗄️ 4. Catatan Database

- Database SQLite berada di `data/simas.db` dan **dibuat otomatis** saat pertama kali dijalankan.
- Seed data peminjaman sengaja dinonaktifkan agar daftar peminjaman kosong saat demo/presentasi. Data baru tetap bisa dibuat lewat menu Peminjaman.
- Akun demo (admin, petugas, pimpinan, peminjam) dibuat otomatis saat seeding.
