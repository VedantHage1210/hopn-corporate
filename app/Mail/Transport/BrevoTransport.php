<?php

namespace App\Mail\Transport;

use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\MessageConverter;

/**
 * Sends mail through Brevo's HTTPS API. Needed on hosts that block SMTP ports (e.g. Railway below the Pro plan).
 * Use: MAIL_MAILER=brevo and BREVO_API_KEY=...
 */
class BrevoTransport extends AbstractTransport
{
    public function __construct(private string $key)
    {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        $email = MessageConverter::toEmail($message->getOriginalMessage());
        $map = fn (Address $a) => array_filter(['email' => $a->getAddress(), 'name' => $a->getName()]);
        $list = fn (array $addresses) => array_map($map, $addresses);

        $payload = array_filter([
            'sender'      => $map($email->getFrom()[0]),
            'to'          => $list($email->getTo()),
            'cc'          => $list($email->getCc()),
            'bcc'         => $list($email->getBcc()),
            'replyTo'     => $email->getReplyTo() ? $map($email->getReplyTo()[0]) : null,
            'subject'     => $email->getSubject(),
            'htmlContent' => $email->getHtmlBody(),
            'textContent' => $email->getTextBody(),
        ]);

        foreach ($email->getAttachments() as $file) {
            $payload['attachment'][] = [
                'name'    => $file->getFilename() ?: 'attachment',
                'content' => base64_encode($file->getBody()),
            ];
        }

        Http::withHeaders(['api-key' => $this->key])
            ->timeout(10)
            ->post('https://api.brevo.com/v3/smtp/email', $payload)
            ->throw();
    }

    public function __toString(): string
    {
        return 'brevo';
    }
}
