<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alternative;
use Illuminate\Support\Facades\Validator;

class AlternativeController extends Controller
{
    public function index(Request $request)
    {
        $query = Alternative::query();

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        // Filter by Pernah Mengulang
        if ($request->has('pernah_mengulang') && $request->pernah_mengulang != '') {
            $query->where('pernah_mengulang', $request->pernah_mengulang);
        }

        $alternatives = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('alternatives.index', compact('alternatives'));
    }

    public function create()
    {
        return view('alternatives.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:150',
            'nim' => 'required|string|max:50|unique:alternatives,nim',
            'penghasilan_orangtua' => 'required|numeric|min:0',
            'jumlah_tanggungan' => 'required|integer|min:0',
            'ipk' => 'required|numeric|min:0|max:4',
            'pernah_mengulang' => 'required|in:Ya,Tidak',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Alternative::create($request->all());

        return redirect()->route('alternatives.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function show(Alternative $alternative)
    {
        return view('alternatives.show', compact('alternative'));
    }

    public function edit(Alternative $alternative)
    {
        return view('alternatives.edit', compact('alternative'));
    }

    public function update(Request $request, Alternative $alternative)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:150',
            'nim' => 'required|string|max:50|unique:alternatives,nim,' . $alternative->id,
            'penghasilan_orangtua' => 'required|numeric|min:0',
            'jumlah_tanggungan' => 'required|integer|min:0',
            'ipk' => 'required|numeric|min:0|max:4',
            'pernah_mengulang' => 'required|in:Ya,Tidak',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $alternative->update($request->all());

        return redirect()->route('alternatives.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(Alternative $alternative)
    {
        $alternative->delete();

        return redirect()->route('alternatives.index')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'csv_file' => 'required|file|mimes:csv,txt|max:10240', // Max 10MB
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        try {
            $file = $request->file('csv_file');
            $path = $file->getRealPath();
            
            // Read file and handle BOM
            $content = file_get_contents($path);
            $content = str_replace("\xEF\xBB\xBF", '', $content); // Remove UTF-8 BOM
            $lines = str_getcsv($content, "\n");
            
            if (empty($lines)) {
                throw new \Exception('File CSV kosong.');
            }
            
            // Parse header
            $header = str_getcsv(array_shift($lines));
            $header = array_map('trim', $header);
            
            // Create case-insensitive header mapping
            $headerMap = [];
            foreach ($header as $index => $col) {
                $headerMap[strtolower(str_replace([' ', '_'], '', $col))] = $index;
            }
            
            // Detect CSV format
            $hasNamaColumn = isset($headerMap['nama']);
            $hasNimColumn = isset($headerMap['nim']);
            
            // For new format (without Nama/NIM), we need IPK, Pendapatan, Jumlah_Tanggungan, Pernah_Mengulang
            $requiredForNewFormat = ['ipk', 'pendapatanorangtua', 'jumlahtanggungan', 'pernahmengulang'];
            
            // For old format (with Nama/NIM)
            $requiredForOldFormat = ['nama', 'nim', 'penghasilanorangtua', 'jumlahtanggungan', 'ipk', 'pernahmengulang'];
            
            $isNewFormat = false;
            $missingColumns = [];
            
            if (!$hasNamaColumn || !$hasNimColumn) {
                // Check if it's the new format
                $isNewFormat = true;
                foreach ($requiredForNewFormat as $required) {
                    if (!isset($headerMap[$required])) {
                        $missingColumns[] = $required;
                    }
                }
            } else {
                // Check old format
                foreach ($requiredForOldFormat as $required) {
                    if (!isset($headerMap[$required])) {
                        $missingColumns[] = $required;
                    }
                }
            }
            
            if (!empty($missingColumns)) {
                throw new \Exception("Format CSV tidak sesuai. Kolom yang dibutuhkan: " . implode(', ', $missingColumns) . ". Header yang ada: " . implode(', ', $header));
            }

            $imported = 0;
            $skipped = 0;
            $errors = [];
            $nimCounter = 1;

            foreach ($lines as $lineNumber => $line) {
                // Skip empty lines
                if (empty(trim($line))) {
                    continue;
                }
                
                $row = str_getcsv($line);
                $row = array_map('trim', $row);
                
                // Skip if not enough columns
                if (count($row) < 3) {
                    $skipped++;
                    continue;
                }

                // Map data using case-insensitive header
                try {
                    if ($isNewFormat) {
                        // New format: Generate Nama and NIM
                        $nama = 'Mahasiswa ' . str_pad($nimCounter, 4, '0', STR_PAD_LEFT);
                        $nim = 'A' . date('Y') . str_pad($nimCounter, 5, '0', STR_PAD_LEFT);
                        $nimCounter++;
                        
                        // Map columns from new format
                        $penghasilan = $row[$headerMap['pendapatanorangtua']] ?? $row[$headerMap['penghasilanorangtua']] ?? '0';
                        $tanggungan = $row[$headerMap['jumlahtanggungan']] ?? '0';
                        $ipk = $row[$headerMap['ipk']] ?? '0';
                        $mengulang = $row[$headerMap['pernahmengulang']] ?? 'Tidak';
                        
                    } else {
                        // Old format: Use provided Nama and NIM
                        $nama = $row[$headerMap['nama']] ?? '';
                        $nim = $row[$headerMap['nim']] ?? '';
                        $penghasilan = $row[$headerMap['penghasilanorangtua']] ?? '0';
                        $tanggungan = $row[$headerMap['jumlahtanggungan']] ?? '0';
                        $ipk = $row[$headerMap['ipk']] ?? '0';
                        $mengulang = $row[$headerMap['pernahmengulang']] ?? 'Tidak';
                    }
                    
                    // Skip if NIM is empty
                    if (empty($nim)) {
                        $skipped++;
                        continue;
                    }
                    
                    // Validate NIM uniqueness
                    if (Alternative::where('nim', $nim)->exists()) {
                        // For auto-generated NIM, try next number
                        if ($isNewFormat) {
                            $attempts = 0;
                            while (Alternative::where('nim', $nim)->exists() && $attempts < 100) {
                                $nim = 'A' . date('Y') . str_pad($nimCounter, 5, '0', STR_PAD_LEFT);
                                $nimCounter++;
                                $attempts++;
                            }
                            if ($attempts >= 100) {
                                $skipped++;
                                continue;
                            }
                        } else {
                            $skipped++;
                            $errors[] = "Baris " . ($lineNumber + 2) . ": NIM {$nim} sudah ada.";
                            continue;
                        }
                    }

                    // Clean and validate IPK
                    $ipk = (float) str_replace(',', '.', $ipk);
                    if ($ipk < 0 || $ipk > 4) {
                        $skipped++;
                        $errors[] = "Baris " . ($lineNumber + 2) . ": IPK tidak valid (harus 0-4): {$ipk}";
                        continue;
                    }
                    
                    // Clean penghasilan (remove dots, commas, Rp, etc)
                    $penghasilan = preg_replace('/[^0-9]/', '', $penghasilan);
                    $penghasilan = (float) ($penghasilan ?: 0);
                    $tanggungan = (int) $tanggungan;

                    // Normalize Pernah_Mengulang value
                    $mengulangLower = strtolower(trim($mengulang));
                    if (in_array($mengulangLower, ['ya', 'yes', '1', 'true', 'pernah'])) {
                        $mengulang = 'Ya';
                    } else {
                        $mengulang = 'Tidak';
                    }

                    Alternative::create([
                        'nama' => $nama,
                        'nim' => $nim,
                        'penghasilan_orangtua' => $penghasilan,
                        'jumlah_tanggungan' => $tanggungan,
                        'ipk' => $ipk,
                        'pernah_mengulang' => $mengulang,
                    ]);

                    $imported++;
                    
                } catch (\Exception $e) {
                    $skipped++;
                    $errors[] = "Baris " . ($lineNumber + 2) . ": " . $e->getMessage();
                }
            }

            $message = "Berhasil import {$imported} data mahasiswa.";
            if ($skipped > 0) {
                $message .= " {$skipped} data dilewati.";
            }
            
            if ($isNewFormat) {
                $message .= " (NIM dan Nama di-generate otomatis)";
            }

            if (!empty($errors)) {
                $errorMessage = implode('<br>', array_slice($errors, 0, 10));
                if (count($errors) > 10) {
                    $errorMessage .= '<br>... dan ' . (count($errors) - 10) . ' error lainnya.';
                }
                return redirect()->route('alternatives.index')
                    ->with('success', $message)
                    ->with('error', $errorMessage);
            }

            return redirect()->route('alternatives.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal import data: ' . $e->getMessage());
        }
    }
    
    public function downloadTemplate()
    {
        $filename = 'template_import_mahasiswa.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];
        
        $columns = [
            'Nama',
            'NIM',
            'Penghasilan_Orang_Tua',
            'Jumlah_Tanggungan',
            'IPK',
            'Pernah_Mengulang'
        ];
        
        $callback = function() use ($columns) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for Excel UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Write header
            fputcsv($file, $columns);
            
            // Write sample data
            fputcsv($file, ['Budi Santoso', 'A11202001', '2500000', '3', '3.45', 'Tidak']);
            fputcsv($file, ['Siti Nurhaliza', 'A11202002', '1500000', '5', '3.80', 'Tidak']);
            fputcsv($file, ['Ahmad Fauzi', 'A11202003', '3000000', '2', '3.20', 'Ya']);
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}

