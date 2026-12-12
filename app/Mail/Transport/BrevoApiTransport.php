<?php

namespace App\Mail\Transport;

use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\MessageConverter;

/**
 * Kirim email lewat Brevo Transactional Email API (HTTPS),
 * karena port SMTP keluar diblokir di server hosting.
 */
class BrevoApiTransport extends AbstractTransport
{
    public function __construct(private readonly string $apiKey)
    {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        $email = MessageConverter::toEmail($message->getOriginalMessage());

        $format = fn (Address $address): array => array_filter([
            'email' => $address->getAddress(),
            'name' => $address->getName(),
        ]);

        $payload = [
            'sender' => $format($email->getFrom()[0]),
            'to' => array_map($format, $email->getTo()),
            'subject' => $email->getSubject(),
        ];

        if ($email->getCc()) {
            $payload['cc'] = array_map($format, $email->getCc());
        }

        if ($email->getBcc()) {
            $payload['bcc'] = array_map($format, $email->getBcc());
        }

        if ($email->getHtmlBody() !== null) {
            $payload['htmlContent'] = $email->getHtmlBody();
        }

        if ($email->getTextBody() !== null) {
            $payload['textContent'] = $email->getTextBody();
        }

        $attachments = [];
        foreach ($email->getAttachments() as $part) {
            $attachments[] = [
                'name' => $part->getFilename() ?? 'attachment',
                'content' => base64_encode($part->getBody()),
            ];
        }
        if ($attachments) {
            $payload['attachment'] = $attachments;
        }

        $response = Http::withHeaders([
            'api-key' => $this->apiKey,
            'accept' => 'application/json',
        ])->timeout(20)->post('https://api.brevo.com/v3/smtp/email', $payload);

        if ($response->failed()) {
            throw new TransportException(
                'Brevo API error '.$response->status().': '.$response->body()
            );
        }
    }

    public function __toString(): string
    {
        return 'brevo';
    }
}
