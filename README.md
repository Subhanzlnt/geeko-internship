# Geeko Internship - Laravel 12 Rewrite

Sistem Informasi Manajemen Absensi, Logbook Harian, dan Pendaftaran Magang **PT Geeko Komputer Indonesia** yang telah ditulis ulang (*refactored & modernized*) menggunakan **Laravel 12 (PHP 8.2+)**.

---

## 🚀 Keunggulan Dibandingkan Proyek Legacy (PHP Native)

| Aspek | Versi Lama (Legacy) | Versi Baru (Laravel 12) |
| :--- | :--- | :--- |
| **Celah Upload File / RCE** | Rentan bypass ekstensi pada form rekrutmen & foto | **Kebal**: Validasi ketat MIME type (`mimes:pdf`, `image`), file tersimpan aman di storage |
| **Keamanan Autentikasi** | Cookie Base64 tidak aman (`epm_decode()`), bisa dipalsukan | **Standar Industri**: Session terenkripsi, proteksi CSRF di setiap form, hashing password Bcrypt |
| **SQL Injection** | Query manual digabung string langsung | **Kebal**: Menggunakan Eloquent ORM (PDO Prepared Statements) |
| **Perhitungan Absensi & GPS** | Rentan manipulasi jam & lokasi | Validasi jarak radius gedung kantor otomatis via formula Haversine |
| **Struktur Database** | Tidak ada Foreign Key, banyak typo & redundansi | Skema relasional bersih dengan Foreign Key cascade & indexing |
| **Digital Signature** | String Base64 kanvas disimpan di tabel database | Disimpan sebagai berkas PNG di storage publik |

---

## 🛠️ Informasi Akun Uji Coba (Seeded Accounts)

| Role | Email | Password Default | Hak Akses |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@geeko.com` | `password123` | Akses penuh dashboard, data siswa, verifikasi logbook, review pendaftar magang |
| **Pembimbing** | `mentor@geeko.com` | `password123` | Monitoring kehadiran, verifikasi logbook harian, evaluasi siswa |
| **Siswa Magang** | `intern@geeko.com` | `password123` | Ambil absen masuk/pulang dengan kamera selfie + GPS, tulis logbook harian |

---

## 📁 Struktur Modul Utama

- `app/Http/Controllers/`
  - `AuthController.php`: Login aman, session regenerate, proteksi brute-force.
  - `DashboardController.php`: Tampilan dashboard berbeda otomatis sesuai role (Admin vs Intern).
  - `PresenceController.php`: Absensi selfie webcam HTML5 + validasi radius koordinat GPS.
  - `LogbookController.php`: Logbook aktivitas magang harian + Digital Canvas Signature.
  - `RecruitmentController.php`: Pendaftaran magang publik online dengan unggah PDF aman.
  - `InternController.php`: Manajemen data siswa magang (CRUD) dan penempatan shift/kantor.
- `app/Models/`: Model Eloquent berelasi (`User`, `InternProfile`, `School`, `Building`, `Shift`, `Presence`, `Logbook`, `Recruitment`, `Site`).

---

## 💻 Cara Menjalankan Aplikasi

1. **Pastikan MySQL XAMPP sudah berjalan**.
2. **Buka terminal di folder ini**:
   ```bash
   cd C:\xampp\htdocs\geeko-laravel
   ```
3. **Jalankan development server**:
   ```bash
   php artisan serve
   ```
   Buka di peramban: `http://localhost:8000` (atau lewat Apache: `http://localhost/geeko-laravel/public`).
4. **Jika ingin mengisi ulang data awal / reset**:
   ```bash
   php artisan migrate:fresh --seed
   ```
