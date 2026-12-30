<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Criteria;
use Illuminate\Support\Facades\Validator;

class CriteriaController extends Controller
{
    public function index()
    {
        $criteria = Criteria::orderBy('code')->get();
        
        // Calculate category totals
        $economicTotal = $criteria->where('category', 'economic')->sum('weight');
        $academicTotal = $criteria->where('category', 'academic')->sum('weight');
        $totalWeight = $criteria->sum('weight');

        return view('criteria.index', compact('criteria', 'economicTotal', 'academicTotal', 'totalWeight'));
    }

    public function create()
    {
        return view('criteria.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|max:10|unique:criteria,code',
            'name' => 'required|string|max:100',
            'weight' => 'required|numeric|min:0|max:100',
            'type' => 'required|in:benefit,cost',
            'category' => 'required|in:economic,academic',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Check total weight doesn't exceed 100%
        $currentTotal = Criteria::sum('weight');
        if ($currentTotal + $request->weight > 100) {
            return redirect()->back()
                ->with('error', 'Total bobot melebihi 100%. Sisa bobot yang tersedia: ' . (100 - $currentTotal) . '%')
                ->withInput();
        }

        Criteria::create($request->all());

        return redirect()->route('criteria.index')
            ->with('success', 'Kriteria berhasil ditambahkan.');
    }

    public function edit(Criteria $criterion)
    {
        return view('criteria.edit', compact('criterion'));
    }

    public function update(Request $request, Criteria $criterion)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|max:10|unique:criteria,code,' . $criterion->id,
            'name' => 'required|string|max:100',
            'weight' => 'required|numeric|min:0|max:100',
            'type' => 'required|in:benefit,cost',
            'category' => 'required|in:economic,academic',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Check total weight doesn't exceed 100% (excluding current criteria)
        $currentTotal = Criteria::where('id', '!=', $criterion->id)->sum('weight');
        if ($currentTotal + $request->weight > 100) {
            return redirect()->back()
                ->with('error', 'Total bobot melebihi 100%. Sisa bobot yang tersedia: ' . (100 - $currentTotal) . '%')
                ->withInput();
        }

        $criterion->update($request->all());

        return redirect()->route('criteria.index')
            ->with('success', 'Kriteria berhasil diperbarui.');
    }

    public function destroy(Criteria $criterion)
    {
        $criterion->delete();

        return redirect()->route('criteria.index')
            ->with('success', 'Kriteria berhasil dihapus.');
    }
}
