<?php

namespace Coretik\Tests\Integration;

use Coretik\Tests\Integration\Fixtures\FixtureEmail;

/**
 * Email sent directly (coretik()->email()->...->send()), without the Mailer: wp_mail with MockPHPMailer
 */
class EmailSendTest extends IntegrationTestCase
{
    public function set_up(): void
    {
        parent::set_up();
        reset_phpmailer_instance();
    }

    public function testSendWithoutAttachmentsRaisesNoDeprecation(): void
    {
        $deprecations = [];
        \set_error_handler(function (int $level, string $message, string $file, int $line) use (&$deprecations) {
            $deprecations[] = \sprintf('%s (%s:%d)', $message, $file, $line);
            return true;
        }, E_DEPRECATED | E_USER_DEPRECATED);

        try {
            $sent = (new FixtureEmail())
                ->setTo(['name' => 'Pierre Dupont', 'email' => 'pierre.dupont@example.org'])
                ->setSubject('Bienvenue')
                ->useTemplate('account/welcome', ['name' => 'Pierre', 'url' => 'https://example.org/compte'])
                ->send();
        } finally {
            \restore_error_handler();
        }

        $this->assertSame([], $deprecations, 'wp_mail() gets an array of attachments');
        $this->assertTrue($sent);

        $mail = tests_retrieve_phpmailer_instance()->get_sent();
        $this->assertSame('pierre.dupont@example.org', $mail->to[0][0]);
        $this->assertSame('Bienvenue', $mail->subject);
        $this->assertSame([], tests_retrieve_phpmailer_instance()->getAttachments());
    }

    public function testAttachmentsDefaultToAnEmptyList(): void
    {
        $this->assertSame([], (new FixtureEmail())->attachments);
    }
}
