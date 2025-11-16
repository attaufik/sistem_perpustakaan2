<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderInvoice extends Mailable
{
    use Queueable, SerializesModels;

    public $order;

    public function __construct($order)
    {
        $this->order = $order;
    }

    public function build()
    {
        return $this->subject('Order Invoice #'.$this->order->id)
                    ->markdown('mail.order-invoice')
                    ->attach(storage_path('app/invoices/'.$this->order->id.'.pdf'), [
                        'as' => 'invoice-'.$this->order->id.'.pdf',
                        'mime' => 'application/pdf',
                    ]);
    }
}