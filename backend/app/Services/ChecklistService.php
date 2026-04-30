<?php

namespace App\Services;

use App\Models\ChecklistItem;
use App\Models\DailyChecklist;
use App\Models\Product;
use App\Models\User;

class ChecklistService
{
    /**
     * Create daily checklist
     */
    public function createChecklist(int $userId, string $date, ?string $notes = null): DailyChecklist
    {
        return DailyChecklist::create([
            'user_id' => $userId,
            'checklist_date' => $date,
            'notes' => $notes,
            'status' => 'pending',
        ]);
    }

    /**
     * Add item to checklist
     */
    public function addItemToChecklist(int $checklistId, int $productId, int $requiredQuantity): ChecklistItem
    {
        return ChecklistItem::create([
            'checklist_id' => $checklistId,
            'product_id' => $productId,
            'required_quantity' => $requiredQuantity,
            'availability_status' => 'pending',
        ]);
    }

    /**
     * Update checklist item availability
     */
    public function updateItemAvailability(int $itemId, string $status, ?int $actualQuantity = null, ?string $remarks = null): ChecklistItem
    {
        $item = ChecklistItem::findOrFail($itemId);
        $item->update([
            'availability_status' => $status,
            'actual_quantity' => $actualQuantity,
            'remarks' => $remarks,
        ]);
        return $item;
    }

    /**
     * Get checklist with items
     */
    public function getChecklistWithItems(int $checklistId)
    {
        return DailyChecklist::with(['items.product', 'user'])->findOrFail($checklistId);
    }

    /**
     * Get user checklists
     */
    public function getUserChecklists(int $userId, int $perPage = 15)
    {
        return DailyChecklist::where('user_id', $userId)
            ->orderByDesc('checklist_date')
            ->paginate($perPage);
    }

    /**
     * Get daily checklists by date
     */
    public function getChecklistsByDate(string $date)
    {
        return DailyChecklist::whereDate('checklist_date', $date)
            ->with(['user', 'items'])
            ->get();
    }

    /**
     * Complete checklist
     */
    public function completeChecklist(int $checklistId): DailyChecklist
    {
        $checklist = DailyChecklist::findOrFail($checklistId);
        $checklist->markAsCompleted();
        return $checklist;
    }

    /**
     * Cancel checklist
     */
    public function cancelChecklist(int $checklistId): DailyChecklist
    {
        $checklist = DailyChecklist::findOrFail($checklistId);
        $checklist->status = 'cancelled';
        $checklist->save();
        return $checklist;
    }

    /**
     * Get checklist statistics
     */
    public function getChecklistStats(int $checklistId): array
    {
        $checklist = $this->getChecklistWithItems($checklistId);
        $items = $checklist->items;

        return [
            'total_items' => $items->count(),
            'available' => $items->where('availability_status', 'available')->count(),
            'unavailable' => $items->where('availability_status', 'unavailable')->count(),
            'pending' => $items->where('availability_status', 'pending')->count(),
            'completion_percentage' => $items->count() > 0 
                ? round((($items->where('availability_status', 'available')->count() / $items->count()) * 100), 2)
                : 0,
        ];
    }
}
