<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\LeadFollowUp;
use App\Services\Admin\AdminDashboardService;
use App\Services\Admin\LeadWorkflow;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LeadFollowUpController extends Controller
{
    public function __construct(private LeadWorkflow $workflow) {}

    public function index(Request $request, AdminDashboardService $dashboard)
    {
        $scope = $request->query('scope') === 'overdue' ? 'overdue' : 'upcoming';
        $followUps = LeadFollowUp::with('lead.assignee')->where('status', 'pending')
            ->whereHas('lead', fn ($query) => $query->whereNull('deleted_at'))
            ->where('due_at', $scope === 'overdue' ? '<' : '>=', now())
            ->orderBy('due_at')->orderBy('id')->paginate(15)->withQueryString();

        return view('admin.leads.follow-ups', $dashboard->getSharedAdminContext($request->user(), 'leads') + [
            'pageTitle' => 'Lead Follow-ups — FlowIQ Admin',
            'pageHeading' => 'Lead Follow-ups',
            'pageSubheading' => 'Review upcoming and overdue follow-ups in UTC.',
            'followUps' => $followUps,
            'scope' => $scope,
        ]);
    }

    public function store(Request $request, Lead $lead)
    {
        $data = $this->schedule($request);

        $this->workflow->write(function () use ($request, $lead, $data): void {
            $current = Lead::findOrFail($lead->id);
            $followUp = $current->followUps()->create($data + ['status' => 'pending']);
            $this->record($request, $current, $followUp, 'scheduled');
        });

        return to_route('admin.leads.show', $lead)->with('admin_notice', 'Follow-up scheduled.');
    }

    public function update(Request $request, Lead $lead, int $followUp)
    {
        $action = $request->validate(['action' => ['required', 'string', Rule::in(['reschedule', 'complete', 'cancel'])]])['action'];
        $data = $action === 'reschedule' ? $this->schedule($request) : [];

        $this->workflow->write(function () use ($request, $lead, $followUp, $action, $data): void {
            $current = Lead::findOrFail($lead->id);
            $item = $current->followUps()->findOrFail($followUp);

            if ($item->status !== 'pending') {
                throw ValidationException::withMessages(['action' => 'Only pending follow-ups can be changed.']);
            }

            if ($action === 'reschedule') {
                $item->update($data);
            } else {
                $item->update([
                    'status' => $action === 'complete' ? 'completed' : 'cancelled',
                    'resolved_at' => now(),
                ]);
            }

            $this->record($request, $current, $item, match ($action) {
                'reschedule' => 'rescheduled',
                'complete' => 'completed',
                'cancel' => 'cancelled',
            });
        });

        return to_route('admin.leads.show', $lead)->with('admin_notice', 'Follow-up updated.');
    }

    private function schedule(Request $request): array
    {
        $data = $request->validate([
            'type' => ['required', 'string', Rule::in(array_keys(LeadFollowUp::TYPES))],
            'due_at' => ['required', 'date_format:Y-m-d\TH:i'],
            'notes' => ['nullable', 'string', 'max:4000'],
        ]);
        $data['due_at'] = Carbon::createFromFormat('!Y-m-d\TH:i', $data['due_at'], 'UTC');
        if ($data['due_at']->lte(now())) {
            throw ValidationException::withMessages(['due_at' => 'Choose a future date and time in UTC.']);
        }

        return $data;
    }

    private function record(Request $request, Lead $lead, LeadFollowUp $item, string $action): void
    {
        $label = LeadFollowUp::TYPES[$item->type];
        $time = $item->due_at->format('M j, Y H:i').' UTC';
        $this->workflow->record($lead, $request->user(), 'follow_up_'.$action, "{$label} follow-up {$action} for {$time}.");
    }
}
