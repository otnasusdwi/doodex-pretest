<?php

namespace App\Http\Controllers;

use App\Services\FragileGoodsShipment;
use App\Services\PriorityShipment;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    public function index()
    {
        return view('shipment.index');
    }

    public function calculateGrandTotal(Request $request)
    {
        $validated = $request->validate([
            'fragile_shipment_distance' => ['required', 'numeric', 'min:0'],
            'priority_shipment_distance' => ['required', 'numeric', 'min:0'],
        ]);

        $costs = $this->calculateShipmentCosts(
            $validated['fragile_shipment_distance'],
            $validated['priority_shipment_distance']
        );

        return response()->json($costs);
    }

    private function calculateShipmentCosts($fragileShipmentDistance, $priorityShipmentDistance): array
    {
        $fragileShipment = new FragileGoodsShipment($fragileShipmentDistance);
        $priorityShipment = new PriorityShipment($priorityShipmentDistance);

        $fragileTotalCost = $fragileShipment->calculateTotalCost();
        $priorityTotalCost = $priorityShipment->calculateTotalCost();
        $grandTotalCost = $fragileTotalCost + $priorityTotalCost;

        return [
            'fragileTotalCost' => $fragileTotalCost,
            'priorityTotalCost' => $priorityTotalCost,
            'grandTotalCost' => $grandTotalCost,
        ];
    }
}
