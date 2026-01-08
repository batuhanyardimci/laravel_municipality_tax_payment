<?php

namespace App\Http\Controllers;

use App\Services\DebtService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Exception;

class PaymentController extends Controller
{
    protected $paymentService;
    protected $debtService;

    public function __construct(PaymentService $paymentService, DebtService $debtService)
    {
        $this->paymentService = $paymentService;
        $this->debtService = $debtService;
    }

    public function checkout($debtId)
    {
        $debt = $this->debtService->findDebtById($debtId);

        if (!$debt || $debt->status !== 'unpaid') {
            return redirect()->route('taxes.index')->with('error', 'Geçersiz borç kaydı.');
        }

        return view('payments.checkout', compact('debt'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'debt_id' => 'required|exists:debts,id',
            'card_name' => 'required|string',
            'card_number' => 'required|string',
            'expiry' => 'required|string',
            'cvv' => 'required|string',
        ]);

        $debt = $this->debtService->findDebtById($request->debt_id);

        try {
            $payment = $this->paymentService->processPayment($debt, $request->all());
            return redirect()->route('payments.success', $payment->transaction_id);
        } catch (Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function success($transactionId)
    {
        $payment = \App\Models\Payment::where('transaction_id', $transactionId)->with('debt.taxType', 'debt.user')->firstOrFail();
        return view('payments.success', compact('payment'));
    }
}
