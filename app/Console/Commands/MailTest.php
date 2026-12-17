<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

/**
 * php artisan hopn:mail-test you@example.com
 *
 * Sends one real test email with the live settings and prints the exact error if it fails.
 * Use it on the server when visitors say "I did not get the confirmation email".
 */
class MailTest extends Command
{
    protected $signature = 'hopn:mail-test {to : Email address that should receive the test mail}';
    protected $description = 'Send a test email with the current mail settings and show what is wrong if it fails.';

    public function handle(): int
    {
        $mailer = (string) config('mail.default');
        $cfg = (array) config("mail.mailers.$mailer", []);

        $this->line('Mailer            : ' . $mailer);
        $this->line('Host : port       : ' . ($cfg['host'] ?? '-') . ' : ' . ($cfg['port'] ?? '-'));
        $this->line('Encryption        : ' . ($cfg['encryption'] ?? 'none'));
        $this->line('Username set      : ' . (!empty($cfg['username']) ? 'yes' : 'NO'));
        $this->line('From address      : ' . config('mail.from.address') . ' (' . config('mail.from.name') . ')');
        $this->line('Admin notices to  : ' . config('hopn.admin_email', env('ADMIN_EMAIL', 'admin@hopn.eu')));
        $this->line('Queue connection  : ' . config('queue.default') . '  (website emails are sent right after the page is shown, no worker needed)');
        $this->newLine();

        if (in_array($mailer, ['log', 'array'], true)) {
            $this->warn("MAIL_MAILER is '$mailer': emails are NOT delivered, they are only written to the log. Set MAIL_MAILER=smtp and the MAIL_* values.");
        }
        if (in_array(($cfg['host'] ?? ''), ['mailpit', 'localhost', '127.0.0.1', 'smtp.mailtrap.io', 'sandbox.smtp.mailtrap.io'], true)) {
            $this->warn('MAIL_HOST looks like a local/test server. On the live server it must be the real SMTP host of your mail provider.');
        }
        if (str_ends_with((string) config('mail.from.address'), '@example.com')) {
            $this->warn('MAIL_FROM_ADDRESS is still the example value. Use an address of your own domain (for example info@hopn.eu).');
        }

        try {
            Mail::raw('This is a test email from the HOPn website (hopn:mail-test). If you can read this, sending works.', function ($m) {
                $m->to($this->argument('to'))->subject('HOPn website – mail test');
            });
        } catch (\Throwable $e) {
            $this->error('SENDING FAILED: ' . $e->getMessage());
            return self::FAILURE;
        }

        $this->info('Sent. Check the inbox (and spam folder) of ' . $this->argument('to') . '.');
        return self::SUCCESS;
    }
}
