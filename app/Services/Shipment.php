<?php

namespace App\Services;

class Shipment
{
    protected $distance_km;

    public function __construct($distance_km)
    {
        $this->distance_km = $distance_km;
    }

    public function calculateBaseCost()
    {
        return $this->distance_km * 5000;
    }
}
