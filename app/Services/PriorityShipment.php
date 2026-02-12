<?php

namespace App\Services;

class PriorityShipment extends StandardShipment
{
    protected $priorityFee = 50000;

    public function calculateTotalCost()
    {
        // menambahkan biaya Rp 50.000
        $baseCost = parent::calculateTotalCost();
        return $baseCost + $this->priorityFee;
    }
}
