<?php

namespace Tests\Feature;

use App\Models\Debt;
use App\Models\TaxType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaxPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_search_debts_by_tax_number(): void
    {
        $taxType = TaxType::create(['name' => 'Emlak Vergisi', 'code' => 'EMLAK']);
        $user = User::create([
            'name' => 'Caner Almaz',
            'email' => 'caner@example.com',
            'tax_number' => '12345678901',
            'password' => bcrypt('password'),
        ]);

        Debt::create([
            'user_id' => $user->id,
            'tax_type_id' => $taxType->id,
            'amount' => 1000,
            'due_date' => now()->addMonth(),
            'status' => 'unpaid',
        ]);

        $response = $this->post(route('taxes.search'), [
            'tax_number' => '12345678901',
        ]);

        $response->assertStatus(200);
        $response->assertViewIs('taxes.results');
        $response->assertSee('Caner Almaz');
        $response->assertSee('1.000,00');
    }

    public function test_can_process_payment(): void
    {
        $taxType = TaxType::create(['name' => 'Emlak Vergisi', 'code' => 'EMLAK']);
        $user = User::create([
            'name' => 'Caner Almaz',
            'email' => 'caner@example.com',
            'tax_number' => '12345678901',
            'password' => bcrypt('password'),
        ]);

        $debt = Debt::create([
            'user_id' => $user->id,
            'tax_type_id' => $taxType->id,
            'amount' => 500,
            'due_date' => now()->addMonth(),
            'status' => 'unpaid',
        ]);

        $response = $this->post(route('payments.store'), [
            'debt_id' => $debt->id,
            'card_name' => 'CANER ALMAZ',
            'card_number' => '4242424242424242',
            'expiry' => '12/26',
            'cvv' => '123',
        ]);

        $response->assertRedirect();
        $this->assertEquals('paid', $debt->fresh()->status);
        $this->assertDatabaseHas('payments', [
            'debt_id' => $debt->id,
            'status' => 'completed',
        ]);
    }
}
