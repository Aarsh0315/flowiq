<?php

namespace App\Observers;

use App\Models\ContactEnquiry;
use App\Models\DemoRequest;
use App\Models\Lead;
use App\Models\LeadFollowUp;
use App\Models\LeadSource;
use App\Models\Product;
use App\Services\Admin\AdminAudit;
use Illuminate\Database\Eloquent\Model;

class AdminMutationObserver
{
    public function __construct(private AdminAudit $audit) {}

    public function created(Model $model): void
    {
        $action = match (true) {
            $model instanceof LeadFollowUp => 'scheduled',
            $model instanceof LeadSource => $model->type === 'manual' ? null : 'source_linked',
            $model instanceof Lead => 'created',
            default => null,
        };
        if ($action) {
            $this->record($model, $action);
        }
    }

    public function updated(Model $model): void
    {
        $fields = match (true) {
            $model instanceof ContactEnquiry => ['status' => 'Status', 'internal_notes' => 'Internal notes', 'read_at' => 'Read state'],
            $model instanceof DemoRequest => [
                'status' => 'Status', 'internal_notes' => 'Internal notes', 'read_at' => 'Read state',
                'scheduled_at' => 'Scheduled time', 'scheduled_timezone' => 'Scheduled timezone', 'meeting_link' => 'Meeting link',
            ],
            $model instanceof Lead => [
                'status' => 'Pipeline stage', 'priority' => 'Priority', 'lost_reason' => 'Loss reason',
                'full_name' => 'Customer name', 'email' => 'Customer email', 'phone' => 'Customer phone',
                'company_name' => 'Company', 'interested_product' => 'Product', 'assigned_to' => 'Assignee',
                'estimated_value_minor' => 'Estimated value', 'currency' => 'Currency', 'internal_notes' => 'Internal notes',
            ],
            $model instanceof LeadFollowUp => ['status' => 'Status', 'type' => 'Type', 'due_at' => 'Due time', 'notes' => 'Notes'],
            $model instanceof Product => [
                'name' => 'Name', 'short_description' => 'Short description', 'detailed_description' => 'Detailed description',
                'development_status' => 'Development status', 'display_order' => 'Display order',
                'is_visible' => 'Visibility', 'is_featured' => 'Featured', 'seo_title' => 'SEO title', 'meta_description' => 'Meta description',
            ],
            default => [],
        };
        $changed = array_intersect_key($fields, $model->getChanges());
        if (! $changed) {
            return;
        }

        $action = match (true) {
            $model instanceof LeadFollowUp => isset($changed['status']) ? $model->status : 'rescheduled',
            $model instanceof DemoRequest && request()->routeIs('admin.demo-requests.update-schedule') => $model->scheduled_at ? 'scheduled' : 'schedule_cleared',
            $model instanceof Lead && isset($changed['status']) => 'stage_changed',
            isset($changed['status']) => 'status_changed',
            isset($changed['is_visible']) || isset($changed['is_featured']) => 'publication_changed',
            default => 'updated',
        };

        $this->record($model, $action, $changed);
    }

    public function deleted(Model $model): void
    {
        $this->record($model, 'archived');
    }

    public function restored(Model $model): void
    {
        $this->record($model, 'restored');
    }

    private function record(Model $model, string $action, array $fields = []): void
    {
        if (! app()->bound('request')) {
            return;
        }
        $request = request();
        if (! $request->routeIs('admin.*') || $request->isMethodSafe() || ! ($actor = $request->user())?->isAdmin()) {
            return;
        }

        [$module, $reference] = match (true) {
            $model instanceof ContactEnquiry => ['enquiries', $model->reference],
            $model instanceof DemoRequest => ['demo-requests', $model->reference],
            $model instanceof Lead => ['leads', $model->reference],
            $model instanceof LeadSource => ['leads', $model->lead->reference],
            $model instanceof LeadFollowUp => ['follow-ups', 'Lead #'.$model->lead_id],
            $model instanceof Product => ['products', $model->slug],
        };

        $id = $model instanceof LeadSource ? $model->lead_id : $model->getKey();
        $this->audit->record($actor, $module, $action, $id, $reference, $fields);
    }
}
