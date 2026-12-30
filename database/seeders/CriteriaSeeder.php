<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Delete all existing criteria instead of truncate (to avoid foreign key issues)
        \App\Models\Criteria::query()->delete();

        $criteria = [
            [
                'code' => 'C1',
                'name' => 'Penghasilan Orang Tua',
                'weight' => 35.00,
                'type' => 'cost', // Lower income = better (more need)
                'category' => 'economic',
            ],
            [
                'code' => 'C2',
                'name' => 'Jumlah Tanggungan Keluarga',
                'weight' => 25.00,
                'type' => 'benefit', // More dependents = better (more need)
                'category' => 'economic',
            ],
            [
                'code' => 'C3',
                'name' => 'IPK (Indeks Prestasi Kumulatif)',
                'weight' => 30.00,
                'type' => 'benefit', // Higher GPA = better
                'category' => 'academic',
            ],
            [
                'code' => 'C4',
                'name' => 'Riwayat Mengulang Mata Kuliah',
                'weight' => 10.00,
                'type' => 'cost', // No repeat = better
                'category' => 'academic',
            ],
        ];

        foreach ($criteria as $criterion) {
            \App\Models\Criteria::create($criterion);
        }

        $this->command->info('✓ 4 kriteria berhasil dibuat');
        $this->command->info('  - Ekonomi (60%): C1 (35%) + C2 (25%)');
        $this->command->info('  - Akademik (40%): C3 (30%) + C4 (10%)');
    }
}
