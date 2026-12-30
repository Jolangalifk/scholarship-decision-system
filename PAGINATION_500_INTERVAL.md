# Custom Pagination - 500 Interval

## Overview
Pagination custom yang menampilkan nomor halaman dalam interval 500 (kelipatan 500) untuk memudahkan navigasi data yang banyak.

## Logika Pagination

### Algoritma
```php
// 1. Interval = 500
$interval = 500;

// 2. Generate page numbers
$pageNumbers = [1]; // Selalu tampilkan halaman 1

// 3. Tambah kelipatan 500 (500, 1000, 1500, ...)
for ($i = $interval; $i < $lastPage; $i += $interval) {
    $pageNumbers[] = $i;
}

// 4. Selalu tampilkan halaman terakhir
if (!in_array($lastPage, $pageNumbers)) {
    $pageNumbers[] = $lastPage;
}

// 5. Tambahkan current page dan halaman sekitarnya
if (!in_array($currentPage, $pageNumbers)) {
    $pageNumbers[] = $currentPage;
    $pageNumbers[] = $currentPage - 1; // nearby
    $pageNumbers[] = $currentPage + 1; // nearby
}

// 6. Sort dan hapus duplikat
$pageNumbers = array_unique($pageNumbers);
sort($pageNumbers);
```

## Contoh Output

### Contoh 1: Total 2003 halaman, Current page 1
```
Showing 1 to 15 of 30045 results

[ ← ] [1] ... [500] ... [1000] ... [1500] ... [2000] ... [2003] [ → ]
       ^^^
   Current Page
```

### Contoh 2: Total 2003 halaman, Current page 750
```
Showing 11236 to 11250 of 30045 results

[ ← ] [1] ... [500] ... [749] [750] [751] ... [1000] ... [1500] ... [2000] ... [2003] [ → ]
                              ^^^
                         Current Page
```

### Contoh 3: Total 2003 halaman, Current page 1500
```
Showing 22486 to 22500 of 30045 results

[ ← ] [1] ... [500] ... [1000] ... [1499] [1500] [1501] ... [2000] ... [2003] [ → ]
                                           ^^^
                                      Current Page
```

### Contoh 4: Total 150 halaman, Current page 75
```
Showing 1111 to 1125 of 2250 results

[ ← ] [1] ... [74] [75] [76] ... [150] [ → ]
                   ^^^
              Current Page
```

## Fitur Utama

### 1. **Interval 500**
- Menampilkan kelipatan 500: 1, 500, 1000, 1500, 2000, dst
- Memudahkan jump ke bagian tertentu dari data

### 2. **Always Show**
- ✅ **Halaman 1**: Selalu ditampilkan
- ✅ **Halaman Terakhir**: Selalu ditampilkan
- ✅ **Current Page**: Selalu ditampilkan dengan highlight

### 3. **Nearby Pages**
- Menampilkan halaman sebelum (current - 1)
- Menampilkan halaman sesudah (current + 1)
- Memudahkan navigasi sequential

### 4. **Dots Separator**
- "..." ditampilkan jika ada gap > 1 halaman
- Indikasi visual bahwa ada halaman yang di-skip

## Skenario Penggunaan

### Skenario A: Data Sedikit (< 500 items)
```
Total: 150 halaman
Display: [ ← ] [1] ... [74] [75] [76] ... [150] [ → ]
```
Hanya tampil halaman 1, current, nearby, dan terakhir

### Skenario B: Data Sedang (500-1000 items)
```
Total: 800 halaman
Display: [ ← ] [1] ... [500] ... [799] [800] [ → ]
```
Tampil halaman 1, 500, current, nearby, dan terakhir

### Skenario C: Data Banyak (> 1000 items)
```
Total: 2003 halaman
Display: [ ← ] [1] ... [500] ... [1000] ... [1500] ... [2000] ... [2003] [ → ]
```
Tampil kelipatan 500 secara penuh

### Skenario D: Current di kelipatan 500
```
Current: 1000
Display: [ ← ] [1] ... [500] ... [999] [1000] [1001] ... [1500] ... [2000] ... [2003] [ → ]
```
Current page sudah ada di interval, tambah nearby

## Keuntungan

### 1. **Performance**
- Tidak render semua page numbers
- Hanya render yang diperlukan
- Cepat untuk data yang sangat banyak

### 2. **User Experience**
- Clear navigation untuk data besar
- Easy jump ke bagian tertentu (500, 1000, 1500, dst)
- Tidak overwhelming dengan terlalu banyak nomor

### 3. **Visual Clean**
- Tidak berantakan dengan ratusan nomor halaman
- Fokus pada key pages
- Professional appearance

## Customization

Untuk mengubah interval, edit variabel `$interval`:

```php
// Default: 500
$interval = 500;

// Untuk interval 100:
$interval = 100;
// Output: [1] ... [100] ... [200] ... [300] ... dst

// Untuk interval 1000:
$interval = 1000;
// Output: [1] ... [1000] ... [2000] ... [3000] ... dst
```

## Edge Cases

### Edge Case 1: Total < Interval
```
Total: 100 halaman, Interval: 500
Display: [ ← ] [1] ... [49] [50] [51] ... [100] [ → ]
```
Interval tidak muncul karena tidak ada halaman 500

### Edge Case 2: Current = 1
```
Current: 1, Total: 2000
Display: [ ← ] [1] [2] ... [500] ... [1000] ... [1500] ... [2000] [ → ]
```
Tampil current + nearby (page 2)

### Edge Case 3: Current = Last
```
Current: 2003, Total: 2003
Display: [ ← ] [1] ... [500] ... [1000] ... [1500] ... [2000] ... [2002] [2003] [ → ]
```
Tampil current + nearby (page 2002)

### Edge Case 4: Current tepat di interval
```
Current: 1000, Total: 2000
Display: [ ← ] [1] ... [500] ... [999] [1000] [1001] ... [1500] ... [2000] [ → ]
```
Current page (1000) sudah ada di interval, tambah nearby

## Mobile Responsiveness

### Desktop (≥640px)
```
Showing 1 to 15 of 30045 results    [ ← ] [1] ... [500] ... [1000] ... [2003] [ → ]
```

### Mobile (<640px)
```
[ ← Previous ]                                            [ Next → ]
```
Hanya Previous/Next untuk simplicity

## Testing Examples

### Test 1: Per Page = 15, Total = 30000 items
- Total Pages: 2000
- Display: [1] ... [500] ... [1000] ... [1500] ... [2000]

### Test 2: Per Page = 15, Total = 2003 items (dari screenshot)
- Total Pages: 134
- Display: [1] ... [current] ... [134]

### Test 3: Per Page = 15, Total = 50 items
- Total Pages: 4
- Display: [1] [2] [3] [4]

## Code Location

**File**: `resources/views/vendor/pagination/tailwind.blade.php`

**Key Section**:
```php
@php
    $interval = 500; // Ubah di sini untuk custom interval
    // ... logic pagination
@endphp
```

## Benefits Summary

✅ **Clean UI** - Tidak berantakan dengan ratusan nomor
✅ **Fast Navigation** - Jump langsung ke kelipatan 500
✅ **Performance** - Hanya render yang diperlukan
✅ **User Friendly** - Clear indication of location
✅ **Scalable** - Works untuk data sangat besar (100K+ items)
✅ **Customizable** - Interval bisa diubah sesuai kebutuhan

---
**Last Updated**: 30 Desember 2026
**Version**: 1.0 (Interval 500)
**Recommended For**: Datasets > 1000 items
