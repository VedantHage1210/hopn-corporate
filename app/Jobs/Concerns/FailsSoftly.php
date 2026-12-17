<?php

namespace App\Jobs\Concerns;

use Illuminate\Support\Facades\Log;

/**
 * Email jobs now run right after the web response, in the same PHP process.
 * A mail problem (wrong SMTP login, server down) must then be written to the log and nothing else.
 * When the job really runs on a queue worker the error is thrown again, so the worker can retry it as before.
 */
trait FailsSoftly
{
    protected function failSoftly(\Throwable $e, string $what, array $context = []): void
    {
        Log::error($what . ' failed: ' . $e->getMessage(), $context + [
            'mailer' => config('mail.default'),
            'host'   => config('mail.mailers.' . config('mail.default') . '.host'),
        ]);

        // A real queue worker gets the error back (so it can retry). A job run inline (sync / after the response) must stay silent.
        if ($this->job !== null && ! ($this->job instanceof \Illuminate\Queue\Jobs\SyncJob)) {
            throw $e;
        }
    }
}
