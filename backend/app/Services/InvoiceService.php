<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\DailyChecklist;
use App\Models\Product;

class InvoiceService
{
    /**
     * Generate invoice from checklist
     */
    public function generateInvoiceFromChecklist(int $checklistId, ?int $customerId = null, array $customData = []): Invoice
    {
        $checklist = DailyChecklist::with(['items.product'])->findOrFail($checklistId);

        // Calculate totals
        $subtotal = 0;
        $invoiceItems = [];

        foreach ($checklist->items as $item) {
            $product = $item->product;
            $quantity = $item->actual_quantity ?? $item->required_quantity;
            $unitPrice = $product->price;
            $totalPrice = $quantity * $unitPrice;

            $subtotal += $totalPrice;

            $invoiceItems[] = [
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_price' => $totalPrice,
            ];
        }

        $taxAmount = $customData['tax_amount'] ?? 0;
        $discountAmount = $customData['discount_amount'] ?? 0;
        $totalAmount = $subtotal + $taxAmount - $discountAmount;

        // Create invoice
        $invoice = Invoice::create([
            'invoice_number' => $this->generateInvoiceNumber(),
            'checklist_id' => $checklistId,
            'customer_id' => $customerId,
            'type' => 'customer',
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'discount_amount' => $discountAmount,
            'total_amount' => $totalAmount,
            'payment_status' => 'unpaid',
            'invoice_status' => 'draft',
            'due_date' => now()->addDays(7),
            'notes' => $customData['notes'] ?? null,
        ]);

        // Create invoice items
        foreach ($invoiceItems as $item) {
            InvoiceItem::create(array_merge($item, ['invoice_id' => $invoice->id]));
        }

        return $invoice;
    }

    /**
     * Generate unique invoice number
     */
    public function generateInvoiceNumber(): string
    {
        $count = Invoice::count() + 1;
        return 'INV-' . now()->format('Ym') . '-' . str_pad($count, 5, '0', STR_PAD_LEFT);
    }

    /**
     * Create custom invoice
     */
    public function createInvoice(array $data): Invoice
    {
        return Invoice::create($data);
    }

    /**
     * Add item to invoice
     */
    public function addInvoiceItem(int $invoiceId, int $productId, int $quantity): InvoiceItem
    {
        $invoice = Invoice::findOrFail($invoiceId);
        $product = Product::findOrFail($productId);

        $item = InvoiceItem::create([
            'invoice_id' => $invoiceId,
            'product_id' => $productId,
            'quantity' => $quantity,
            'unit_price' => $product->price,
            'total_price' => $quantity * $product->price,
        ]);

        // Recalculate invoice totals
        $this->recalculateInvoiceTotals($invoice);

        return $item;
    }

    /**
     * Remove invoice item
     */
    public function removeInvoiceItem(int $itemId): bool
    {
        $item = InvoiceItem::findOrFail($itemId);
        $invoiceId = $item->invoice_id;
        
        $item->delete();

        // Recalculate totals
        $invoice = Invoice::find($invoiceId);
        if ($invoice) {
            $this->recalculateInvoiceTotals($invoice);
        }

        return true;
    }

    /**
     * Recalculate invoice totals
     */
    public function recalculateInvoiceTotals(Invoice $invoice): Invoice
    {
        $subtotal = $invoice->items()->sum('total_price');
        $taxAmount = $invoice->tax_amount;
        $discountAmount = $invoice->discount_amount;
        $totalAmount = $subtotal + $taxAmount - $discountAmount;

        $invoice->update([
            'subtotal' => $subtotal,
            'total_amount' => $totalAmount,
        ]);

        return $invoice;
    }

    /**
     * Issue invoice
     */
    public function issueInvoice(int $invoiceId): Invoice
    {
        $invoice = Invoice::findOrFail($invoiceId);
        $invoice->markAsIssued();
        return $invoice;
    }

    /**
     * Update payment status
     */
    public function updatePaymentStatus(int $invoiceId, string $status): Invoice
    {
        $invoice = Invoice::findOrFail($invoiceId);
        $invoice->payment_status = $status;
        $invoice->save();
        return $invoice;
    }

    /**
     * Get unpaid invoices
     */
    public function getUnpaidInvoices(int $perPage = 15)
    {
        return Invoice::where('payment_status', '!=', 'paid')
            ->orderByDesc('due_date')
            ->paginate($perPage);
    }

    /**
     * Get invoices by customer
     */
    public function getCustomerInvoices(int $customerId, int $perPage = 15)
    {
        return Invoice::where('customer_id', $customerId)
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }

    /**
     * Get invoice with items
     */
    public function getInvoiceWithItems(int $invoiceId)
    {
        return Invoice::with(['items.product', 'customer', 'payments'])->findOrFail($invoiceId);
    }

    /**
     * Cancel invoice
     */
    public function cancelInvoice(int $invoiceId): Invoice
    {
        $invoice = Invoice::findOrFail($invoiceId);
        $invoice->invoice_status = 'cancelled';
        $invoice->save();
        return $invoice;
    }
}
