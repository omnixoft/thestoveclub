<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class OrderMail extends Mailable
{
    use Queueable;

    public $order;

    public $restaurant;

    public function __construct($order, $restaurant)
    {
        $this->order = $order;
        $this->restaurant = $restaurant;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            // 'from' mein hum Display Name restaurant ka rakhenge
            // Lekin address wahi rahega jo .env mein hai (kyunki Gmail restriction hai)
            from: new \Illuminate\Mail\Mailables\Address(
                config('mail.from.address'),
                $this->restaurant->name.' - Order System'
            ),

            // 'replyTo' ka faida ye hai ke agar koi reply karega
            // toh wo restaurant ki email par jayega, aapki main email par nahi
            replyTo: [
                new \Illuminate\Mail\Mailables\Address($this->restaurant->email, $this->restaurant->name),
            ],

            subject: 'New Order Received: #'.$this->order->unique_order_id,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order_notification',
        );
    }
}
