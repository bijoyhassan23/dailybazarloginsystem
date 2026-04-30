<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;

class PaymentService
{
    /**
     * Process payment
     */
    public function processPayment(int $invoiceId, float $amount, string $method, ?string $transactionId = null): Payment
    {
        $invoice = Invoice::findOrFail($invoiceId);

        $payment = Payment::create([
            'invoice_id' => $invoiceId,
            'amount' => $amount,
            'payment_method' => $method,
            'transaction_id' => $transactionId,
            'status' => 'pending',
        ]);

        return $payment;
    }

    /**
     * Complete payment
     */
    public function completePayment(int $paymentId): Payment
    {
        $payment = Payment::findOrFail($paymentId);
        $payment->markAsCompleted();

        // Update invoice payment status
        $this->updateInvoicePaymentStatus($payment->invoice_id);

        return $payment;
    }

    /**
     * Fail payment
     */
    public function failPayment(int $paymentId): Payment
    {
        $payment = Payment::findOrFail($paymentId);
        $payment->status = 'failed';
        $payment->save();
        return $payment;
    }

    /**
     * Get invoice payments
     */
    public function getInvoicePayments(int $invoiceId)
    {
        return Payment::where('invoice_id', $invoiceId)
            ->where('status', 'completed')
            ->get();
    }

    /**
     * Get total paid amount for invoice
     */
    public function getTotalPaidAmount(int $invoiceId): float
    {
        return Payment::where('invoice_id', $invoiceId)
            ->where('status', 'completed')
            ->sum('amount');
    }

    /**
     * Update invoice payment status based on payments
     */
    public function updateInvoicePaymentStatus(int $invoiceId): Invoice
    {
        $invoice = Invoice::findOrFail($invoiceId);
        $totalPaid = $this->getTotalPaidAmount($invoiceId);
        $totalAmount = $invoice->total_amount;

        if ($totalPaid == 0) {
            $status = 'unpaid';
        } elseif ($totalPaid >= $totalAmount) {
            $status = 'paid';
        } else {
            $status = 'partial';
        }

        $invoice->payment_status = $status;
        $invoice->save();

        return $invoice;
    }

    /**
     * Get payment history
     */
    public function getPaymentHistory(int $invoiceId)
    {
        return Payment::where('invoice_id', $invoiceId)
            ->orderByDesc('created_at')
            ->get();
    }

    /**
     * Get revenue statistics
     */
    public function getRevenueStats(string $period = 'month'): array
    {
        $query = Payment::where('status', 'completed');

        match ($period) {
            'today' => $query->whereDate('paid_at', now()->toDateString()),
            'week' => $query->whereBetween('paid_at', [now()->startOfWeek(), now()->endOfWeek()]),
            'month' => $query->whereMonth('paid_at', now()->month)->whereYear('paid_at', now()->year),
            'year' => $query->whereYear('paid_at', now()->year),
            default => $query,
        };

        return [
            'total_revenue' => $query->sum('amount'),
            'total_payments' => (clone $query)->count(),
            'average_payment' => $query->avg('amount'),
        ];
    }

    /**
     * Get payments by method
     */
    public function getPaymentsByMethod(string $period = 'month'): array
    {
        $query = Payment::where('status', 'completed');

        match ($period) {
            'today' => $query->whereDate('paid_at', now()->toDateString()),
            'week' => $query->whereBetween('paid_at', [now()->startOfWeek(), now()->endOfWeek()]),
            'month' => $query->whereMonth('paid_at', now()->month)->whereYear('paid_at', now()->year),
            default => $query,
        };

        $methods = ['cash', 'card', 'bank_transfer', 'cheque'];
        $result = [];

        foreach ($methods as $method) {
            $result[$method] = (clone $query)->where('payment_method', $method)->sum('amount');
        }

        return $result;
    }

    /**
     * Reverse payment
     */
    public function reversePayment(int $paymentId): Payment
    {
        $payment = Payment::findOrFail($paymentId);
        $payment->status = 'failed';
        $payment->save();

        // Update invoice payment status
        $this->updateInvoicePaymentStatus($payment->invoice_id);

        return $payment;
    }
}
