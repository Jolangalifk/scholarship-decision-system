<?php

namespace App\Services;

use App\Models\Alternative;
use App\Models\Criteria;
use App\Models\SawResult;
use App\Models\SawDetail;
use Illuminate\Support\Facades\DB;

class SawCalculationService
{
    /**
     * Perform complete SAW calculation for all alternatives
     * 
     * @return array Results with calculation steps
     */
    public function calculate()
    {
        DB::beginTransaction();

        try {
            // Clear previous results first to avoid duplicates
            $this->clearResults();
            
            // Step 1: Get all alternatives and criteria
            $alternatives = Alternative::all();
            $criteria = Criteria::all();

            if ($alternatives->isEmpty()) {
                throw new \Exception('No alternatives found. Please add student data first.');
            }

            if ($criteria->isEmpty()) {
                throw new \Exception('No criteria found. Please run the criteria seeder.');
            }

            // Step 2: Build decision matrix (X)
            $decisionMatrix = $this->buildDecisionMatrix($alternatives, $criteria);

            // Step 3: Find min/max for each criterion
            $minMaxValues = $this->findMinMaxValues($decisionMatrix, $criteria);

            // Step 4: Normalize the decision matrix (R)
            $normalizedMatrix = $this->normalizeMatrix($decisionMatrix, $minMaxValues, $criteria);

            // Step 5: Calculate preference values (V) = sum of (weight * normalized_value)
            $preferenceValues = $this->calculatePreferenceValues($normalizedMatrix, $criteria);

            // Step 6: Rank alternatives by preference value
            $rankedResults = $this->rankAlternatives($preferenceValues);

            // Step 7: Save results to database
            $this->saveResults($rankedResults, $normalizedMatrix, $decisionMatrix, $criteria);

            DB::commit();

            return [
                'success' => true,
                'decision_matrix' => $decisionMatrix,
                'min_max_values' => $minMaxValues,
                'normalized_matrix' => $normalizedMatrix,
                'preference_values' => $preferenceValues,
                'ranked_results' => $rankedResults,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Build decision matrix from alternatives and criteria
     */
    private function buildDecisionMatrix($alternatives, $criteria)
    {
        $matrix = [];

        foreach ($alternatives as $alternative) {
            $matrix[$alternative->id] = [
                'alternative' => $alternative,
                'values' => [],
            ];

            foreach ($criteria as $criterion) {
                $value = $this->getAlternativeValue($alternative, $criterion);
                $matrix[$alternative->id]['values'][$criterion->id] = $value;
            }
        }

        return $matrix;
    }

    /**
     * Get alternative value for a specific criterion
     */
    private function getAlternativeValue($alternative, $criterion)
    {
        switch ($criterion->code) {
            case 'C1': // Penghasilan Orang Tua
                return (float) $alternative->penghasilan_orangtua;
            case 'C2': // Jumlah Tanggungan
                return (float) $alternative->jumlah_tanggungan;
            case 'C3': // IPK
                return (float) $alternative->ipk;
            case 'C4': // Pernah Mengulang - Transform to numeric
                // Ya = 1 (cost - worse), Tidak = 0 (better)
                // For calculation, we'll use a scale where higher means more repeats
                return $alternative->pernah_mengulang === 'Ya' ? 1.0 : 0.0;
            default:
                return 0;
        }
    }

    /**
     * Find minimum and maximum values for each criterion
     */
    private function findMinMaxValues($decisionMatrix, $criteria)
    {
        $minMax = [];

        foreach ($criteria as $criterion) {
            $values = array_column(array_column($decisionMatrix, 'values'), $criterion->id);
            
            $minMax[$criterion->id] = [
                'min' => min($values),
                'max' => max($values),
            ];
        }

        return $minMax;
    }

    /**
     * Normalize the decision matrix
     * For benefit: r_ij = x_ij / max(x_j)
     * For cost: r_ij = min(x_j) / x_ij (handle division by zero)
     */
    private function normalizeMatrix($decisionMatrix, $minMaxValues, $criteria)
    {
        $normalized = [];

        foreach ($decisionMatrix as $altId => $altData) {
            $normalized[$altId] = [
                'alternative' => $altData['alternative'],
                'values' => [],
            ];

            foreach ($criteria as $criterion) {
                $originalValue = $altData['values'][$criterion->id];
                $max = $minMaxValues[$criterion->id]['max'];
                $min = $minMaxValues[$criterion->id]['min'];

                if ($criterion->type === 'benefit') {
                    // Benefit: higher is better
                    // r_ij = x_ij / max(x_j)
                    $normalizedValue = $max > 0 ? $originalValue / $max : 0;
                } else {
                    // Cost: lower is better
                    // r_ij = min(x_j) / x_ij
                    // Handle special cases:
                    // 1. If original value is 0, we need to handle it carefully
                    // 2. For "Pernah Mengulang", Tidak (0) is best, Ya (1) is worst
                    if ($originalValue == 0) {
                        // If value is 0 (best case for cost), normalized value should be 1
                        $normalizedValue = 1;
                    } else {
                        $normalizedValue = $min / $originalValue;
                    }
                }

                $normalized[$altId]['values'][$criterion->id] = $normalizedValue;
            }
        }

        return $normalized;
    }

    /**
     * Calculate preference values (V)
     * V_i = sum(w_j * r_ij) for all criteria j
     */
    private function calculatePreferenceValues($normalizedMatrix, $criteria)
    {
        $preferenceValues = [];

        foreach ($normalizedMatrix as $altId => $altData) {
            $sum = 0;

            foreach ($criteria as $criterion) {
                $normalizedValue = $altData['values'][$criterion->id];
                $weight = $criterion->weight / 100; // Convert percentage to decimal
                $weightedValue = $weight * $normalizedValue;
                $sum += $weightedValue;
            }

            $preferenceValues[$altId] = [
                'alternative' => $altData['alternative'],
                'value' => $sum,
            ];
        }

        return $preferenceValues;
    }

    /**
     * Rank alternatives by preference value (descending)
     */
    private function rankAlternatives($preferenceValues)
    {
        // Sort by preference value (highest first)
        uasort($preferenceValues, function ($a, $b) {
            return $b['value'] <=> $a['value'];
        });

        // Assign ranks
        $rank = 1;
        $ranked = [];
        
        foreach ($preferenceValues as $altId => $data) {
            $ranked[$altId] = [
                'alternative' => $data['alternative'],
                'value' => $data['value'],
                'rank' => $rank++,
            ];
        }

        return $ranked;
    }

    /**
     * Save calculation results to database
     */
    private function saveResults($rankedResults, $normalizedMatrix, $decisionMatrix, $criteria)
    {
        $calculatedAt = now();

        foreach ($rankedResults as $altId => $resultData) {
            // Create SAW result
            $sawResult = SawResult::create([
                'alternative_id' => $altId,
                'preference_value' => $resultData['value'],
                'rank' => $resultData['rank'],
                'calculated_at' => $calculatedAt,
            ]);

            // Create SAW details for each criterion
            foreach ($criteria as $criterion) {
                $originalValue = $decisionMatrix[$altId]['values'][$criterion->id];
                $normalizedValue = $normalizedMatrix[$altId]['values'][$criterion->id];
                $weight = $criterion->weight / 100;
                $weightedValue = $weight * $normalizedValue;

                SawDetail::create([
                    'saw_result_id' => $sawResult->id,
                    'criteria_id' => $criterion->id,
                    'original_value' => $originalValue,
                    'normalized_value' => $normalizedValue,
                    'weighted_value' => $weightedValue,
                ]);
            }
        }
    }

    /**
     * Get latest calculation results
     */
    public function getLatestResults()
    {
        return SawResult::with(['alternative', 'details.criteria'])
            ->whereHas('details')
            ->orderBy('rank', 'asc')
            ->get();
    }

    /**
     * Clear all previous calculation results
     */
    public function clearResults()
    {
        // Use delete instead of truncate to respect foreign key constraints
        // Delete details first (child), then results (parent)
        SawDetail::query()->delete();
        SawResult::query()->delete();
    }
}
