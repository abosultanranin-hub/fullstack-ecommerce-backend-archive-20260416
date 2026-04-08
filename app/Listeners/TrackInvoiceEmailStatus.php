<?php

namespace App\Listeners;

use App\Models\Invoice;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Support\Facades\Log;

class TrackInvoiceEmailStatus
{
    /**
     * Handle the event.
     */
    public function handle(MessageSent $event): void
    {
        try {
            // محاولة الحصول على معلومات الفاتورة من البريد
            $headers = $event->message->getHeaders();
            
            // ابحث عن معرف الفاتورة في Headers
            $customHeaders = $headers->getAll();
            
            foreach ($customHeaders as $header) {
                if (strpos($header->getName(), 'X-Invoice') !== false) {
                    $invoiceId = $header->getBody();
                    
                    // تحديث حالة الفاتورة
                    $invoice = Invoice::find($invoiceId);
                    if ($invoice) {
                        $invoice->update([
                            'status' => 'sent',
                            'sent_at' => now(),
                        ]);
                        
                        Log::info('📧 تم تحديث حالة الفاتورة إلى sent: ' . $invoice->invoice_number);
                    }
                }
            }
        } catch (\Exception $e) {
            Log::error('خطأ في تتبع حالة البريد: ' . $e->getMessage());
        }
    }
}
