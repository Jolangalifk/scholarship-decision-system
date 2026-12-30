<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Criteria extends Model
{
    use HasFactory;

    protected $table = 'criteria'; // Specify table name to avoid pluralization

    protected $fillable = [
        'code',
        'name',
        'weight',
        'type',
        'category',
    ];

    protected $casts = [
        'weight' => 'decimal:2',
    ];

    /**
     * Get SAW details that use this criteria
     */
    public function sawDetails()
    {
        return $this->hasMany(SawDetail::class);
    }

    /**
     * Check if this is a benefit type criteria (higher is better)
     */
    public function isBenefit()
    {
        return $this->type === 'benefit';
    }

    /**
     * Check if this is a cost type criteria (lower is better)
     */
    public function isCost()
    {
        return $this->type === 'cost';
    }

    /**
     * Get weight as decimal (convert from percentage)
     */
    public function getWeightDecimalAttribute()
    {
        return $this->weight / 100;
    }
}
