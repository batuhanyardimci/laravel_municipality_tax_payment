<?php

namespace App\Services;

use App\Models\Debt;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class DebtService
{
    public function getDebtsForUser(User $user): Collection
    {
        return $user->debts()->with('taxType')->get();
    }

    public function getOutstandingDebts(User $user): Collection
    {
        return $user->debts()
            ->where('status', 'unpaid')
            ->with('taxType')
            ->orderBy('due_date', 'asc')
            ->get();
    }

    public function findDebtById(int $id): ?Debt
    {
        return Debt::find($id);
    }
}
