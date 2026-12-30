@extends('layouts.app')

@section('title', 'Tambah Kriteria')

@section('content')
<div class="mb-6">
    <div class="flex items-center space-x-2 text-sm text-gray-600 mb-4">
        <a href="{{ route('criteria.index') }}" class="hover:text-indigo-600">Kriteria</a>
        <svg width="12" height="12" style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
        <span class="text-gray-900">Tambah Kriteria</span>
    </div>
    <h1 class="text-3xl font-bold text-gray-900">Tambah Kriteria Baru</h1>
    <p class="mt-2 text-sm text-gray-600">Tambahkan kriteria penilaian untuk perhitungan SAW</p>
</div>

<div class="bg-white shadow rounded-lg">
    <div class="p-6">
        <form action="{{ route('criteria.store') }}" method="POST">
            @csrf

            <!-- Code -->
            <div class="mb-4">
                <label for="code" class="block text-sm font-medium text-gray-700 mb-2">
                    Kode Kriteria <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    name="code" 
                    id="code" 
                    value="{{ old('code') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('code') border-red-500 @enderror"
                    placeholder="Contoh: C5"
                    required
                >
                @error('code')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Format: C1, C2, C3, dst.</p>
            </div>

            <!-- Name -->
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Kriteria <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    name="name" 
                    id="name" 
                    value="{{ old('name') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('name') border-red-500 @enderror"
                    placeholder="Contoh: Jarak Tempat Tinggal"
                    required
                >
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Weight -->
            <div class="mb-4">
                <label for="weight" class="block text-sm font-medium text-gray-700 mb-2">
                    Bobot (%) <span class="text-red-500">*</span>
                </label>
                <input 
                    type="number" 
                    name="weight" 
                    id="weight" 
                    value="{{ old('weight') }}"
                    min="0"
                    max="100"
                    step="0.01"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('weight') border-red-500 @enderror"
                    placeholder="Contoh: 15"
                    required
                >
                @error('weight')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Nilai 0-100. Pastikan total bobot semua kriteria = 100%</p>
            </div>

            <!-- Type -->
            <div class="mb-4">
                <label for="type" class="block text-sm font-medium text-gray-700 mb-2">
                    Tipe Kriteria <span class="text-red-500">*</span>
                </label>
                <select 
                    name="type" 
                    id="type"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('type') border-red-500 @enderror"
                    required
                >
                    <option value="">-- Pilih Tipe --</option>
                    <option value="benefit" {{ old('type') == 'benefit' ? 'selected' : '' }}>Benefit (Semakin tinggi semakin baik)</option>
                    <option value="cost" {{ old('type') == 'cost' ? 'selected' : '' }}>Cost (Semakin rendah semakin baik)</option>
                </select>
                @error('type')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <div class="mt-2 text-sm text-gray-600 space-y-1">
                    <p><strong>Benefit:</strong> IPK, Jumlah Tanggungan (nilai tinggi = lebih baik)</p>
                    <p><strong>Cost:</strong> Penghasilan, Riwayat Mengulang (nilai rendah = lebih baik)</p>
                </div>
            </div>

            <!-- Category -->
            <div class="mb-6">
                <label for="category" class="block text-sm font-medium text-gray-700 mb-2">
                    Kategori <span class="text-red-500">*</span>
                </label>
                <select 
                    name="category" 
                    id="category"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('category') border-red-500 @enderror"
                    required
                >
                    <option value="">-- Pilih Kategori --</option>
                    <option value="economic" {{ old('category') == 'economic' ? 'selected' : '' }}>Economic (Ekonomi)</option>
                    <option value="academic" {{ old('category') == 'academic' ? 'selected' : '' }}>Academic (Akademik)</option>
                </select>
                @error('category')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <div class="mt-2 text-sm text-gray-600 space-y-1">
                    <p><strong>Economic:</strong> Penghasilan, Tanggungan, Jarak Tempat Tinggal</p>
                    <p><strong>Academic:</strong> IPK, Riwayat Mengulang, Prestasi</p>
                </div>
            </div>

            <!-- Info Box -->
            <div class="mb-6 bg-blue-50 border-l-4 border-blue-400 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800">Catatan Penting:</h3>
                        <div class="mt-2 text-sm text-blue-700">
                            <ul class="list-disc list-inside space-y-1">
                                <li>Total bobot semua kriteria harus berjumlah <strong>100%</strong></li>
                                <li>Kode kriteria harus <strong>unik</strong> (tidak boleh sama)</li>
                                <li>Setelah menambah kriteria, hitung ulang SAW untuk update ranking</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end space-x-3">
                <a href="{{ route('criteria.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-gray-700 bg-white hover:bg-gray-50 transition duration-150">
                    <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Batal
                </a>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition duration-150">
                    <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Kriteria
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Guidelines Section -->
<div class="mt-6 bg-gray-50 rounded-lg p-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Panduan Pemilihan Kriteria</h3>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Benefit Examples -->
        <div class="bg-white p-4 rounded-lg border border-gray-200">
            <h4 class="font-medium text-green-700 mb-3 flex items-center">
                <span class="inline-block w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                Kriteria Benefit
            </h4>
            <ul class="space-y-2 text-sm text-gray-600">
                <li class="flex items-start">
                    <span class="text-green-500 mr-2">✓</span>
                    <span><strong>IPK:</strong> Semakin tinggi IPK, semakin layak dapat beasiswa</span>
                </li>
                <li class="flex items-start">
                    <span class="text-green-500 mr-2">✓</span>
                    <span><strong>Jumlah Tanggungan:</strong> Semakin banyak tanggungan, semakin prioritas</span>
                </li>
                <li class="flex items-start">
                    <span class="text-green-500 mr-2">✓</span>
                    <span><strong>Prestasi:</strong> Semakin banyak prestasi, semakin baik</span>
                </li>
                <li class="flex items-start">
                    <span class="text-green-500 mr-2">✓</span>
                    <span><strong>Jarak Tempat Tinggal:</strong> Semakin jauh, semakin prioritas</span>
                </li>
            </ul>
        </div>

        <!-- Cost Examples -->
        <div class="bg-white p-4 rounded-lg border border-gray-200">
            <h4 class="font-medium text-orange-700 mb-3 flex items-center">
                <span class="inline-block w-2 h-2 bg-orange-500 rounded-full mr-2"></span>
                Kriteria Cost
            </h4>
            <ul class="space-y-2 text-sm text-gray-600">
                <li class="flex items-start">
                    <span class="text-orange-500 mr-2">✓</span>
                    <span><strong>Penghasilan Orang Tua:</strong> Semakin rendah, semakin layak</span>
                </li>
                <li class="flex items-start">
                    <span class="text-orange-500 mr-2">✓</span>
                    <span><strong>Riwayat Mengulang:</strong> Tidak mengulang lebih baik dari mengulang</span>
                </li>
                <li class="flex items-start">
                    <span class="text-orange-500 mr-2">✓</span>
                    <span><strong>Jumlah Pelanggaran:</strong> Semakin sedikit, semakin baik</span>
                </li>
                <li class="flex items-start">
                    <span class="text-orange-500 mr-2">✓</span>
                    <span><strong>Lama Studi:</strong> Semakin singkat, semakin baik</span>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection
