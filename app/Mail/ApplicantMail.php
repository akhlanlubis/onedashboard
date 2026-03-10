<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ApplicantMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */

    public $applicant;
    public $data;
    public $status;

    public function __construct($applicant, $data, $status)
    {
        $this->applicant = $applicant;
        $this->data = $data;
        $this->status = $status;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        // return new Envelope(
        //     subject: 'Applicant Accepted Mail',
        // );

        // Subjek email dinamis berdasarkan status
        $subject = match ($this->status) {
            'lolos_verifikasi_berkas' => 'Selamat! Anda Lolos Verifikasi Berkas',
            'kirim_undangan_tes' => 'Selamat! Anda Diundang Mengikuti Tes Seleksi di PT. Farika',
            'lolos_test_kelayakan' => 'Selamat! Anda Lolos Tes Kelayakan',
            'lolos_test_wawancara' => 'Selamat! Anda Diterima di PT. Farika 🎉',
            'rejected' => 'Terima Kasih, Namun Anda Belum Lolos Kali Ini',
            default => 'Informasi Proses Rekrutmen PT. Farika',
        };

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.applicant_status',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
