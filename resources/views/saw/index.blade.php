@extends('layouts.app')

@section('title', 'Perhitungan SAW')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Perhitungan SAW (Simple Additive Weighting)</h1>
    <p class="mt-2 text-sm text-gray-600">Proses perhitungan metode SAW untuk menentukan prioritas penerima beasiswa</p>
</div>

<!-- Process Steps Info -->
<div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
    <div class="flex">
        <div class="flex-shrink-0">
            <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
            </svg>
        </div>
        <div class="ml-3">
            <h3 class="text-sm font-medium text-blue-800">Langkah-langkah Metode SAW:</h3>
            <div class="mt-2 text-sm text-blue-700">
                <ol class="list-decimal list-inside space-y-1">
                    <li>Menentukan kriteria dan bobot (C1-C4)</li>
                    <li>Memberikan rating kecocokan setiap alternatif</li>
                    <li>Membuat matriks keputusan (X)</li>
                    <li>Melakukan normalisasi matriks (R)
                        <ul class="list-disc list-inside ml-6 mt-1">
                            <li>Benefit: r<sub>ij</sub> = x<sub>ij</sub> / max(x<sub>j</sub>)</li>
                            <li>Cost: r<sub>ij</sub> = min(x<sub>j</sub>) / x<sub>ij</sub></li>
                        </ul>
                    </li>
                    <li>Menghitung nilai preferensi: V<sub>i</sub> = Σ (w<sub>j</sub> × r<sub>ij</sub>)</li>
                    <li>Merangking alternatif berdasarkan nilai preferensi</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Data Summary -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0 bg-indigo-100 rounded-md p-3">
                <svg class="h-6 w-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Total Alternatif</p>
                <p class="text-2xl font-bold text-gray-900">{{ $alternatives->count() }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0 bg-green-100 rounded-md p-3">
                <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Total Kriteria</p>
                <p class="text-2xl font-bold text-gray-900">{{ $criteria->count() }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0 bg-yellow-100 rounded-md p-3">
                <svg class="h-6 w-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Status</p>
                <p class="text-sm font-bold {{ $hasResults ? 'text-green-600' : 'text-gray-400' }}">
                    {{ $hasResults ? 'Sudah dihitung' : 'Belum dihitung' }}
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Criteria Display -->
<div class="bg-white shadow rounded-lg p-6 mb-6">
    <h3 class="text-lg font-medium text-gray-900 mb-4">Kriteria dan Bobot</h3>
    @if($criteria->count() > 0)
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Kriteria</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bobot</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipe</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($criteria as $criterion)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $criterion->code }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $criterion->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $criterion->weight }}%</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $criterion->type == 'benefit' ? 'bg-green-100 text-green-800' : 'bg-orange-100 text-orange-800' }}">
                            {{ ucfirst($criterion->type) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ ucfirst($criterion->category) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p class="text-sm text-gray-500">Tidak ada kriteria. Jalankan seeder kriteria terlebih dahulu.</p>
    @endif
</div>

<!-- Calculation Actions -->
<div class="bg-white shadow rounded-lg p-6 mb-6">
    <h3 class="text-lg font-medium text-gray-900 mb-4">Proses Perhitungan</h3>
    
    @if($alternatives->count() == 0)
    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-4">
        <p class="text-sm text-yellow-700">
            <strong>Perhatian:</strong> Tidak ada data mahasiswa. Tambahkan data mahasiswa terlebih dahulu sebelum melakukan perhitungan.
        </p>
    </div>
    @endif

    @if($criteria->count() == 0)
    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-4">
        <p class="text-sm text-yellow-700">
            <strong>Perhatian:</strong> Tidak ada kriteria. Jalankan seeder kriteria dengan perintah:
            <code class="bg-yellow-100 px-2 py-1 rounded">php artisan db:seed --class=CriteriaSeeder</code>
        </p>
    </div>
    @endif

    <div class="flex space-x-3">
        <form action="{{ route('saw.calculate') }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-md transition duration-150 {{ $alternatives->count() == 0 || $criteria->count() == 0 ? 'opacity-50 cursor-not-allowed' : '' }}" {{ $alternatives->count() == 0 || $criteria->count() == 0 ? 'disabled' : '' }}>
                <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
                Hitung Ulang SAW
            </button>
        </form>

        @if($hasResults)
        <form action="{{ route('saw.clear') }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus semua hasil perhitungan?');">
            @csrf
            <button type="submit" class="inline-flex items-center bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-md transition duration-150">
                <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                Hapus Hasil
            </button>
        </form>
        @endif

        <a href="{{ route('ranking.index') }}" class="inline-flex items-center bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-md transition duration-150 {{ !$hasResults ? 'opacity-50 cursor-not-allowed pointer-events-none' : '' }}">
            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            Lihat Peringkat
        </a>
    </div>

    @if($latestCalculation)
    <p class="mt-4 text-sm text-gray-500">
        <strong>Perhitungan terakhir:</strong> {{ $latestCalculation->format('d M Y H:i:s') }}
    </p>
    @endif
</div>

<!-- Results Preview -->
@if($hasResults && $results)
<div class="bg-white shadow rounded-lg p-6">
    <h3 class="text-lg font-medium text-gray-900 mb-4">Preview Hasil Perhitungan (Top 10)</h3>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rank</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIM</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nilai Preferensi (V)</th>
                    @foreach($criteria as $criterion)
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ $criterion->code }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($results->take(10) as $result)
                <tr class="{{ $result->rank <= 3 ? 'bg-yellow-50' : '' }}">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center justify-center h-8 w-8 rounded-full {{ $result->rank == 1 ? 'bg-yellow-400 text-white' : ($result->rank == 2 ? 'bg-gray-300 text-gray-800' : ($result->rank == 3 ? 'bg-orange-300 text-gray-800' : 'bg-gray-100 text-gray-600')) }} font-bold text-sm">
                            {{ $result->rank }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $result->alternative->nim }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $result->alternative->nama }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-indigo-600">{{ number_format($result->preference_value, 6) }}</td>
                    @foreach($criteria as $criterion)
                        @php
                            $detail = $result->details->firstWhere('criteria_id', $criterion->id);
                        @endphp
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $detail ? number_format($detail->normalized_value, 4) : '-' }}
                        </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    @if($results->count() > 10)
    <div class="mt-4 text-center">
        <a href="{{ route('ranking.index') }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
            Lihat semua {{ $results->count() }} hasil →
        </a>
    </div>
    @endif
</div>
@endif
@endsection
