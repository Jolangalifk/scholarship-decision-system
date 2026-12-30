<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SawResult;
use App\Models\Criteria;
use Illuminate\Support\Facades\Response;

class RankingController extends Controller
{
    public function index(Request $request)
    {
        $query = SawResult::with(['alternative', 'details.criteria']);

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('alternative', function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        // Filter by rank range
        if ($request->has('rank_from') && $request->rank_from != '') {
            $query->where('rank', '>=', $request->rank_from);
        }
        if ($request->has('rank_to') && $request->rank_to != '') {
            $query->where('rank', '<=', $request->rank_to);
        }

        $results = $query->orderBy('rank', 'asc')->paginate(20);
        $criteria = Criteria::orderBy('code')->get();
        
        // Get latest calculation as Carbon instance
        $latestCalculation = null;
        $latestResult = SawResult::orderBy('calculated_at', 'desc')->first();
        if ($latestResult) {
            $latestCalculation = $latestResult->calculated_at;
        }

        return view('ranking.index', compact('results', 'criteria', 'latestCalculation'));
    }

    public function exportCsv()
    {
        $results = SawResult::with(['alternative', 'details.criteria'])
            ->orderBy('rank', 'asc')
            ->get();

        $criteria = Criteria::orderBy('code')->get();

        $filename = 'ranking-beasiswa-' . date('Y-m-d-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($results, $criteria) {
            $file = fopen('php://output', 'w');

            // Header row
            $header = ['Rank', 'NIM', 'Nama', 'Nilai Preferensi'];
            foreach ($criteria as $criterion) {
                $header[] = $criterion->code . ' (' . $criterion->name . ')';
                $header[] = $criterion->code . ' Normalized';
            }
            fputcsv($file, $header);

            // Data rows
            foreach ($results as $result) {
                $row = [
                    $result->rank,
                    $result->alternative->nim,
                    $result->alternative->nama,
                    $result->preference_value,
                ];

                foreach ($criteria as $criterion) {
                    $detail = $result->details->firstWhere('criteria_id', $criterion->id);
                    if ($detail) {
                        $row[] = $detail->original_value;
                        $row[] = $detail->normalized_value;
                    } else {
                        $row[] = '-';
                        $row[] = '-';
                    }
                }

                fputcsv($file, $row);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function exportPdf()
    {
        // For PDF export, we'll create a simple HTML view that can be printed as PDF
        $results = SawResult::with(['alternative', 'details.criteria'])
            ->orderBy('rank', 'asc')
            ->get();

        $criteria = Criteria::orderBy('code')->get();
        
        // Get latest calculation as Carbon instance
        $latestCalculation = null;
        $latestResult = SawResult::orderBy('calculated_at', 'desc')->first();
        if ($latestResult) {
            $latestCalculation = $latestResult->calculated_at;
        }

        return view('ranking.pdf', compact('results', 'criteria', 'latestCalculation'));
    }
}
