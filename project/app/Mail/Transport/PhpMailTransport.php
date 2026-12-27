<?php

namespace App\Mail\Transport;

use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;

/**
 * Sends mail with PHP's built-in mail() function.
 *
 * Hostinger shared hosting disables proc_open, which the sendmail and
 * native transports need, but mail() still works there.
 */
class PhpMailTransport extends AbstractTransport
{
    protected function doSend(SentMessage $message): void
    {
        [$headerBlock, $body] = array_pad(explode("\r\n\r\n", $message->toString(), 2), 2, '');

        $to = '';
        $subject = '';
        $headers = [];

        foreach ($this->unfold($headerBlock) as $line) {
            [$name, $value] = array_pad(explode(':', $line, 2), 2, '');

            match (strtolower(trim($name))) {
                'to' => $to = trim($value),
                'subject' => $subject = trim($value),
                // mail() adds its own Bcc handling; recipients come from the envelope below.
                'bcc' => null,
                default => $headers[] = $line,
            };
        }

        $envelopeTo = implode(', ', array_map(fn ($address) => $address->getAddress(), $message->getEnvelope()->getRecipients()));
        $sender = $message->getEnvelope()->getSender()->getAddress();

        $sent = mail($envelopeTo !== '' ? $envelopeTo : $to, $subject, $body, implode("\r\n", $headers), '-f'.$sender);

        if (! $sent) {
            throw new TransportException('PHP mail() did not accept the message.');
        }
    }

    public function __toString(): string
    {
        return 'phpmail://default';
    }

    /**
     * Join folded header lines back into one line per header.
     *
     * @return list<string>
     */
    private function unfold(string $headerBlock): array
    {
        $lines = [];

        foreach (explode("\r\n", $headerBlock) as $line) {
            if ($lines !== [] && ($line[0] ?? '') !== '' && in_array($line[0], [' ', "\t"], true)) {
                $lines[array_key_last($lines)] .= $line;
            } else {
                $lines[] = $line;
            }
        }

        return $lines;
    }
}
