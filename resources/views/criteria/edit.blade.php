@extends('layouts.app')

@section('title', 'Edit Kriteria')

@section('content')
<div class="mb-6">
    <div class="flex items-center space-x-2 text-sm text-gray-600 mb-4">
        <a href="{{ route('criteria.index') }}" class="hover:text-indigo-600">Kriteria</a>
        <svg width="12" height="12" style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
        <span class="text-gray-900">Edit Kriteria</span>
    </div>
    <h1 class="text-3xl font-bold text-gray-900">Edit Kriteria: {{ $criterion->code }}</h1>
    <p class="mt-2 text-sm text-gray-600">Ubah informasi kriteria penilaian</p>
</div>

<div class="bg-white shadow rounded-lg">
    <div class="p-6">
        <form action="{{ route('criteria.update', $criterion) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Code -->
            <div class="mb-4">
                <label for="code" class="block text-sm font-medium text-gray-700 mb-2">
                    Kode Kriteria <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    name="code" 
                    id="code" 
                    value="{{ old('code', $criterion->code) }}"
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
                    value="{{ old('name', $criterion->name) }}"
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
                    value="{{ old('weight', $criterion->weight) }}"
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
                    <option value="benefit" {{ old('type', $criterion->type) == 'benefit' ? 'selected' : '' }}>Benefit (Semakin tinggi semakin baik)</option>
                    <option value="cost" {{ old('type', $criterion->type) == 'cost' ? 'selected' : '' }}>Cost (Semakin rendah semakin baik)</option>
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
                    <option value="economic" {{ old('category', $criterion->category) == 'economic' ? 'selected' : '' }}>Economic (Ekonomi)</option>
                    <option value="academic" {{ old('category', $criterion->category) == 'academic' ? 'selected' : '' }}>Academic (Akademik)</option>
                </select>
                @error('category')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <div class="mt-2 text-sm text-gray-600 space-y-1">
                    <p><strong>Economic:</strong> Penghasilan, Tanggungan, Jarak Tempat Tinggal</p>
                    <p><strong>Academic:</strong> IPK, Riwayat Mengulang, Prestasi</p>
                </div>
            </div>

            <!-- Warning Box -->
            <div class="mb-6 bg-yellow-50 border-l-4 border-yellow-400 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-yellow-800">Peringatan:</h3>
                        <div class="mt-2 text-sm text-yellow-700">
                            <ul class="list-disc list-inside space-y-1">
                                <li>Mengubah <strong>bobot</strong> kriteria akan mengubah hasil perhitungan ranking</li>
                                <li>Mengubah <strong>tipe</strong> (benefit/cost) akan mempengaruhi normalisasi data</li>
                                <li>Setelah edit, <strong>hitung ulang SAW</strong> untuk update ranking</li>
                                <li>Total bobot semua kriteria harus tetap <strong>100%</strong></li>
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Update Kriteria
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Current Criteria Info -->
<div class="mt-6 bg-gray-50 rounded-lg p-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Saat Ini</h3>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-4 rounded-lg border border-gray-200">
            <h4 class="font-medium text-gray-700 mb-3">Detail Kriteria</h4>
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <dt class="text-gray-600">Kode:</dt>
                    <dd class="font-medium text-gray-900">{{ $criterion->code }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-600">Nama:</dt>
                    <dd class="font-medium text-gray-900">{{ $criterion->name }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-600">Bobot:</dt>
                    <dd class="font-bold text-indigo-600">{{ $criterion->weight }}%</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-600">Tipe:</dt>
                    <dd>
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $criterion->type == 'benefit' ? 'bg-green-100 text-green-800' : 'bg-orange-100 text-orange-800' }}">
                            {{ ucfirst($criterion->type) }}
                        </span>
                    </dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-600">Kategori:</dt>
                    <dd>
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $criterion->category == 'economic' ? 'bg-indigo-100 text-indigo-800' : 'bg-purple-100 text-purple-800' }}">
                            {{ ucfirst($criterion->category) }}
                        </span>
                    </dd>
                </div>
            </dl>
        </div>

        <div class="bg-white p-4 rounded-lg border border-gray-200">
            <h4 class="font-medium text-gray-700 mb-3">Riwayat</h4>
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <dt class="text-gray-600">Dibuat:</dt>
                    <dd class="font-medium text-gray-900">{{ $criterion->created_at->format('d M Y H:i') }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-600">Terakhir Diubah:</dt>
                    <dd class="font-medium text-gray-900">{{ $criterion->updated_at->format('d M Y H:i') }}</dd>
                </div>
                @if($criterion->created_at != $criterion->updated_at)
                <div class="flex justify-between">
                    <dt class="text-gray-600">Diubah:</dt>
                    <dd class="font-medium text-green-600">{{ $criterion->updated_at->diffForHumans() }}</dd>
                </div>
                @endif
            </dl>
        </div>
    </div>
</div>
@endsection
