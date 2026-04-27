# KARISMA PUA
**Karier, Administrasi & Monitoring Kinerja — Perpustakaan Universitas Airlangga**

Sistem informasi kepegawaian berbasis web untuk Perpustakaan Universitas Airlangga (UNAIR), dibangun dengan Laravel 11 + MySQL.

---

## Fitur Utama

| Modul | Deskripsi |
|---|---|
| 👤 Profil & Data Kepegawaian | Master data pegawai, riwayat jabatan/pangkat/KGB, dokumen |
| 🔔 Early Warning System (EWS) | Peringatan otomatis kenaikan jabatan, pangkat, KGB, pensiun |
| 📊 Monitoring SKP & Kinerja | Input target SKP, realisasi, bukti, angka kredit |
| 📅 Penjadwalan Pegawai | Shift pagi/siang/malam, Sabtu, Jumat, kalender |
| 🎓 Penugasan Akademik | Library class, narasumber, akreditasi, konsultasi |
| 📈 Dashboard Pimpinan | SDM, risiko, kinerja, penugasan strategis |
| 📋 Administrasi & Surat | Surat tugas, template KGB, usulan kenaikan pangkat, arsip |
| 🔒 Keamanan & Audit | Role-based access (Admin/Pimpinan/Pegawai), audit log |

---

## Persyaratan Sistem

- PHP >= 8.2
- MySQL >= 8.0
- Composer >= 2.x
- Node.js (opsional, untuk pengembangan)

---

## Instalasi

### 1. Clone / Ekstrak Project

```bash
# Jika dari ZIP:
unzip karisma-pua.zip
cd karisma-pua
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Konfigurasi Environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=karisma_pua
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Buat Database MySQL

```sql
CREATE DATABASE karisma_pua CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Jalankan Migration & Seeder

```bash
php artisan migrate --seed
```

Perintah ini akan membuat semua tabel dan mengisi data demo termasuk:
- 4 pegawai contoh dengan data lengkap
- Akun user untuk setiap role
- Data SKP, jadwal, dan penugasan contoh

### 6. Buat Storage Link

```bash
php artisan storage:link
```

### 7. Jalankan Server

```bash
php artisan serve
```

Buka browser: **http://localhost:8000**

---

## Akun Demo

| Role | Email | Password |
|---|---|---|
| Administrator | admin@lib.unair.ac.id | password |
| Pimpinan | pimpinan@lib.unair.ac.id | password |
| Pegawai | siti.rahayu@lib.unair.ac.id | password |
| Pegawai | budi.santoso@lib.unair.ac.id | password |

---

## Struktur Direktori

```
karisma-pua/
├── app/
│   ├── Http/
│   │   ├── Controllers/       # 11 controller
│   │   └── Middleware/        # RoleMiddleware
│   └── Models/                # 12 model Eloquent
├── bootstrap/
│   └── app.php                # Laravel 11 bootstrap
├── config/                    # app, auth, database, session
├── database/
│   ├── migrations/            # 4 file migration
│   └── seeders/               # DatabaseSeeder dengan data demo
├── public/
│   ├── css/app.css            # Design system (utility classes)
│   └── js/app.js              # Alpine.js + helpers
├── resources/views/
│   ├── auth/                  # Login
│   ├── layouts/               # app, sidebar, topbar, navs
│   ├── components/            # icon component
│   ├── pegawai/               # Views untuk role pegawai
│   ├── pimpinan/              # Views untuk role pimpinan
│   └── admin/                 # Views untuk role admin
└── routes/
    └── web.php                # Semua route dengan middleware role
```

---

## Role & Hak Akses

### Admin
- CRUD data pegawai lengkap (data pribadi, kepangkatan, dokumen)
- Manajemen jadwal kerja + kalender
- Manajemen penugasan akademik (library class, narasumber, dll)
- Buat & arsip surat tugas
- Template KGB & usulan kenaikan pangkat
- Manajemen user & role
- Audit log sistem
- Akses EWS

### Pimpinan
- Dashboard strategis SDM (distribusi jabatan, pendidikan, usia, golongan)
- Monitoring & persetujuan SKP seluruh pegawai
- Early Warning System (kenaikan jabatan, pangkat, KGB, pensiun, disiplin)
- Dashboard kinerja & risiko SDM
- Dashboard distribusi shift & penugasan

### Pegawai
- Lihat profil & data diri sendiri
- Input target SKP & realisasi kinerja
- Upload bukti kegiatan SKP
- Lihat jadwal kerja
- Lihat penugasan tambahan (surat tugas)

---

## Integrasi Sistem

Sistem dirancang untuk dapat diintegrasikan dengan:
- **AILIS** — https://ailis.lib.unair.ac.id/
- **Institutional Repository** — http://ir.unair.ac.id/
- **Repository UNAIR** — https://repository.unair.ac.id/

---

## Teknologi

- **Backend**: Laravel 11, PHP 8.2+
- **Database**: MySQL 8.0
- **Frontend**: Blade Templates, Alpine.js (CDN), CSS utility system
- **Auth**: Laravel Session Guard, Role Middleware

---

## Pengembangan Lebih Lanjut

Fitur yang dapat dikembangkan:
- [ ] Integrasi presensi (monitoring disiplin)
- [ ] Export laporan PDF/Excel
- [ ] Notifikasi email EWS otomatis
- [ ] REST API untuk integrasi AILIS/IR
- [ ] Mobile app (React Native / Flutter)
- [ ] Dark mode

---

© 2025 Perpustakaan Universitas Airlangga
