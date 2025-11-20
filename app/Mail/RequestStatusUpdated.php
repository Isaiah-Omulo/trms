<?php

namespace App\Mail;

use App\Models\Request as RequestModel;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RequestStatusUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public RequestModel $request;
    public string $overallStatus; // This remains useful for the subject

    public function __construct(RequestModel $request)
    {
        // Eager load the items to ensure they are available in the view
        $this->request = $request->load('items');
        $this->overallStatus = $this->request->status; // The status is now correctly set by the controller
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Update on Your Service Request: ' . $this->request->request_code,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.status_updated',
            with: [
                // Pass the color based on the final, correct status
                'headerColor' => match ($this->request->status) {
                    'Approved' => '#28a745',
                    'Partial Approval' => '#ffc107',
                    'Rejected' => '#dc3545',
                    default => '#0d6efd', // A default blue
                },
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}