<?php

namespace App\Mail;

use App\Models\Applicant;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;

class OfferLetterMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Applicant $applicant) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Job Offer: ' . config('app.name'),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.offer-letter',
            with: [
                'applicant' => $this->applicant,
            ],
        );
    }

    public function attachments(): array
    {
        $record = $this->applicant;

        $pdf = Pdf::loadView('emails.offer-letter-pdf', [
            'applicant' => $record,
        ]);

        $fileName = 'Offer_Letter_' . ($record->applicant_code ?? $record->id) . '.pdf';
        $tempDir  = storage_path('app/temp');

        if (!File::exists($tempDir)) {
            File::makeDirectory($tempDir, 0755, true);
        }

        $tempPath = $tempDir . '/' . $fileName;
        $pdf->save($tempPath);

        return [
            Attachment::fromPath($tempPath)
                ->as($fileName)
                ->withMime('application/pdf'),
        ];
    }
}