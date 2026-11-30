<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailNotification extends Model
{
    public const TYPES = [
        'contact_acknowledgement' => 'Contact acknowledgement',
        'contact_admin' => 'New contact enquiry',
        'demo_acknowledgement' => 'Demo request acknowledgement',
        'demo_admin' => 'New demo request',
        'demo_scheduled' => 'Demo confirmed',
        'demo_rescheduled' => 'Demo rescheduled',
        'demo_cancelled' => 'Demo appointment cancelled',
        'follow_up' => 'Follow-up reminder',
    ];

    public const STATUSES = [
        'pending' => 'Awaiting queue',
        'queued' => 'Queued',
        'sending' => 'In progress',
        'sent' => 'Sent to transport',
        'failed' => 'Failed',
        'skipped' => 'Skipped',
    ];

    public const ERRORS = [
        'transport_error' => 'The email transport or message preparation failed.',
        'outcome_unknown' => 'The worker stopped before recording a result. Check the transport before retrying.',
        'obsolete' => 'The related record changed or is no longer available.',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['attempted_at' => 'datetime', 'sent_at' => 'datetime', 'attempts' => 'integer', 'generation' => 'integer'];
    }
}
