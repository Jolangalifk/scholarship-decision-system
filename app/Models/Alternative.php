<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alternative extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'nim',
        'penghasilan_orangtua',
        'jumlah_tanggungan',
        'ipk',
        'pernah_mengulang',
    ];

    protected $casts = [
        'penghasilan_orangtua' => 'decimal:2',
        'ipk' => 'decimal:2',
    ];

    /**
     * Get the SAW results for this alternative
     */
    public function sawResults()
    {
        return $this->hasMany(SawResult::class);
    }

    /**
     * Get the latest SAW result for this alternative
     */
    public function latestSawResult()
    {
        return $this->hasOne(SawResult::class)->latestOfMany('calculated_at');
    }

    /**
     * Transform "Pernah Mengulang" to numeric value for SAW calculation
     * Ya = 1 (worse), Tidak = 0 (better) - this is a cost attribute
     */
    public function getPernahMengulangNilaiAttribute()
    {
        return $this->pernah_mengulang === 'Ya' ? 1 : 0;
    }
}
