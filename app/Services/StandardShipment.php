<?php

namespace App\Services;

class StandardShipment extends Shipment
{
    protected $handlingFee = 20000;

    public function calculateTotalCost()
    {
        $baseCost = $this->calculateBaseCost();
        return $baseCost + $this->handlingFee;
    }
}