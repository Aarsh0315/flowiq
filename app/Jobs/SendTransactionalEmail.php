<?php

namespace App\Jobs;

use App\Models\EmailNotification;
use App\Notifications\TransactionalEmail;
use App\Services\Email\EmailContent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Notifications\Channels\MailChannel;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class SendTransactionalEmail implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 30;

    public function __construct(public int $emailId, public int $generation)
    {
        $this->onConnection('database')->onQueue('emails');
    }

    public function backoff(): array
    {
        return [15, 60];
    }

    public function handle(EmailContent $content, MailChannel $mail): void
    {
        $row = EmailNotification::query()->whereKey($this->emailId)->where('generation', $this->generation);
        if (! (clone $row)->where('status', 'queued')->update([
            'status' => 'sending',
            'attempts' => DB::raw('attempts + 1'),
            'attempted_at' => now(),
            'error_code' => null,
        ])) {
            // A timed out worker may have handed off the message before it stopped.
            if ((clone $row)->where('status', 'sending')->where('attempted_at', '<=', now()->subSeconds(60))->update([
                'status' => 'failed', 'error_code' => 'outcome_unknown',
            ])) {
                $this->fail(new RuntimeException('Email transport outcome could not be determined.'));
            }

            return;
        }

        try {
            $email = $row->firstOrFail();
            $data = $content->build($email);
            if (! $data) {
                $row->update(['status' => 'skipped', 'error_code' => 'obsolete', 'attempts' => DB::raw('attempts - 1')]);

                return;
            }

            $notifiable = (new AnonymousNotifiable)->route('mail', $email->recipient);
            if (! $mail->send($notifiable, new TransactionalEmail($data))) {
                throw new RuntimeException('The mail channel did not return a transport result.');
            }
        } catch (Throwable) {
            $row->update(['status' => 'queued', 'error_code' => 'transport_error']);

            // Laravel persists failed-job exceptions. Provider messages may contain
            // credentials, recipient data, or message content.
            throw new RuntimeException('FlowIQ email transport or preparation failed.');
        }

        // If persisting the receipt fails, the reserved row stays in progress.
        // A later worker flags its outcome as unknown instead of resending it.
        $row->update(['status' => 'sent', 'sent_at' => now()]);
    }

    public function failed(?Throwable $exception): void
    {
        EmailNotification::query()->whereKey($this->emailId)->where('generation', $this->generation)
            ->whereIn('status', ['queued', 'sending'])->update([
                'status' => 'failed',
                'error_code' => DB::raw("CASE WHEN status = 'sending' THEN 'outcome_unknown' ELSE 'transport_error' END"),
            ]);
    }
}
