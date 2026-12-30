<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SawResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'alternative_id',
        'preference_value',
        'rank',
        'calculated_at',
    ];

    protected $casts = [
        'preference_value' => 'decimal:8',
        'calculated_at' => 'datetime',
    ];

    /**
     * Get the alternative that owns this result
     */
    public function alternative()
    {
        return $this->belongsTo(Alternative::class);
    }

    /**
     * Get the detailed calculations for this result
     */
    public function details()
    {
        return $this->hasMany(SawDetail::class);
    }

    /**
     * Scope to get ordered results by rank
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('rank', 'asc');
    }

    /**
     * Scope to get ordered results by preference value (highest first)
     */
    public function scopeByPreference($query)
    {
        return $query->orderBy('preference_value', 'desc');
    }
}
