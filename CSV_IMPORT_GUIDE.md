# Panduan Import Data CSV

## Format CSV yang Didukung

Sistem sekarang mendukung **2 format CSV**:

### Format 1: Format Lengkap (dengan Nama & NIM)

**Kolom yang dibutuhkan:**
- `Nama` - Nama lengkap mahasiswa
- `NIM` - Nomor Induk Mahasiswa (harus unik)
- `Penghasilan_Orang_Tua` - Penghasilan orang tua per bulan (angka)
- `Jumlah_Tanggungan` - Jumlah tanggungan keluarga (angka)
- `IPK` - Indeks Prestasi Kumulatif (0.00 - 4.00)
- `Pernah_Mengulang` - Ya atau Tidak

**Contoh:**
```csv
Nama,NIM,Penghasilan_Orang_Tua,Jumlah_Tanggungan,IPK,Pernah_Mengulang
Budi Santoso,A11202001,2500000,3,3.45,Tidak
Siti Nurhaliza,A11202002,1500000,5,3.80,Tidak
Ahmad Fauzi,A11202003,3000000,2,3.20,Ya
```

### Format 2: Format Dataset (tanpa Nama & NIM)

**Kolom yang dibutuhkan (minimal 4):**
- `IPK` - Indeks Prestasi Kumulatif
- `Pendapatan_Orang_Tua` atau `Penghasilan_Orang_Tua` - Penghasilan per bulan
- `Jumlah_Tanggungan` - Jumlah tanggungan keluarga
- `Pernah_Mengulang` - Ya/Tidak/0/1/True/False

**Kolom tambahan akan diabaikan:**
- Semester, Jurusan, Pekerjaan_Orang_Tua, Status_Tempat_Tinggal, Asal_Daerah, dll.

**Fitur Auto-Generate:**
- **Nama**: Otomatis di-generate sebagai "Mahasiswa 0001", "Mahasiswa 0002", dst.
- **NIM**: Otomatis di-generate sebagai "A[TAHUN][NOMOR]" (contoh: A202600001, A202600002)

**Contoh format dataset Anda:**
```csv
IPK,Semester,Jurusan,Pernah_Mengulang,Pendapatan_Orang_Tua,Pekerjaan_Orang_Tua,Jumlah_Tanggungan,...
3.45,5,Teknik Informatika,Tidak,2500000,Pegawai Swasta,3,...
3.80,7,Sistem Informasi,Tidak,1500000,Wiraswasta,5,...
```

Sistem akan:
1. ✅ Membaca kolom: IPK, Pendapatan_Orang_Tua, Jumlah_Tanggungan, Pernah_Mengulang
2. ✅ Mengabaikan kolom lainnya
3. ✅ Generate Nama & NIM otomatis
4. ✅ Import data ke database

## Cara Import

### Via UI:
1. Buka menu **Data Mahasiswa**
2. Klik tombol **Import CSV**
3. Klik **Download Template CSV** jika belum punya file
4. Pilih file CSV Anda
5. Klik **Import**

### Via Download Template:
1. Klik link **Download Template CSV** di modal import
2. Buka file dengan Excel/LibreOffice/Google Sheets
3. Isi data sesuai kolom yang tersedia
4. Save as CSV (UTF-8)
5. Upload file CSV

## Validasi Data

Sistem akan otomatis:
- ✅ Validasi IPK (harus 0.00 - 4.00)
- ✅ Validasi NIM unique (tidak boleh duplikat)
- ✅ Clean penghasilan (menghapus titik, koma, Rp, dll)
- ✅ Normalize "Pernah_Mengulang" (Ya/Tidak/1/0/True/False → Ya/Tidak)
- ✅ Skip baris kosong
- ✅ Skip data yang tidak valid

## Format Yang Diterima

### IPK:
- `3.45` ✅
- `3,45` ✅ (akan dikonversi ke 3.45)
- `2.0` ✅
- `4.00` ✅

### Penghasilan:
- `2500000` ✅
- `2.500.000` ✅ (akan dikonversi ke 2500000)
- `2,500,000` ✅
- `Rp 2500000` ✅
- `Rp. 2.500.000` ✅

### Pernah_Mengulang:
- `Ya` ✅
- `Tidak` ✅
- `yes` ✅ → Ya
- `no` ✅ → Tidak
- `1` ✅ → Ya
- `0` ✅ → Tidak
- `true` ✅ → Ya
- `false` ✅ → Tidak

## Tips

1. **Encoding**: Pastikan file CSV disimpan dengan encoding **UTF-8**
2. **Delimiter**: Gunakan koma (`,`) sebagai delimiter
3. **Header**: Baris pertama harus berisi nama kolom
4. **Case-insensitive**: Nama kolom tidak case-sensitive (IPK = ipk = Ipk)
5. **Spasi**: Spasi dalam nama kolom akan diabaikan (Jumlah Tanggungan = Jumlah_Tanggungan)

## Error Handling

### "Kolom tidak ditemukan"
- **Penyebab**: Format CSV tidak sesuai
- **Solusi**: 
  - Download template CSV
  - Pastikan header CSV sesuai format yang didukung
  - Check nama kolom (case-insensitive tapi harus ada)

### "NIM sudah ada"
- **Penyebab**: NIM duplikat di database
- **Solusi**: 
  - Hapus data lama atau gunakan NIM yang berbeda
  - Untuk format auto-generate, sistem akan skip otomatis

### "IPK tidak valid"
- **Penyebab**: IPK di luar range 0-4
- **Solusi**: Perbaiki nilai IPK di CSV

### "Data dilewati"
- **Penyebab**: Data tidak valid atau duplikat
- **Solusi**: Check error message untuk detail baris yang error

## Hasil Import

Setelah import, sistem akan menampilkan:
- ✅ Jumlah data yang berhasil di-import
- ⚠️ Jumlah data yang dilewati
- ❌ Error detail (max 10 baris pertama)

**Contoh:**
```
✅ Berhasil import 150 data mahasiswa. 5 data dilewati. (NIM dan Nama di-generate otomatis)

Errors:
❌ Baris 15: IPK tidak valid (harus 0-4): 5.2
❌ Baris 23: NIM A11202023 sudah ada.
```

## Contoh CSV Template

Download template lengkap dengan contoh data dari sistem atau gunakan format berikut:

**template_import_mahasiswa.csv:**
```csv
Nama,NIM,Penghasilan_Orang_Tua,Jumlah_Tanggungan,IPK,Pernah_Mengulang
Budi Santoso,A11202001,2500000,3,3.45,Tidak
Siti Nurhaliza,A11202002,1500000,5,3.80,Tidak
Ahmad Fauzi,A11202003,3000000,2,3.20,Ya
```

## Support

Jika masih mengalami kesulitan:
1. Download template CSV dari sistem
2. Isi sesuai contoh
3. Test import dengan 1-2 baris dulu
4. Jika berhasil, import semua data

---
**Last Updated**: 30 Desember 2026
**Version**: 2.0 (Smart Import)
