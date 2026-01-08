<?php

namespace App\Http\Controllers;

use App\Services\DebtService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaxController extends Controller
{
    protected $debtService;

    public function __construct(DebtService $debtService)
    {
        $this->debtService = $debtService;
    }

    public function index()
    {
        if (Auth::check()) {
            $debts = $this->debtService->getOutstandingDebts(Auth::user());
            return view('taxes.index', compact('debts'));
        }

        return view('taxes.search');
    }

    public function search(Request $request)
    {
        $request->validate([
            'tax_number' => 'required|string',
        ]);

        $user = \App\Models\User::where('tax_number', $request->tax_number)->first();

        if (!$user) {
            return back()->withErrors(['tax_number' => 'Mükellef kaydı bulunamadı.']);
        }

        $debts = $this->debtService->getOutstandingDebts($user);

        return view('taxes.results', compact('user', 'debts'));
    }
}
