<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChecklistItem extends Model
{
    protected $fillable = [
        'checklist_id',
        'product_id',
        'required_quantity',
        'actual_quantity',
        'availability_status',
        'remarks',
    ];

    protected function casts(): array
    {
        return [];
    }

    // Relationships
    public function checklist(): BelongsTo
    {
        return $this->belongsTo(DailyChecklist::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // Helper methods
    public function isAvailable(): bool
    {
        return $this->availability_status === 'available';
    }

    public function markAsAvailable(): bool
    {
        $this->availability_status = 'available';
        return $this->save();
    }

    public function markAsUnavailable(): bool
    {
        $this->availability_status = 'unavailable';
        return $this->save();
    }
}

