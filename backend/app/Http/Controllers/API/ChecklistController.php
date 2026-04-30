<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\DailyChecklist;
use App\Services\ChecklistService;
use Illuminate\Http\Request;

class ChecklistController extends Controller
{
    protected $checklistService;

    public function __construct(ChecklistService $checklistService)
    {
        $this->checklistService = $checklistService;
    }

    public function index(Request $request)
    {
        try {
            $checklists = DailyChecklist::with(['user', 'items'])
                ->when($request->user_id, fn($q) => $q->where('user_id', $request->user_id))
                ->when($request->status, fn($q) => $q->where('status', $request->status))
                ->orderByDesc('checklist_date')
                ->paginate($request->per_page ?? 15);

            return response()->json(['success' => true, 'data' => $checklists], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 422);
        }
    }

    public function show(DailyChecklist $checklist)
    {
        try {
            return response()->json(['success' => true, 'data' => $checklist->load(['user', 'items.product'])], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 422);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'checklist_date' => 'required|date',
                'notes' => 'nullable|string',
                'items' => 'array',
                'items.*.product_id' => 'required|exists:products,id',
                'items.*.required_quantity' => 'required|integer|min:1',
            ]);

            $checklist = $this->checklistService->createChecklist(
                userId: auth()->id(),
                date: $validated['checklist_date'],
                notes: $validated['notes'] ?? null
            );

            foreach ($validated['items'] ?? [] as $item) {
                $this->checklistService->addItemToChecklist(
                    $checklist->id,
                    $item['product_id'],
                    $item['required_quantity']
                );
            }

            return response()->json(['success' => true, 'message' => 'Checklist created', 'data' => $checklist->load('items')], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 422);
        }
    }

    public function update(Request $request, DailyChecklist $checklist)
    {
        try {
            $validated = $request->validate(['notes' => 'nullable|string']);
            $checklist->update($validated);
            return response()->json(['success' => true, 'message' => 'Checklist updated', 'data' => $checklist], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 422);
        }
    }

    public function updateItem(Request $request, $itemId)
    {
        try {
            $validated = $request->validate([
                'availability_status' => 'required|in:available,unavailable,pending',
                'actual_quantity' => 'nullable|integer|min:0',
                'remarks' => 'nullable|string',
            ]);

            $item = $this->checklistService->updateItemAvailability(
                $itemId,
                $validated['availability_status'],
                $validated['actual_quantity'] ?? null,
                $validated['remarks'] ?? null
            );

            return response()->json(['success' => true, 'message' => 'Item updated', 'data' => $item], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 422);
        }
    }

    public function complete(DailyChecklist $checklist)
    {
        try {
            $checklist = $this->checklistService->completeChecklist($checklist->id);
            return response()->json(['success' => true, 'message' => 'Checklist completed', 'data' => $checklist], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 422);
        }
    }

    public function stats(DailyChecklist $checklist)
    {
        try {
            $stats = $this->checklistService->getChecklistStats($checklist->id);
            return response()->json(['success' => true, 'data' => $stats], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 422);
        }
    }
}
