# Bugfix: Criteria Edit Page Error

## Masalah
Error terjadi saat mengakses halaman edit kriteria:
```
Illuminate\Routing\Exceptions\UrlGenerationException
Missing required parameter for [Route: criteria.update] [URI: criteria/{criterion}] 
[Missing parameter: criterion].
```

Dan sebelumnya:
```
ErrorException
Undefined variable $criterion
```

## Penyebab

### 1. Inkonsistensi Penamaan Variabel
Laravel Resource Routes secara otomatis men-**singularize** nama resource untuk parameter route:
- Resource: `criteria` (plural)
- Route parameter: `{criterion}` (singular - otomatis)

### 2. Ketidaksesuaian Controller dan View
**Controller** (`CriteriaController.php`):
```php
// SALAH - menggunakan plural
public function edit(Criteria $criteria)
{
    return view('criteria.edit', compact('criteria'));
}
```

**View** (`criteria/edit.blade.php`):
```php
// View mencoba mengakses $criterion (singular)
{{ $criterion->code }}
```

**Route Expectation**:
```php
// Laravel expects singular parameter
Route::resource('criteria', CriteriaController::class);
// generates: /criteria/{criterion}/edit
```

## Solusi

Mengubah semua referensi menjadi **singular** (`$criterion`) agar konsisten dengan konvensi Laravel:

### 1. Controller (`CriteriaController.php`)
```php
// BENAR ✅
public function edit(Criteria $criterion)
{
    return view('criteria.edit', compact('criterion'));
}

public function update(Request $request, Criteria $criterion)
{
    // ... validation ...
    
    $criterion->update($request->all());
    
    return redirect()->route('criteria.index')
        ->with('success', 'Kriteria berhasil diperbarui.');
}

public function destroy(Criteria $criterion)
{
    $criterion->delete();
    // ...
}
```

### 2. View (`criteria/edit.blade.php`)
Semua referensi diubah dari `$criteria` menjadi `$criterion`:

```php
// Form action
<form action="{{ route('criteria.update', $criterion) }}" method="POST">

// All inputs
<input value="{{ old('code', $criterion->code) }}">
<input value="{{ old('name', $criterion->name) }}">
<input value="{{ old('weight', $criterion->weight) }}">

// Select options
<option {{ old('type', $criterion->type) == 'benefit' ? 'selected' : '' }}>

// Display info
<dd>{{ $criterion->code }}</dd>
<dd>{{ $criterion->created_at->format('d M Y H:i') }}</dd>
```

## Konvensi Laravel Resource Routes

Ketika menggunakan `Route::resource()`, Laravel mengikuti konvensi penamaan:

| Resource Name | Route Parameter | Controller Parameter |
|---------------|----------------|---------------------|
| `alternatives` | `{alternative}` | `Alternative $alternative` |
| `criteria` | `{criterion}` | `Criteria $criterion` |
| `users` | `{user}` | `User $user` |
| `categories` | `{category}` | `Category $category` |

**Rule**: Gunakan **singular** untuk parameter di controller dan view.

## Testing

✅ Halaman edit kriteria dapat diakses
✅ Form dapat menampilkan data existing
✅ Update data berhasil
✅ Validasi berjalan dengan baik
✅ Redirect success setelah update

## Catatan Penting

Untuk resource routes, **selalu gunakan singular** untuk:
- Parameter method di controller
- Parameter variabel yang di-compact ke view
- Referensi variabel di view
- Route parameters di form action

Ini adalah best practice Laravel dan mencegah error route generation.

---
**Fixed**: 30 Desember 2026
**Files Modified**: 
- `app/Http/Controllers/CriteriaController.php`
- `resources/views/criteria/edit.blade.php`
