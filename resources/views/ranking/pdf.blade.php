<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Peringkat Beasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        h1 {
            text-align: center;
            font-size: 18px;
            margin-bottom: 5px;
        }
        h2 {
            text-align: center;
            font-size: 14px;
            font-weight: normal;
            margin-top: 0;
            margin-bottom: 20px;
        }
        .meta {
            text-align: center;
            font-size: 10px;
            color: #666;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            font-size: 11px;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr.top-3 {
            background-color: #fffbcc;
        }
        .rank {
            text-align: center;
            font-weight: bold;
        }
        .preference-value {
            font-weight: bold;
            color: #3b82f6;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        @media print {
            body {
                margin: 0;
            }
            @page {
                margin: 20mm;
            }
        }
    </style>
</head>
<body>
    <h1>HASIL PERINGKAT PENERIMA BEASISWA</h1>
    <h2>Metode Simple Additive Weighting (SAW)</h2>
    <div class="meta">
        @if($latestCalculation)
        Tanggal Perhitungan: {{ $latestCalculation->format('d M Y H:i:s') }}<br>
        @endif
        Dicetak pada: {{ date('d M Y H:i:s') }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">Rank</th>
                <th style="width: 10%;">NIM</th>
                <th style="width: 20%;">Nama</th>
                <th style="width: 10%;">Nilai Preferensi</th>
                @foreach($criteria as $criterion)
                <th style="width: {{ 55 / $criteria->count() }}%;">
                    {{ $criterion->code }}<br>
                    <span style="font-size: 9px; font-weight: normal;">{{ $criterion->name }}</span>
                </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($results as $result)
            <tr class="{{ $result->rank <= 3 ? 'top-3' : '' }}">
                <td class="rank">{{ $result->rank }}</td>
                <td>{{ $result->alternative->nim }}</td>
                <td>{{ $result->alternative->nama }}</td>
                <td class="preference-value">{{ number_format($result->preference_value, 6) }}</td>
                @foreach($criteria as $criterion)
                    @php
                        $detail = $result->details->firstWhere('criteria_id', $criterion->id);
                    @endphp
                    <td style="font-size: 10px;">
                        @if($detail)
                            {{ number_format($detail->original_value, 2) }}<br>
                            <span style="color: #666;">({{ number_format($detail->normalized_value, 4) }})</span>
                        @else
                            -
                        @endif
                    </td>
                @endforeach
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p><strong>Keterangan:</strong></p>
        <ul style="text-align: left; display: inline-block; margin: 0; padding-left: 20px;">
            @foreach($criteria as $criterion)
            <li>{{ $criterion->code }}: {{ $criterion->name }} ({{ $criterion->weight }}%, {{ ucfirst($criterion->type) }})</li>
            @endforeach
        </ul>
        <p style="margin-top: 10px;">
            <em>Data mahasiswa yang digunakan adalah data sintetis untuk simulasi.</em><br>
            Sistem Pendukung Keputusan - SPK Beasiswa &copy; {{ date('Y') }}
        </p>
    </div>

    <script>
        // Auto print on load
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
