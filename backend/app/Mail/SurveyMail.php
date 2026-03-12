<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SurveyMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public Order $order
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: config('mail.from.address'),
            subject: 'Survei Kepuasan Pembeli - KamarBaca',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.survey',
            with: [
                'order' => $this->order,
                'customer' => $this->order->user,
                'items' => $this->order->orderItems,
            ],
        );
    }
}
