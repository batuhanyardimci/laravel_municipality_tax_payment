<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TaxType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
    ];

    public function debts(): HasMany
    {
        return $this->hasMany(Debt::class);
    }
}
