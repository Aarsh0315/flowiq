<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailNotification;
use App\Services\Admin\AdminAudit;
use App\Services\Admin\AdminDashboardService;
use App\Services\Email\EmailOutbox;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EmailLogController extends Controller
{
    public function index(Request $request, AdminDashboardService $dashboard)
    {
        $type = $request->query('type');
        $type = is_string($type) && isset(EmailNotification::TYPES[$type]) ? $type : '';
        $status = $request->query('status');
        $status = is_string($status) && isset(EmailNotification::STATUSES[$status]) ? $status : '';
        $search = $request->query('q');
        $search = is_string($search) ? mb_substr(trim($search), 0, 120) : '';

        $query = EmailNotification::query()->latest('id');
        if ($type !== '') {
            $query->where('type', $type);
        }
        if ($status !== '') {
            $query->where('status', $status);
        }
        if ($search !== '') {
            $pattern = '%'.addcslashes(mb_strtolower($search), '\\%_').'%';
            $query->where(fn ($query) => $query
                ->whereRaw("LOWER(recipient) LIKE ? ESCAPE '\\'", [$pattern])
                ->orWhereRaw("LOWER(record_reference) LIKE ? ESCAPE '\\'", [$pattern]));
        }

        $counts = EmailNotification::query()->selectRaw('status, COUNT(*) AS total')
            ->groupBy('status')->pluck('total', 'status');

        return view('admin.email-logs.index', $dashboard->getSharedAdminContext($request->user(), 'email-logs') + [
            'pageTitle' => 'Email Logs — FlowIQ Admin',
            'pageHeading' => 'Email Logs',
            'pageSubheading' => 'Track transactional email jobs and transport outcomes.',
            'emails' => $query->paginate(20)->withQueryString(),
            'types' => EmailNotification::TYPES,
            'statuses' => EmailNotification::STATUSES,
            'errorLabels' => EmailNotification::ERRORS,
            'filters' => ['q' => $search, 'type' => $type, 'status' => $status],
            'summary' => [
                'Total Notifications' => [$counts->sum(), 'mail', 'All'],
                'Queued Notifications' => [$counts->only(['pending', 'queued', 'sending'])->sum(), 'clock', 'Active'],
                'Sent to Transport' => [$counts['sent'] ?? 0, 'check-circle-2', 'Transport'],
                'Failed Notifications' => [$counts['failed'] ?? 0, 'alert-circle', 'Needs review'],
            ],
        ]);
    }

    public function retry(Request $request, EmailNotification $emailNotification, EmailOutbox $outbox, AdminAudit $audit)
    {
        DB::transaction(function () use ($request, $emailNotification, $outbox, $audit): void {
            if (! $outbox->retry($emailNotification)) {
                throw ValidationException::withMessages(['email' => 'Only failed notifications can be retried.']);
            }

            $audit->record($request->user(), 'email-logs', 'retry_requested', $emailNotification->id, $emailNotification->record_reference);
        });

        return back()->with('admin_notice', 'Email retry requested.');
    }
}
