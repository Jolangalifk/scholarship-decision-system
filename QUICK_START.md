# ⚡ Quick Start Guide - SPK Beasiswa

## ✅ Status Setup Anda Saat Ini

Berdasarkan langkah yang sudah Anda lakukan:
- [x] Database `spk_beasiswa` sudah dibuat
- [x] Laragon server sudah aktif
- [x] Migration sudah dijalankan (`php artisan migrate`)
- [x] Seeder kriteria sudah berhasil (`php artisan db:seed --class=CriteriaSeeder`)
- [x] 4 kriteria sudah tersimpan di database
- [x] Error dashboard sudah diperbaiki
- [x] Server Laravel sudah running di `http://127.0.0.1:8000`

## 🎉 Aplikasi Siap Digunakan!

### 1️⃣ Akses Aplikasi

Buka browser dan kunjungi:
```
http://127.0.0.1:8000
atau
http://localhost:8000
```

### 2️⃣ Langkah Pertama - Import Data Sample

**A. Buka Menu "Data Mahasiswa"**
```
http://127.0.0.1:8000/alternatives
```

**B. Import CSV Sample**
1. Klik tombol **"📁 Import CSV"**
2. Upload file: `dataset-kelayakan-beasiswa-sample.csv` (ada di root project)
3. Klik **"Import"**
4. Sistem akan import **15 mahasiswa** sample

### 3️⃣ Verifikasi Kriteria

**Buka Menu "Kriteria & Bobot"**
```
http://127.0.0.1:8000/criteria
```

Pastikan melihat 4 kriteria:
- ✅ C1: Penghasilan Orang Tua (35%, Cost, Ekonomi)
- ✅ C2: Jumlah Tanggungan (25%, Benefit, Ekonomi)
- ✅ C3: IPK (30%, Benefit, Akademik)
- ✅ C4: Riwayat Mengulang (10%, Cost, Akademik)
- ✅ **Total: 100%** ✓

### 4️⃣ Hitung SAW

**Buka Menu "Perhitungan SAW"**
```
http://127.0.0.1:8000/saw
```

1. Klik tombol **"🧮 Hitung Ulang SAW"**
2. Tunggu proses selesai (akan muncul notifikasi sukses)
3. Sistem akan:
   - Membuat matriks keputusan (X)
   - Melakukan normalisasi (R)
   - Menghitung nilai preferensi (V)
   - Membuat ranking

### 5️⃣ Lihat Hasil Peringkat

**Buka Menu "Hasil Peringkat"**
```
http://127.0.0.1:8000/ranking
```

Anda akan melihat:
- 🏆 Ranking lengkap semua mahasiswa
- 📊 Detail perhitungan per kriteria
- 🔍 Fitur search & filter
- 📥 Export ke CSV
- 📄 Export ke PDF (print)

---

## 🎯 Menu yang Tersedia

| Menu | URL | Fungsi |
|------|-----|--------|
| Dashboard | `/dashboard` | Statistik & ringkasan |
| Data Mahasiswa | `/alternatives` | CRUD & import data |
| Kriteria & Bobot | `/criteria` | Kelola kriteria |
| Perhitungan SAW | `/saw` | Proses perhitungan |
| Hasil Peringkat | `/ranking` | Lihat ranking & export |

---

## 🧪 Test Semua Fitur

### ✓ Dashboard
- [x] Lihat total mahasiswa
- [x] Lihat total kriteria
- [x] Lihat distribusi bobot
- [x] Lihat top 10 kandidat

### ✓ Data Mahasiswa
- [x] Import CSV sample
- [x] Tambah mahasiswa manual
- [x] Edit data mahasiswa
- [x] Hapus data mahasiswa
- [x] Search mahasiswa
- [x] Filter berdasarkan status mengulang

### ✓ Kriteria
- [x] Lihat 4 kriteria default
- [x] Verifikasi total bobot = 100%
- [x] Edit bobot (opsional)

### ✓ Perhitungan SAW
- [x] Klik "Hitung Ulang SAW"
- [x] Lihat preview top 10
- [x] Verifikasi tidak ada error

### ✓ Hasil Peringkat
- [x] Lihat ranking lengkap
- [x] Klik "Lihat" untuk detail perhitungan
- [x] Test search mahasiswa
- [x] Test filter by rank
- [x] Export ke CSV
- [x] Export ke PDF (print)

---

## 🐛 Jika Ada Masalah

### Dashboard tidak muncul / error
```bash
# Refresh cache
php artisan optimize:clear
```

### Data tidak muncul setelah import
```bash
# Cek log error
cat storage/logs/laravel.log
```

### CSS tidak tampil dengan benar
```bash
# Rebuild assets
npm run build

# Clear cache browser (Ctrl + Shift + R)
```

### Port 8000 sudah digunakan
```bash
# Stop server yang sedang berjalan (Ctrl + C)
# Gunakan port lain
php artisan serve --port=8001
```

---

## 📊 Contoh Data Sample

File CSV `dataset-kelayakan-beasiswa-sample.csv` berisi 15 mahasiswa dengan data beragam:

| No | NIM | Nama | Penghasilan | Tanggungan | IPK | Mengulang |
|----|-----|------|-------------|------------|-----|-----------|
| 1 | A11.2021.12345 | Ahmad Ridwan | Rp 2.500.000 | 5 | 3.75 | Tidak |
| 2 | A11.2021.12346 | Siti Nurhaliza | Rp 8.000.000 | 2 | 3.45 | Tidak |
| ... | ... | ... | ... | ... | ... | ... |

---

## 🎓 Kriteria Penilaian

### Kriteria (Total 100%)

| Kode | Nama | Bobot | Tipe | Kategori |
|------|------|-------|------|----------|
| **C1** | Penghasilan Orang Tua | **35%** | Cost | Ekonomi |
| **C2** | Jumlah Tanggungan | **25%** | Benefit | Ekonomi |
| **C3** | IPK | **30%** | Benefit | Akademik |
| **C4** | Riwayat Mengulang | **10%** | Cost | Akademik |

### Kategori
- **Ekonomi**: 60% (C1 + C2)
- **Akademik**: 40% (C3 + C4)

### Tipe Kriteria
- **Benefit**: Semakin tinggi semakin baik (C2: Tanggungan, C3: IPK)
- **Cost**: Semakin rendah semakin baik (C1: Penghasilan, C4: Mengulang)

---

## 🧮 Cara Kerja Metode SAW

### Langkah-langkah:

1. **Input**: Data 15 mahasiswa + 4 kriteria
2. **Matriks (X)**: Buat matriks dari nilai asli
3. **Normalisasi (R)**:
   - Benefit: r = x / max(x)
   - Cost: r = min(x) / x
4. **Preferensi (V)**: V = Σ (bobot × r)
5. **Ranking**: Urutkan dari V tertinggi

### Contoh Hasil:

```
Rank 1: Mahasiswa dengan nilai V tertinggi → Prioritas 1
Rank 2: Mahasiswa dengan nilai V kedua → Prioritas 2
...
Rank 15: Mahasiswa dengan nilai V terendah → Prioritas 15
```

---

## ✅ Checklist Penggunaan

- [ ] Import 15 data sample dari CSV
- [ ] Verifikasi kriteria total 100%
- [ ] Hitung SAW
- [ ] Lihat hasil ranking
- [ ] Test detail perhitungan
- [ ] Export CSV
- [ ] Export PDF
- [ ] Tambah data mahasiswa baru manual
- [ ] Hitung ulang dengan data baru

---

## 🎉 Selamat!

Aplikasi SPK Beasiswa sudah siap digunakan!

Jika semua langkah di atas berhasil, aplikasi sudah berfungsi 100% dan siap untuk:
- ✅ Demo
- ✅ Presentasi
- ✅ Tugas akhir
- ✅ Development lebih lanjut

---

## 📞 Support

Jika ada pertanyaan atau kendala:
1. Cek file `SETUP_INSTRUCTIONS.md` untuk panduan detail
2. Lihat `storage/logs/laravel.log` untuk error log
3. Pastikan Laragon/MySQL sudah running
4. Pastikan database `spk_beasiswa` sudah dibuat

---

**Happy Coding! 🚀**

Aplikasi dibuat dengan ❤️ menggunakan Laravel 10 + Tailwind CSS
