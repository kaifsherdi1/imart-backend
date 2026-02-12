<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessOrder implements ShouldQueue
{
    use Queueable;

    protected $order;

    /**
     * Create a new job instance.
     */
    public function __construct($order)
    {
        $this->order = $order;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $inventoryService = app(\App\Services\InventoryService::class);
        $paymentService = app(\App\Services\PaymentService::class);

        \Illuminate\Support\Facades\Log::info("Processing Order: " . $this->order->order_number);

        // 1. Process payment (Succeeds by default in placeholder)
        $paymentService->processPayment([
            'order_id' => $this->order->id,
            'amount' => $this->order->grand_total,
            'method' => $this->order->payment_method
        ]);

        // 2. Adjust stock for each item (Currently we need OrderItems)
        // For now, we adjust a placeholder or simulate
        // In a real app, we would loop through $this->order->items

        $this->order->update(['status' => 'confirmed']);

        \Illuminate\Support\Facades\Log::info("Order Processed Successfully: " . $this->order->order_number);
    }


}
