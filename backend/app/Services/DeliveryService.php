<?php

namespace App\Services;

use App\Models\Delivery;

class DeliveryService
{
    /**
     * Create delivery
     */
    public function createDelivery(array $data): Delivery
    {
        $data['assigned_at'] = now();
        return Delivery::create($data);
    }

    /**
     * Assign delivery to employee
     */
    public function assignDelivery(int $deliveryId, int $employeeId): Delivery
    {
        $delivery = Delivery::findOrFail($deliveryId);
        $delivery->employee_id = $employeeId;
        $delivery->assigned_at = now();
        $delivery->save();
        return $delivery;
    }

    /**
     * Update delivery status
     */
    public function updateDeliveryStatus(int $deliveryId, string $status): Delivery
    {
        $delivery = Delivery::findOrFail($deliveryId);
        $delivery->status = $status;
        
        if ($status === 'delivered') {
            $delivery->delivered_at = now();
        }
        
        $delivery->save();
        return $delivery;
    }

    /**
     * Get deliveries by employee
     */
    public function getEmployeeDeliveries(int $employeeId, ?string $status = null, int $perPage = 15)
    {
        $query = Delivery::where('employee_id', $employeeId);

        if ($status) {
            $query->where('status', $status);
        }

        return $query->orderByDesc('created_at')->paginate($perPage);
    }

    /**
     * Get pending deliveries
     */
    public function getPendingDeliveries(int $perPage = 15)
    {
        return Delivery::where('status', 'pending')
            ->orderBy('assigned_at')
            ->paginate($perPage);
    }

    /**
     * Get today's deliveries
     */
    public function getTodaysDeliveries(int $perPage = 15)
    {
        return Delivery::whereDate('assigned_at', now()->toDateString())
            ->with(['employee', 'checklist'])
            ->paginate($perPage);
    }

    /**
     * Get delivery statistics
     */
    public function getDeliveryStats(string $period = 'today'): array
    {
        $query = Delivery::query();

        match ($period) {
            'today' => $query->whereDate('created_at', now()->toDateString()),
            'week' => $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]),
            'month' => $query->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year),
            default => $query,
        };

        return [
            'total' => $query->count(),
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'in_transit' => (clone $query)->where('status', 'in_transit')->count(),
            'delivered' => (clone $query)->where('status', 'delivered')->count(),
            'cancelled' => (clone $query)->where('status', 'cancelled')->count(),
        ];
    }

    /**
     * Add delivery notes
     */
    public function addNotes(int $deliveryId, string $notes): Delivery
    {
        $delivery = Delivery::findOrFail($deliveryId);
        $delivery->notes = $notes;
        $delivery->save();
        return $delivery;
    }
}
