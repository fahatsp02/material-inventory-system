<?php

namespace App\Services;
use App\Models\Material;

class MaterialTransactionService
{
    /**
     * Calculate current material balance.
     */
    public function calculateCurrentBalance(Material $material): float
    {
        $totalTransactionQuantity = $material
            ->materialTransactions()
            ->sum('quantity');

        return $material->opening_balance + $totalTransactionQuantity;
    }
}
