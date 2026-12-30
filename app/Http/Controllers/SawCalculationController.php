<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SawCalculationService;
use App\Models\Alternative;
use App\Models\Criteria;
use App\Models\SawResult;

class SawCalculationController extends Controller
{
    protected $sawService;

    public function __construct(SawCalculationService $sawService)
    {
        $this->sawService = $sawService;
    }

    public function index()
    {
        $alternatives = Alternative::all();
        $criteria = Criteria::orderBy('code')->get();
        
        // Get latest calculation results if available
        $hasResults = SawResult::exists();
        
        // Get latest calculation timestamp as Carbon instance
        $latestCalculation = null;
        if ($hasResults) {
            $latestResult = SawResult::orderBy('calculated_at', 'desc')->first();
            $latestCalculation = $latestResult ? $latestResult->calculated_at : null;
        }
        
        // Get calculation data if exists
        $results = null;
        if ($hasResults) {
            $results = SawResult::with(['alternative', 'details.criteria'])
                ->orderBy('rank', 'asc')
                ->get();
        }

        return view('saw.index', compact('alternatives', 'criteria', 'hasResults', 'latestCalculation', 'results'));
    }

    public function calculate(Request $request)
    {
        try {
            // Check if there are alternatives
            if (Alternative::count() == 0) {
                return redirect()->back()
                    ->with('error', 'Tidak ada data mahasiswa. Tambahkan data mahasiswa terlebih dahulu.');
            }

            // Check if there are criteria
            if (Criteria::count() == 0) {
                return redirect()->back()
                    ->with('error', 'Tidak ada kriteria. Jalankan seeder kriteria terlebih dahulu.');
            }

            // Clear previous results if requested
            if ($request->has('clear_previous')) {
                $this->sawService->clearResults();
            }

            // Perform SAW calculation
            $calculationResults = $this->sawService->calculate();

            return redirect()->route('saw.index')
                ->with('success', 'Perhitungan SAW berhasil dilakukan untuk ' . Alternative::count() . ' mahasiswa.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal melakukan perhitungan: ' . $e->getMessage());
        }
    }

    public function clear(Request $request)
    {
        try {
            $this->sawService->clearResults();

            return redirect()->route('saw.index')
                ->with('success', 'Semua hasil perhitungan berhasil dihapus.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus hasil perhitungan: ' . $e->getMessage());
        }
    }
}
