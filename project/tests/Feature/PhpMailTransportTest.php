<?php

namespace App\Mail\Transport {
    use Tests\Feature\PhpMailTransportTest;

    /**
     * Test double for PHP's mail(): the transport calls mail() unqualified,
     * so this namespaced function is used instead of the real one.
     */
    function mail(string $to, string $subject, string $message, string $headers = '', string $params = ''): bool
    {
        PhpMailTransportTest::$calls[] = compact('to', 'subject', 'message', 'headers', 'params');

        return PhpMailTransportTest::$accept;
    }
}

namespace Tests\Feature {

    use Illuminate\Support\Facades\Mail;
    use Symfony\Component\Mailer\Exception\TransportException;
    use Tests\TestCase;

    class PhpMailTransportTest extends TestCase
    {
        /** @var list<array<string, string>> */
        public static array $calls = [];

        public static bool $accept = true;

        protected function setUp(): void
        {
            parent::setUp();
            self::$calls = [];
            self::$accept = true;
            config(['mail.default' => 'phpmail', 'mail.from.address' => 'info@example.com', 'mail.from.name' => 'Example']);
        }

        public function test_it_sends_through_php_mail_with_separate_to_and_subject(): void
        {
            Mail::raw('New order JT-2026-0001', function ($message) {
                $message->to('owner@example.com')->subject('New order');
            });

            $this->assertCount(1, self::$calls);
            $call = self::$calls[0];
            $this->assertSame('owner@example.com', $call['to']);
            $this->assertSame('New order', $call['subject']);
            $this->assertStringContainsString('New order JT-2026-0001', $call['message']);
            $this->assertStringContainsString('From: Example <info@example.com>', $call['headers']);
            $this->assertStringNotContainsString("\r\nTo:", "\r\n".$call['headers']);
            $this->assertStringNotContainsString("\r\nSubject:", "\r\n".$call['headers']);
            $this->assertSame('-finfo@example.com', $call['params']);
        }

        public function test_a_refused_message_raises_an_error(): void
        {
            self::$accept = false;

            $this->expectException(TransportException::class);

            Mail::raw('Hello', fn ($message) => $message->to('owner@example.com')->subject('Hi'));
        }
    }
}
