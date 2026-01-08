<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TaxType;
use App\Models\Debt;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(TaxTypeSeeder::class);

        $user = User::create([
            'name' => 'Ahmet Yılmaz',
            'email' => 'ahmet@example.com',
            'tax_number' => '12345678901',
            'phone' => '5551234567',
            'password' => Hash::make('password'),
        ]);

        $taxTypes = TaxType::all();

        Debt::create([
            'user_id' => $user->id,
            'tax_type_id' => $taxTypes->where('code', 'EMLAK')->first()->id,
            'amount' => 1250.50,
            'due_date' => now()->addMonths(2),
            'status' => 'unpaid',
        ]);

        Debt::create([
            'user_id' => $user->id,
            'tax_type_id' => $taxTypes->where('code', 'CTV')->first()->id,
            'amount' => 450.00,
            'due_date' => now()->subMonths(1),
            'status' => 'unpaid',
        ]);
    }
}
