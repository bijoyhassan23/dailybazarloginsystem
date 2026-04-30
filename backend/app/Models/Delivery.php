<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Delivery extends Model
{
    protected $fillable = [
        'employee_id',
        'checklist_id',
        'status',
        'delivery_address',
        'customer_name',
        'customer_phone',
        'notes',
        'assigned_at',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'assigned_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    // Relationships
    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function checklist(): BelongsTo
    {
        return $this->belongsTo(DailyChecklist::class);
    }

    // Helper methods
    public function isDelivered(): bool
    {
        return $this->status === 'delivered';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function markAsInTransit(): bool
    {
        $this->status = 'in_transit';
        return $this->save();
    }

    public function markAsDelivered(): bool
    {
        $this->status = 'delivered';
        $this->delivered_at = now();
        return $this->save();
    }
}

