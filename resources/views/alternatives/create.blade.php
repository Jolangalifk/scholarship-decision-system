@extends('layouts.app')

@section('title', 'Tambah Data Mahasiswa')

@section('content')
<div class="mb-6">
    <a href="{{ route('alternatives.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-900">
        <svg class="h-5 w-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali
    </a>
    <h1 class="text-3xl font-bold text-gray-900 mt-2">Tambah Data Mahasiswa</h1>
</div>

<div class="bg-white shadow rounded-lg p-6 max-w-2xl">
    <form action="{{ route('alternatives.store') }}" method="POST">
        @csrf
        
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap *</label>
                <input type="text" name="nama" value="{{ old('nama') }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('nama') border-red-500 @enderror">
                @error('nama')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">NIM *</label>
                <input type="text" name="nim" value="{{ old('nim') }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('nim') border-red-500 @enderror">
                @error('nim')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Penghasilan Orang Tua (Rp) *</label>
                <input type="number" name="penghasilan_orangtua" value="{{ old('penghasilan_orangtua') }}" required min="0" step="1" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('penghasilan_orangtua') border-red-500 @enderror">
                @error('penghasilan_orangtua')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Contoh: 2500000</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Tanggungan Keluarga *</label>
                <input type="number" name="jumlah_tanggungan" value="{{ old('jumlah_tanggungan') }}" required min="0" step="1" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('jumlah_tanggungan') border-red-500 @enderror">
                @error('jumlah_tanggungan')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">IPK (Indeks Prestasi Kumulatif) *</label>
                <input type="number" name="ipk" value="{{ old('ipk') }}" required min="0" max="4" step="0.01" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('ipk') border-red-500 @enderror">
                @error('ipk')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Skala 0.00 - 4.00</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Pernah Mengulang Mata Kuliah *</label>
                <select name="pernah_mengulang" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('pernah_mengulang') border-red-500 @enderror">
                    <option value="">-- Pilih --</option>
                    <option value="Ya" {{ old('pernah_mengulang') == 'Ya' ? 'selected' : '' }}>Ya</option>
                    <option value="Tidak" {{ old('pernah_mengulang') == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                </select>
                @error('pernah_mengulang')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('alternatives.index') }}" class="inline-flex items-center bg-gray-300 hover:bg-gray-400 text-gray-700 px-6 py-2 rounded-md transition duration-150">
                <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                Batal
            </a>
            <button type="submit" class="inline-flex items-center bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-md transition duration-150">
                <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
