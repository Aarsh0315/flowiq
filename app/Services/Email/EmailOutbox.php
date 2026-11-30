<?php

namespace App\Services\Email;

use App\Jobs\SendTransactionalEmail;
use App\Models\EmailNotification;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class EmailOutbox
{
    public function add(string $type, string $recipient, int $recordId, string $reference, ?string $version = null): bool
    {
        $recipient = trim($recipient);
        $key = hash('sha256', json_encode([$type, strtolower($recipient), $recordId, $version], JSON_THROW_ON_ERROR));
        $now = now();
        $added = EmailNotification::query()->insertOrIgnore([
            'event_key' => $key,
            'type' => $type,
            'recipient' => $recipient,
            'record_id' => $recordId,
            'record_reference' => $reference,
            'event_version' => $version,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        if ($added) {
            DB::afterCommit(function () use ($key): void {
                $this->safelyQueue($key);
            });
        }

        return (bool) $added;
    }

    public function retry(EmailNotification $email): bool
    {
        $changed = EmailNotification::query()->whereKey($email->id)->where('status', 'failed')->update([
            'status' => 'pending',
            'error_code' => null,
            'generation' => DB::raw('generation + 1'),
        ]);

        if ($changed) {
            DB::afterCommit(fn () => $this->safelyQueue($email->event_key));
        }

        return (bool) $changed;
    }

    public function queuePending(): void
    {
        EmailNotification::query()->where('status', 'pending')->select('id', 'event_key')
            ->chunkById(100, fn ($rows) => $rows->each(fn (EmailNotification $row) => $this->safelyQueue($row->event_key)));
    }

    private function safelyQueue(string $key): void
    {
        try {
            DB::transaction(function () use ($key): void {
                // Claim first to avoid a deferred SQLite read-to-write upgrade.
                $claimed = EmailNotification::where('event_key', $key)->where('status', 'pending')->update(['status' => 'queued']);
                if (! $claimed) {
                    return;
                }

                $email = EmailNotification::where('event_key', $key)->firstOrFail();
                // This is a separate transaction after the business commit. The job and
                // queued state are committed together on the same database connection.
                Bus::dispatch((new SendTransactionalEmail($email->id, $email->generation))->beforeCommit());
            }, 3);
        } catch (Throwable) {
            Log::warning('A FlowIQ email is awaiting queue recovery.');
        }
    }
}
