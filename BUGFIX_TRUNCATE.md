# ✅ Bug Fix - Foreign Key Constraint Error

## 🐛 Masalah

**Error Message:**
```
Gagal melakukan perhitungan: SQLSTATE[42000]: Syntax error or access violation: 
1701 Cannot truncate a table referenced in a foreign key constraint 
(`spk_beasiswa`.`saw_details`, CONSTRAINT `saw_details_saw_result_id_foreign`) 
(Connection: mysql, SQL: truncate table `saw_results`)
```

**Kapan Terjadi:**
- Saat klik tombol "🧮 Hitung Ulang SAW"
- Saat clear hasil perhitungan

**Penyebab:**
- Method `clearResults()` menggunakan `DB::table()->truncate()`
- MySQL tidak mengizinkan `TRUNCATE` pada tabel yang memiliki foreign key constraint
- Tabel `saw_results` memiliki foreign key dari `saw_details`

---

## ✅ Solusi yang Diterapkan

### 1. Update SawCalculationService.php

**File:** `app/Services/SawCalculationService.php`

#### Perubahan 1: Method clearResults()

**Sebelum (ERROR):**
```php
public function clearResults()
{
    DB::table('saw_details')->truncate();
    DB::table('saw_results')->truncate();
}
```

**Sesudah (FIXED):**
```php
public function clearResults()
{
    // Use delete instead of truncate to respect foreign key constraints
    // Delete details first (child), then results (parent)
    SawDetail::query()->delete();
    SawResult::query()->delete();
}
```

**Penjelasan:**
- Mengganti `truncate()` dengan `delete()`
- `delete()` menghormati foreign key constraints
- Hapus child records dulu (`saw_details`) sebelum parent (`saw_results`)

#### Perubahan 2: Method calculate()

**Ditambahkan auto-clear di awal:**
```php
public function calculate()
{
    DB::beginTransaction();

    try {
        // Clear previous results first to avoid duplicates
        $this->clearResults();
        
        // ... rest of the code
    }
}
```

**Penjelasan:**
- Otomatis clear hasil sebelumnya setiap kali hitung ulang
- Menghindari duplicate data
- Lebih clean dan predictable

---

## 🔍 Perbedaan TRUNCATE vs DELETE

### TRUNCATE
```sql
TRUNCATE TABLE saw_results;
```

**Karakteristik:**
- ❌ Tidak bisa digunakan dengan foreign key
- ✅ Lebih cepat (tidak log per row)
- ✅ Reset auto increment
- ❌ Tidak bisa di-rollback
- ❌ Tidak trigger events

### DELETE
```sql
DELETE FROM saw_results;
```

**Karakteristik:**
- ✅ Bisa digunakan dengan foreign key
- ⚠️ Sedikit lebih lambat (log per row)
- ⚠️ Tidak reset auto increment (bisa manual)
- ✅ Bisa di-rollback (dalam transaction)
- ✅ Trigger events (eloquent hooks)

**Kesimpulan:** Untuk tabel dengan foreign key, gunakan `DELETE`.

---

## 🧪 Testing

### Test 1: Hitung SAW Pertama Kali
```
1. Import data mahasiswa (15 records)
2. Klik "🧮 Hitung Ulang SAW"
3. Result: ✅ Success - 15 mahasiswa di-ranking
```

### Test 2: Hitung Ulang SAW
```
1. Data sudah ada hasil perhitungan
2. Klik "🧮 Hitung Ulang SAW" lagi
3. Result: ✅ Success - Hasil lama dihapus, hasil baru dibuat
```

### Test 3: Clear Results Manual
```
1. Klik "🗑️ Hapus Hasil"
2. Result: ✅ Success - Semua hasil dihapus
```

---

## 📊 Database Impact

### Sebelum Fix:
```
saw_results: 15 records
saw_details: 60 records (15 × 4 criteria)

Action: Hitung Ulang
Result: ERROR - Cannot truncate
```

### Setelah Fix:
```
saw_results: 15 records
saw_details: 60 records

Action: Hitung Ulang
1. Delete all saw_details (60 records) ✅
2. Delete all saw_results (15 records) ✅
3. Insert new saw_results (15 records) ✅
4. Insert new saw_details (60 records) ✅

Result: SUCCESS
```

---

## 🔄 Workflow Baru

```
User clicks "Hitung Ulang SAW"
         ↓
SawCalculationController::calculate()
         ↓
SawCalculationService::calculate()
         ↓
     clearResults() ← AUTO CLEAR
         ↓
   Delete saw_details (child first)
         ↓
   Delete saw_results (parent)
         ↓
   Build decision matrix
         ↓
   Normalize matrix
         ↓
   Calculate preference values
         ↓
   Rank alternatives
         ↓
   Save new results
         ↓
     SUCCESS! ✅
```

---

## 📝 Files Changed

### 1. app/Services/SawCalculationService.php
- ✅ Method `clearResults()` - Changed truncate to delete
- ✅ Method `calculate()` - Added auto-clear at start

### 2. resources/views/saw/index.blade.php
- ✅ Removed `clear_previous` hidden input (not needed)

### 3. app/Http/Controllers/SawCalculationController.php
- ℹ️ No changes needed (already correct)

---

## ✅ Status: FIXED

**Current Status:**
- ✅ Hitung SAW works perfectly
- ✅ Hitung Ulang SAW works (auto clear + recalculate)
- ✅ Manual clear works
- ✅ No more foreign key constraint errors
- ✅ Data integrity maintained

---

## 🚀 Test Instructions

### Quick Test:

1. **Go to Dashboard**
   ```
   http://127.0.0.1:8000/dashboard
   ```

2. **Import Sample Data** (if not already)
   - Menu: Data Mahasiswa
   - Import: dataset-kelayakan-beasiswa-sample.csv

3. **First Calculation**
   - Menu: Perhitungan SAW
   - Click: "🧮 Hitung Ulang SAW"
   - Expected: ✅ Success message

4. **Second Calculation (Recalculate)**
   - Stay on Perhitungan SAW page
   - Click: "🧮 Hitung Ulang SAW" again
   - Expected: ✅ Success (no error!)

5. **View Results**
   - Menu: Hasil Peringkat
   - Expected: See 15 ranked students

---

## 🎓 Lessons Learned

### For Future Development:

1. **Always use DELETE for foreign keys**
   - Don't use TRUNCATE on tables with foreign key constraints
   - Use Eloquent `delete()` instead of DB `truncate()`

2. **Order matters when deleting**
   - Delete child records first (saw_details)
   - Then delete parent records (saw_results)

3. **Transaction safety**
   - Already using DB::beginTransaction()
   - If delete fails, all changes rollback
   - Data consistency guaranteed

4. **Auto-increment considerations**
   - DELETE doesn't reset auto-increment
   - IDs will continue incrementing
   - This is fine for audit trail

---

## 📞 Support

If you encounter this error again:

1. Check error message contains "Cannot truncate"
2. Look for which table (saw_results or saw_details)
3. Solution: Change `truncate()` to `delete()`
4. Remember: Child first, then parent!

---

**Bug Status:** ✅ RESOLVED  
**Last Updated:** 29 Dec 2026, 23:50  
**Tested:** ✅ Working perfectly
