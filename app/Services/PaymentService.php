<?php

namespace App\Services;

use App\Models\Debt;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Exception;

class PaymentService
{
    public function processPayment(Debt $debt, array $paymentData): Payment
    {
        if ($debt->status === 'paid') {
            throw new Exception('Bu borç zaten ödenmiş.');
        }

        return DB::transaction(function () use ($debt, $paymentData) {
            $transactionId = 'TXN-' . strtoupper(Str::random(10));

            $payment = Payment::create([
                'debt_id' => $debt->id,
                'transaction_id' => $transactionId,
                'amount' => $debt->amount,
                'payment_method' => $paymentData['method'] ?? 'credit_card',
                'status' => 'completed',
                'payment_gateway_response' => [
                    'message' => 'Payment authorized successfully',
                    'card_last4' => substr($paymentData['card_number'] ?? '0000', -4),
                    'timestamp' => now()->toIso8601String(),
                ],
            ]);

            $debt->update(['status' => 'paid']);

            return $payment;
        });
    }

    public function getPaymentHistory($userId)
    {
        return Payment::whereHas('debt', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->with('debt.taxType')->latest()->get();
    }
}
