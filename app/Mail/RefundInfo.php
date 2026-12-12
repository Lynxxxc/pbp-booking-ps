<?php

namespace App\Mail;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\PsUnit;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RefundInfo extends Mailable
{
    use Queueable, SerializesModels;

    public PsUnit $unit;

    public function __construct(
        public Booking $booking,
        public User $penyewa,
        public Payment $payment,
        public string $status, // diminta | disetujui | ditolak
    ) {
        $unit = PsUnit::whereIn('_id', Booking::bentukId($booking->ps_unit_id))->first();
        if (! $unit) {
            $unit = new PsUnit();
            $unit->name = 'Unit PS';
            $unit->type = '';
        }
        $this->unit = $unit;
    }

    public function envelope(): Envelope
    {
        $subjek = match ($this->status) {
            'diminta' => 'Permintaan Refund Diterima - Save Point PlayStation',
            'disetujui' => 'Refund Disetujui, Dana Dikembalikan - Save Point PlayStation',
            'ditolak' => 'Permintaan Refund Ditolak - Save Point PlayStation',
            default => 'Info Refund - Save Point PlayStation',
        };

        return new Envelope(subject: $subjek);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.refund');
    }
}
