<?php

namespace App\Services;

class FragileGoodsShipment extends StandardShipment
{
    public function calculateTotalCost()
    {
        $baseCost = parent::calculateTotalCost();
        $insuranceFee = $baseCost * 0.1; // 10% dari total biaya pengiriman
        return $baseCost + $insuranceFee;
    }
}
