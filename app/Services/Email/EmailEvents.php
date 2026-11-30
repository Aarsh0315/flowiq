<?php

namespace App\Services\Email;

use App\Models\ContactEnquiry;
use App\Models\DemoRequest;
use App\Models\LeadFollowUp;
use App\Services\Settings\WebsiteSettings;

class EmailEvents
{
    public function __construct(private EmailOutbox $outbox, private WebsiteSettings $settings) {}

    public function submitted(ContactEnquiry|DemoRequest $record): void
    {
        $settings = $this->settings->values();
        $prefix = $record instanceof DemoRequest ? 'demo' : 'contact';

        if ($settings['email_customer_ack']) {
            $this->outbox->add($prefix.'_acknowledgement', $record->business_email, $record->id, $record->reference);
        }
        if ($settings['email_admin_enabled']) {
            foreach ($this->recipients() as $address) {
                $this->outbox->add($prefix.'_admin', $address, $record->id, $record->reference);
            }
        }
    }

    public function saveDemo(DemoRequest $demo): void
    {
        $previous = $demo->getOriginal('status') === DemoRequest::STATUS_SCHEDULED && $demo->getOriginal('scheduled_at');
        $confirmed = $demo->status === DemoRequest::STATUS_SCHEDULED && $demo->scheduled_at;
        $changed = $previous !== $confirmed || $demo->isDirty(['scheduled_at', 'scheduled_timezone', 'meeting_link']);
        $event = match (true) {
            $confirmed && ! $previous => 'demo_scheduled',
            $confirmed && $changed => 'demo_rescheduled',
            $previous && ! $confirmed && in_array($demo->status, [DemoRequest::STATUS_CANCELLED, DemoRequest::STATUS_CONTACTED], true) => 'demo_cancelled',
            default => null,
        };

        if ($changed) {
            $demo->email_revision = (int) $demo->email_revision + 1;
        }
        $demo->save();

        if ($event && ! $demo->trashed() && $this->settings->values()['email_demo_changes']) {
            $this->outbox->add($event, $demo->business_email, $demo->id, $demo->reference, (string) $demo->email_revision);
        }
    }

    public function dueFollowUps(): int
    {
        $settings = $this->settings->values();
        if (! $settings['email_admin_enabled'] || ! $settings['email_follow_ups']) {
            return 0;
        }

        $created = 0;
        LeadFollowUp::query()->where('status', 'pending')->where('due_at', '<=', now())
            ->whereHas('lead', fn ($query) => $query->whereNull('deleted_at'))
            ->with('lead.assignee')->chunkById(100, function ($items) use (&$created): void {
                foreach ($items as $item) {
                    $lead = $item->lead;
                    $recipients = $lead->assignee?->isAdmin() ? [$lead->assignee->email] : $this->recipients();
                    foreach ($recipients as $recipient) {
                        $created += (int) $this->outbox->add('follow_up', $recipient, $item->id, $lead->reference, $item->due_at->toDateTimeString());
                    }
                }
            });

        return $created;
    }

    private function recipients(): array
    {
        $addresses = $this->settings->values()['email_recipients'];

        return $addresses ? explode("\n", $addresses) : [];
    }
}
