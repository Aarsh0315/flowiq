<?php

namespace App\Services\Email;

use App\Models\ContactEnquiry;
use App\Models\DemoRequest;
use App\Models\EmailNotification;
use App\Models\LeadFollowUp;
use App\Services\Settings\WebsiteSettings;

class EmailContent
{
    public function __construct(private WebsiteSettings $settings) {}

    public function build(EmailNotification $email): ?array
    {
        $settings = $this->settings->values();
        $base = [
            'brand' => $settings['business_name'],
            'tagline' => $settings['brand_tagline'],
            'replyTo' => $settings['business_email'],
            'reference' => $email->record_reference,
            'details' => [],
            'url' => null,
            'linkLabel' => null,
        ];

        if ($email->type === 'follow_up') {
            $item = LeadFollowUp::with('lead.assignee')->find($email->record_id);
            if (! $item || $item->status !== 'pending' || ! $item->lead || $item->lead->trashed()
                || $email->event_version !== $item->due_at->toDateTimeString()) {
                return null;
            }
            $assignee = $item->lead->assignee;
            $recipients = $assignee?->isAdmin() ? [$assignee->email] : explode("\n", (string) $settings['email_recipients']);
            if (! $settings['email_admin_enabled'] || ! $settings['email_follow_ups'] || ! in_array($email->recipient, $recipients, true)) {
                return null;
            }

            return array_replace($base, [
                'title' => 'Lead follow-up due',
                'intro' => 'A follow-up requires your attention.',
                'details' => [
                    'Type' => LeadFollowUp::TYPES[$item->type],
                    'Due' => $item->due_at->copy()->setTimezone($settings['business_timezone'])->format('M j, Y · H:i T').' ('.$settings['business_timezone'].')',
                ],
                'url' => route('admin.leads.show', $item->lead_id).'#follow-ups',
                'linkLabel' => 'Review follow-up',
            ]);
        }

        $isContact = str_starts_with($email->type, 'contact_');
        $record = $isContact ? ContactEnquiry::withTrashed()->find($email->record_id) : DemoRequest::withTrashed()->find($email->record_id);
        if (! $record) {
            return null;
        }

        if (str_ends_with($email->type, '_admin')) {
            if (! $settings['email_admin_enabled'] || ! in_array($email->recipient, explode("\n", (string) $settings['email_recipients']), true)) {
                return null;
            }

            return array_replace($base, [
                'title' => $isContact ? 'New contact enquiry' : 'New demo request',
                'intro' => $isContact ? 'A customer submitted a contact enquiry.' : 'A customer requested a demo. An appointment has not been confirmed.',
                'url' => route($isContact ? 'admin.enquiries.show' : 'admin.demo-requests.show', $record->id),
                'linkLabel' => $isContact ? 'Review enquiry' : 'Review demo request',
            ]);
        }

        if ($email->recipient !== $record->business_email) {
            return null;
        }

        if (str_ends_with($email->type, '_acknowledgement')) {
            if (! $settings['email_customer_ack']) {
                return null;
            }

            return array_replace($base, [
                'title' => $isContact ? 'We received your enquiry' : 'We received your demo request',
                'intro' => $isContact
                    ? 'Thank you for getting in touch. Our team will review your enquiry and follow up.'
                    : 'Thank you for requesting a walkthrough. This acknowledges your request. Our team will contact you to confirm an appointment.',
            ]);
        }

        if (! $settings['email_demo_changes'] || $record->trashed() || $email->event_version !== (string) $record->email_revision) {
            return null;
        }

        if ($email->type === 'demo_cancelled') {
            return array_replace($base, [
                'title' => 'Your demo appointment was cancelled',
                'intro' => 'Your previously confirmed appointment has been cancelled. You can request another walkthrough if you would like to arrange a new time.',
                'url' => route('demo.show'),
                'linkLabel' => 'Request a demo',
            ]);
        }

        $slot = $record->scheduledInLocalTimezone();
        if (! $slot || $record->status !== DemoRequest::STATUS_SCHEDULED || $record->scheduled_at->isPast()) {
            return null;
        }

        return array_replace($base, [
            'title' => $email->type === 'demo_rescheduled' ? 'Your demo has been rescheduled' : 'Your demo is confirmed',
            'intro' => $email->type === 'demo_rescheduled' ? 'Please use the updated appointment details below.' : 'Your walkthrough is confirmed for the time below.',
            'details' => ['Appointment' => $slot->format('M j, Y · H:i T').' ('.$slot->timezoneName.')'],
            'url' => $record->meeting_link,
            'linkLabel' => 'Open meeting link',
        ]);
    }
}
