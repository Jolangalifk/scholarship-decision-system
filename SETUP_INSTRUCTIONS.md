# 🚀 Instruksi Setup Aplikasi SPK Beasiswa

## Langkah-langkah Lengkap

### ✅ Sudah Selesai:
- [x] Install Composer dependencies
- [x] Install NPM dependencies  
- [x] Generate application key
- [x] Konfigurasi database di `.env`
- [x] Build assets (Tailwind CSS + Vite)
- [x] Buat migrations
- [x] Buat models & controllers
- [x] Buat views dengan Tailwind CSS
- [x] Import CSV sample data

### 🔄 Yang Perlu Dilakukan:

#### 1. Jalankan MySQL Server

Pastikan MySQL Server berjalan di komputer Anda:

**Jika menggunakan XAMPP/Laragon:**
- Buka Control Panel
- Start MySQL service

**Jika menggunakan MySQL standalone:**
```bash
# Cek status MySQL
net start | findstr MySQL
```

#### 2. Buat Database

Buka MySQL client atau phpMyAdmin, lalu jalankan:

```sql
CREATE DATABASE spk_beasiswa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

**Atau via command line:**
```bash
mysql -u root -p -e "CREATE DATABASE spk_beasiswa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

#### 3. Jalankan Migrasi Database

```bash
php artisan migrate
```

Ini akan membuat tabel:
- `alternatives` - Data mahasiswa kandidat
- `criteria` - Kriteria penilaian
- `saw_results` - Hasil perhitungan SAW
- `saw_details` - Detail perhitungan per kriteria

#### 4. Seed Data Kriteria

```bash
php artisan db:seed --class=CriteriaSeeder
```

Ini akan membuat 4 kriteria standar:
- C1: Penghasilan Orang Tua (35%, Cost, Ekonomi)
- C2: Jumlah Tanggungan (25%, Benefit, Ekonomi)
- C3: IPK (30%, Benefit, Akademik)
- C4: Riwayat Mengulang (10%, Cost, Akademik)

#### 5. Jalankan Development Server

```bash
php artisan serve
```

Aplikasi akan berjalan di: **http://localhost:8000** atau **http://127.0.0.1:8000**

### 📊 Test Aplikasi

#### A. Import Data Sample

1. Buka: `http://localhost:8000/alternatives`
2. Klik tombol "📁 Import CSV"
3. Upload file: `dataset-kelayakan-beasiswa-sample.csv` (ada di root project)
4. Klik "Import"
5. Sistem akan import 15 data mahasiswa sample

#### B. Lakukan Perhitungan SAW

1. Buka: `http://localhost:8000/saw`
2. Klik tombol "🧮 Hitung Ulang SAW"
3. Sistem akan:
   - Membuat matriks keputusan
   - Melakukan normalisasi
   - Menghitung nilai preferensi
   - Membuat ranking

#### C. Lihat Hasil Peringkat

1. Buka: `http://localhost:8000/ranking`
2. Lihat ranking lengkap dengan detail perhitungan
3. Test fitur:
   - 🔍 Search mahasiswa
   - 📥 Export ke CSV
   - 📄 Export ke PDF (print)

### 🧪 Verifikasi

Cek apakah semua fitur berjalan:

- ✅ Dashboard menampilkan statistik
- ✅ Data mahasiswa bisa di-CRUD
- ✅ Import CSV berhasil
- ✅ Kriteria menampilkan 4 kriteria dengan total 100%
- ✅ Perhitungan SAW berhasil tanpa error
- ✅ Ranking menampilkan hasil dengan benar
- ✅ Export CSV download file
- ✅ Export PDF membuka halaman print

### 🐛 Troubleshooting

#### Error: "SQLSTATE[HY000] [2002] No connection could be made"

**Solusi:**
1. Pastikan MySQL berjalan
2. Cek `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=spk_beasiswa
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Test koneksi: `php artisan migrate:status`

#### Error: "Base table or view not found"

**Solusi:**
```bash
php artisan migrate:fresh
php artisan db:seed --class=CriteriaSeeder
```

#### Error: "Mix manifest not found" atau CSS tidak load

**Solusi:**
```bash
npm run build
php artisan optimize:clear
```

#### Port 8000 sudah digunakan

**Solusi:**
```bash
# Gunakan port lain
php artisan serve --port=8001
```

### 📱 Akses Menu

Setelah setup berhasil, akses menu berikut:

1. **Dashboard**: `http://localhost:8000/dashboard`
2. **Data Mahasiswa**: `http://localhost:8000/alternatives`
3. **Kriteria & Bobot**: `http://localhost:8000/criteria`
4. **Perhitungan SAW**: `http://localhost:8000/saw`
5. **Hasil Peringkat**: `http://localhost:8000/ranking`

### 🎯 Quick Start (Semua Command)

```bash
# 1. Pastikan di directory project
cd "d:\UDINUS\MATA KULIAH\SEMESTER 5\sistem_pengambilan_keputusan\app-SPK\spk-beasiswa"

# 2. Buat database (jalankan di MySQL)
# CREATE DATABASE spk_beasiswa;

# 3. Migrasi database
php artisan migrate

# 4. Seed kriteria
php artisan db:seed --class=CriteriaSeeder

# 5. Jalankan server
php artisan serve

# 6. Akses di browser: http://localhost:8000
```

### 📧 Support

Jika ada masalah, cek:
1. `storage/logs/laravel.log` untuk error log
2. Browser console untuk JavaScript errors
3. Database dengan: `php artisan migrate:status`

---

**Selamat Menggunakan SPK Beasiswa! 🎓**
