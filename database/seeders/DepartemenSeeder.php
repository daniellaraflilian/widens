<?php

namespace Database\Seeders;

use App\Models\Departemen;
use Illuminate\Database\Seeder;

class DepartemenSeeder extends Seeder
{
    public function run(): void
    {
        $daftar = [
            'HRD & GA',
            'Quality Assurance',
            'Quality Control',
            'Technical Development',
            'Supply Chain',
            'Produksi',
            'IT',
            'IA & RM',
            'Finance & Accounting',
        ];

        foreach ($daftar as $nama) {
            Departemen::firstOrCreate(['nama' => $nama]);
        }
    }
}