<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alternative;
use App\Models\Criteria;
use App\Models\SawResult;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistics
        $totalAlternatives = Alternative::count();
        $totalCriteria = Criteria::count();
        
        // Get latest calculation as Carbon instance
        $latestCalculation = null;
        $latestResult = SawResult::orderBy('calculated_at', 'desc')->first();
        if ($latestResult) {
            $latestCalculation = $latestResult->calculated_at;
        }
        
        $totalCalculations = SawResult::distinct('alternative_id')->count();

        // Top 10 candidates
        $topCandidates = SawResult::with('alternative')
            ->whereHas('details')
            ->orderBy('rank', 'asc')
            ->limit(10)
            ->get();

        // Category statistics (Economic vs Academic)
        $economicWeight = Criteria::where('category', 'economic')->sum('weight');
        $academicWeight = Criteria::where('category', 'academic')->sum('weight');

        // Recent calculations count - simplified
        $calculationCount = SawResult::count();

        return view('dashboard.index', compact(
            'totalAlternatives',
            'totalCriteria',
            'latestCalculation',
            'totalCalculations',
            'topCandidates',
            'economicWeight',
            'academicWeight',
            'calculationCount'
        ));
    }
}

