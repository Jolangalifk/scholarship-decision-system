@extends('layouts.app')

@section('title', 'Hasil Peringkat')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Hasil Peringkat Penerima Beasiswa</h1>
        <p class="mt-2 text-sm text-gray-600">Hasil perhitungan SAW diurutkan berdasarkan nilai preferensi tertinggi</p>
        @if($latestCalculation)
        <p class="mt-1 text-xs text-gray-500">Perhitungan terakhir: {{ $latestCalculation->format('d M Y H:i:s') }}</p>
        @endif
    </div>
    @if($results->count() > 0)
    <div class="flex space-x-3">
        <a href="{{ route('ranking.export.csv') }}" class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md transition duration-150">
            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Export CSV
        </a>
        <a href="{{ route('ranking.export.pdf') }}" target="_blank" class="inline-flex items-center bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md transition duration-150">
            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
            </svg>
            Export PDF
        </a>
    </div>
    @endif
</div>

<!-- Filter & Search -->
@if($results->count() > 0)
<div class="bg-white shadow rounded-lg p-4 mb-6">
    <form method="GET" action="{{ route('ranking.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Cari (Nama/NIM)</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari mahasiswa..." class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Rank Dari</label>
            <input type="number" name="rank_from" value="{{ request('rank_from') }}" min="1" placeholder="1" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Rank Sampai</label>
            <input type="number" name="rank_to" value="{{ request('rank_to') }}" min="1" placeholder="100" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        <div class="flex items-end space-x-2">
            <button type="submit" class="inline-flex items-center bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md transition duration-150">
                <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                Filter
            </button>
            <a href="{{ route('ranking.index') }}" class="inline-flex items-center bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-md transition duration-150">
                <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Reset
            </a>
        </div>
    </form>
</div>
@endif

<!-- Results Table -->
<div class="bg-white shadow rounded-lg overflow-hidden">
    @if($results->count() > 0)
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sticky left-0 bg-gray-50">Rank</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIM</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai Preferensi (V)</th>
                    @foreach($criteria as $criterion)
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        {{ $criterion->code }}<br>
                        <span class="text-xs font-normal">{{ $criterion->name }}</span>
                    </th>
                    @endforeach
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Detail</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($results as $result)
                <tr class="{{ $result->rank <= 3 ? 'bg-yellow-50' : ($result->rank % 2 == 0 ? 'bg-gray-50' : '') }} hover:bg-blue-50 transition">
                    <td class="px-6 py-4 whitespace-nowrap sticky left-0 {{ $result->rank <= 3 ? 'bg-yellow-50' : ($result->rank % 2 == 0 ? 'bg-gray-50' : 'bg-white') }}">
                        <span class="inline-flex items-center justify-center h-10 w-10 rounded-full {{ $result->rank == 1 ? 'bg-yellow-400 text-white' : ($result->rank == 2 ? 'bg-gray-300 text-gray-800' : ($result->rank == 3 ? 'bg-orange-300 text-gray-800' : 'bg-gray-100 text-gray-600')) }} font-bold">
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
                            @if($detail)
                                <div class="text-xs">
                                    <div><strong>Asli:</strong> {{ number_format($detail->original_value, 2) }}</div>
                                    <div><strong>Normal:</strong> {{ number_format($detail->normalized_value, 4) }}</div>
                                    <div class="text-indigo-600"><strong>Bobot:</strong> {{ number_format($detail->weighted_value, 4) }}</div>
                                </div>
                            @else
                                -
                            @endif
                        </td>
                    @endforeach
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                        <button onclick="toggleDetail({{ $result->id }})" class="inline-flex items-center text-indigo-600 hover:text-indigo-900 font-medium">
                            <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            Lihat
                        </button>
                    </td>
                </tr>
                <!-- Detail Row (Hidden by default) -->
                <tr id="detail-{{ $result->id }}" class="hidden bg-blue-50">
                    <td colspan="{{ 4 + $criteria->count() + 1 }}" class="px-6 py-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-2">Data Mahasiswa</h4>
                                <dl class="text-sm space-y-1">
                                    <div class="flex justify-between">
                                        <dt class="text-gray-600">Penghasilan Orang Tua:</dt>
                                        <dd class="font-medium">Rp {{ number_format($result->alternative->penghasilan_orangtua, 0, ',', '.') }}</dd>
                                    </div>
                                    <div class="flex justify-between">
                                        <dt class="text-gray-600">Jumlah Tanggungan:</dt>
                                        <dd class="font-medium">{{ $result->alternative->jumlah_tanggungan }} orang</dd>
                                    </div>
                                    <div class="flex justify-between">
                                        <dt class="text-gray-600">IPK:</dt>
                                        <dd class="font-medium">{{ number_format($result->alternative->ipk, 2) }}</dd>
                                    </div>
                                    <div class="flex justify-between">
                                        <dt class="text-gray-600">Pernah Mengulang:</dt>
                                        <dd class="font-medium">{{ $result->alternative->pernah_mengulang }}</dd>
                                    </div>
                                </dl>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-2">Detail Perhitungan</h4>
                                <div class="text-sm space-y-1">
                                    @foreach($result->details as $detail)
                                    <div class="bg-white p-2 rounded">
                                        <div class="font-medium text-gray-900">{{ $detail->criteria->code }} - {{ $detail->criteria->name }}</div>
                                        <div class="text-xs text-gray-600 mt-1">
                                            Nilai: {{ number_format($detail->original_value, 2) }} → 
                                            Normalisasi: {{ number_format($detail->normalized_value, 4) }} → 
                                            Bobot ({{ $detail->criteria->weight }}%): {{ number_format($detail->weighted_value, 4) }}
                                        </div>
                                    </div>
                                    @endforeach
                                    <div class="bg-indigo-100 p-2 rounded mt-2">
                                        <div class="font-bold text-indigo-900">
                                            Total Nilai Preferensi (V) = {{ number_format($result->preference_value, 6) }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
        {{ $results->links() }}
    </div>
    @else
    <div class="text-center py-12">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada hasil perhitungan</h3>
        <p class="mt-1 text-sm text-gray-500">Lakukan perhitungan SAW terlebih dahulu untuk melihat hasil peringkat.</p>
        <div class="mt-6">
            <a href="{{ route('saw.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
                Hitung SAW
            </a>
        </div>
    </div>
    @endif
</div>

<script>
function toggleDetail(id) {
    const detailRow = document.getElementById('detail-' + id);
    if (detailRow.classList.contains('hidden')) {
        detailRow.classList.remove('hidden');
    } else {
        detailRow.classList.add('hidden');
    }
}
</script>
@endsection
