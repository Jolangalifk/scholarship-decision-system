<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SawDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'saw_result_id',
        'criteria_id',
        'original_value',
        'normalized_value',
        'weighted_value',
    ];

    protected $casts = [
        'original_value' => 'decimal:2',
        'normalized_value' => 'decimal:8',
        'weighted_value' => 'decimal:8',
    ];

    /**
     * Get the SAW result that owns this detail
     */
    public function sawResult()
    {
        return $this->belongsTo(SawResult::class);
    }

    /**
     * Get the criteria for this detail
     */
    public function criteria()
    {
        return $this->belongsTo(Criteria::class);
    }
}
