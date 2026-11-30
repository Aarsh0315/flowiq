<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminActivityLog extends Model
{
    public const UPDATED_AT = null;

    public const MODULES = [
        'authentication' => 'Authentication', 'enquiries' => 'Contact Enquiries', 'demo-requests' => 'Demo Requests',
        'leads' => 'Leads', 'follow-ups' => 'Follow-ups', 'products' => 'Products',
        'settings' => 'Website Settings', 'email-logs' => 'Email Logs', 'profile' => 'Admin Profile',
    ];

    public const ACTIONS = [
        'login' => 'Signed in', 'logout' => 'Signed out', 'created' => 'Created', 'updated' => 'Updated',
        'stage_changed' => 'Pipeline stage changed', 'status_changed' => 'Status changed', 'scheduled' => 'Scheduled',
        'schedule_cleared' => 'Schedule cleared', 'rescheduled' => 'Rescheduled', 'completed' => 'Completed',
        'cancelled' => 'Cancelled', 'archived' => 'Archived', 'restored' => 'Restored',
        'source_linked' => 'Source linked', 'publication_changed' => 'Publication changed', 'password_changed' => 'Password changed', 'retry_requested' => 'Email retry requested',
    ];

    protected $fillable = ['actor_id', 'actor_name', 'module', 'action', 'record_id', 'record_reference', 'changed_fields'];

    protected function casts(): array
    {
        return ['changed_fields' => 'array'];
    }
}
