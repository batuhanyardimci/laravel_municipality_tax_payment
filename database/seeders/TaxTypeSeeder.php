<?php

namespace Database\Seeders;

use App\Models\TaxType;
use Illuminate\Database\Seeder;

class TaxTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Emlak Vergisi', 'code' => 'EMLAK'],
            ['name' => 'Çevre Temizlik Vergisi', 'code' => 'CTV'],
            ['name' => 'İlan Reklam Vergisi', 'code' => 'ILAN'],
            ['name' => 'Kira Bedeli', 'code' => 'KIRA'],
            ['name' => 'Su Borcu', 'code' => 'SU'],
        ];

        foreach ($types as $type) {
            TaxType::updateOrCreate(['code' => $type['code']], $type);
        }
    }
}
