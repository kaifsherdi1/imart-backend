<?php

namespace App\Services;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class InvoiceService
{
  /**
   * Generate PDF invoice for an order.
   *
   * @param Order $order
   * @return \Barryvdh\DomPDF\PDF
   */
  public function generateInvoice(Order $order)
  {
    $order->load(['items.product', 'user', 'address']);

    $data = [
      'order' => $order,
      'company' => [
        'name' => config('app.name'),
        'address' => '123 Enterprise Blvd, Tech City',
        'email' => 'support@imart.com',
        'phone' => '+1 (555) 123-4567'
      ]
    ];

    /* 
     Using stream() or download() usually depends on controller.
     Here we return the PDF instance so controller can decide.
     Or we can save to storage.
     */
    $pdf = Pdf::loadView('pdf.invoice', $data);

    return $pdf;
  }
}
