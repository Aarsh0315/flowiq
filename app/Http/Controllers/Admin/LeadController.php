<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveLeadRequest;
use App\Models\Lead;
use App\Models\LeadSource;
use App\Models\User;
use App\Services\Admin\AdminDashboardService;
use App\Services\Admin\LeadMetrics;
use App\Services\Admin\LeadWorkflow;
use App\Services\Content\ProductContentService;
use App\Services\Settings\WebsiteSettings;
use App\Support\CsvSanitizer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LeadController extends Controller
{
    public function __construct(
        private AdminDashboardService $dashboard,
        private ProductContentService $products,
        private LeadMetrics $metrics,
        private LeadWorkflow $workflow,
    ) {}

    public function index(Request $request)
    {
        $filters = $this->filters($request);
        $query = $this->filtered($filters);
        $board = $filters['view'] === 'kanban';
        $leads = $query->paginate($board ? 28 : 15)->withQueryString();

        return view('admin.leads.index', $this->context($request, 'Leads', 'Manage prospects and track your sales pipeline.') + [
            'leads' => $leads,
            'lanes' => $board ? $leads->getCollection()->groupBy('status') : collect(),
            'stageCounts' => $board ? $this->filtered($filters)->reorder()->selectRaw('status, count(*) as total')
                ->groupBy('status')->pluck('total', 'status') : collect(),
            'filters' => $filters,
            'summary' => $this->metrics->summary(),
            'administrators' => $this->administrators(),
        ]);
    }

    public function create(Request $request)
    {
        $email = $request->old('email');
        $phone = $request->old('phone');

        return view('admin.leads.form', $this->context($request, 'Create Lead') + [
            'lead' => new Lead(['priority' => 'normal', 'currency' => app(WebsiteSettings::class)->values()['lead_currency']]),
            'administrators' => $this->administrators(),
            'matches' => Lead::matchingCustomer(is_string($email) ? $email : null, is_string($phone) ? $phone : null)->limit(10)->get(),
        ]);
    }

    public function store(SaveLeadRequest $request)
    {
        $attributes = $request->leadAttributes();
        $lead = $this->workflow->write(function () use ($request, $attributes): Lead {
            if (! $request->boolean('separate_prospect') && Lead::matchingCustomer($attributes['email'] ?? null, $attributes['phone'] ?? null)->exists()) {
                throw ValidationException::withMessages(['email' => 'A lead already matches this email or phone. Review the matches before creating a separate prospect.']);
            }

            if (filled($attributes['assigned_to'] ?? null)) {
                abort_unless(User::find($attributes['assigned_to'])?->isAdmin(), 422);
            }

            $lead = Lead::create($attributes + ['status' => 'new']);
            $lead->sources()->create(['type' => 'manual']);
            $this->workflow->record($lead, $request->user(), 'created', 'Lead created manually.');

            return $lead;
        });

        return to_route('admin.leads.show', $lead)->with('admin_notice', 'Lead created.');
    }

    public function show(Request $request, int $id)
    {
        $lead = Lead::withTrashed()->with(['assignee', 'sources.enquiry', 'sources.demo'])->findOrFail($id);

        return view('admin.leads.show', $this->context($request, $lead->full_name, $lead->reference) + [
            'lead' => $lead,
            'activities' => $lead->activities()->with('actor')->latest('id')->paginate(15, ['*'], 'activity_page')->withQueryString()->fragment('activity'),
            'followUps' => $lead->followUps()->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
                ->orderBy('due_at')->orderBy('id')->paginate(10, ['*'], 'follow_up_page')->withQueryString()->fragment('follow-ups'),
        ]);
    }

    public function edit(Request $request, Lead $lead)
    {
        return view('admin.leads.form', $this->context($request, 'Edit Lead', $lead->reference) + [
            'lead' => $lead,
            'administrators' => $this->administrators($lead->assigned_to),
            'matches' => collect(),
        ]);
    }

    public function update(SaveLeadRequest $request, Lead $lead)
    {
        $this->workflow->write(function () use ($request, $lead): void {
            $current = Lead::findOrFail($lead->id);
            $attributes = $request->leadAttributes();
            if (($attributes['assigned_to'] ?? null) != $current->assigned_to && filled($attributes['assigned_to'] ?? null)) {
                abort_unless(User::find($attributes['assigned_to'])?->isAdmin(), 422);
            }

            $current->fill($attributes);
            $changes = array_intersect_key([
                'full_name' => 'name', 'email' => 'email', 'phone' => 'phone', 'company_name' => 'company',
                'interested_product' => 'interested product', 'assigned_to' => 'assigned administrator',
                'priority' => 'priority', 'estimated_value_minor' => 'estimated value', 'currency' => 'currency',
                'internal_notes' => 'internal notes',
            ], $current->getDirty());

            if ($changes) {
                $current->save();
                $this->workflow->record($current, $request->user(), 'updated', 'Updated '.implode(', ', $changes).'.');
            }
        });

        return to_route('admin.leads.show', $lead)->with('admin_notice', 'Lead saved.');
    }

    public function status(Request $request, Lead $lead)
    {
        $data = $request->validate([
            'status' => ['required', 'string', Rule::in(array_keys(Lead::STATUSES))],
            'lost_reason' => ['nullable', 'required_if:status,lost', 'string', 'max:2000'],
        ]);

        $this->workflow->write(function () use ($request, $lead, $data): void {
            $current = Lead::findOrFail($lead->id);
            $previous = $current->status;
            $current->fill([
                'status' => $data['status'],
                'lost_reason' => $data['status'] === 'lost' ? $data['lost_reason'] : null,
            ]);
            if ($current->isDirty()) {
                $current->save();
                $description = $previous === $current->status
                    ? 'Updated the loss reason.'
                    : 'Moved from '.Lead::STATUSES[$previous].' to '.Lead::STATUSES[$current->status].'.';

                $this->workflow->record($current, $request->user(), 'status_changed',
                    $description.($current->lost_reason ? ' Reason: '.$current->lost_reason : ''));
            }
        });

        return back()->with('admin_notice', 'Pipeline stage saved.');
    }

    public function archive(Request $request, Lead $lead)
    {
        $this->workflow->write(function () use ($request, $lead): void {
            $current = Lead::findOrFail($lead->id);
            $current->delete();
            $this->workflow->record($current, $request->user(), 'archived', 'Lead archived.');
        });

        return to_route('admin.leads.show', $lead)->with('admin_notice', 'Lead archived.');
    }

    public function restore(Request $request, int $id)
    {
        $this->workflow->write(function () use ($request, $id): void {
            $lead = Lead::onlyTrashed()->findOrFail($id);
            $lead->restore();
            $this->workflow->record($lead, $request->user(), 'restored', 'Lead restored.');
        });

        return to_route('admin.leads.show', $id)->with('admin_notice', 'Lead restored.');
    }

    public function preflight(Request $request, string $type, int $id)
    {
        $submission = $this->workflow->submission($type, $id);
        $key = $type === 'enquiry' ? 'contact_enquiry_id' : 'demo_request_id';
        $linked = LeadSource::where($key, $id)->first();
        if ($linked) {
            return to_route('admin.leads.show', $linked->lead_id);
        }

        $customer = $this->workflow->customer($submission);

        return view('admin.leads.convert', $this->context($request, 'Convert to Lead', $submission->reference) + [
            'submission' => $submission,
            'sourceType' => $type,
            'customer' => $customer,
            'matches' => Lead::matchingCustomer($customer['email'], $customer['phone'])
                ->orderByDesc('id')->paginate(15)->withQueryString(),
        ]);
    }

    public function convert(Request $request, string $type, int $id)
    {
        $data = $request->validate([
            'lead_id' => ['nullable', 'integer', 'min:1'],
            'separate_prospect' => ['sometimes', 'accepted'],
        ]);
        $lead = $this->workflow->convert(
            $type, $id, isset($data['lead_id']) ? (int) $data['lead_id'] : null,
            $request->boolean('separate_prospect'), $request->user()
        );

        return to_route('admin.leads.show', $lead)->with('admin_notice', 'Submission linked to lead.');
    }

    public function export(Request $request)
    {
        $query = $this->filtered($this->filters($request));
        $products = $this->productMap();

        return response()->streamDownload(function () use ($query, $products): void {
            $output = fopen('php://output', 'w');
            fputcsv($output, [
                'Reference', 'Name', 'Email', 'Phone', 'Company', 'Product', 'Sources', 'Assigned Administrator',
                'Stage', 'Priority', 'Estimated Deal Value', 'Currency', 'Lost Reason', 'Internal Notes',
                'Created At (UTC)', 'Archived At (UTC)',
            ], escape: '');

            foreach ($query->lazy(200) as $lead) {
                $sources = $lead->sources->pluck('type')->unique()->map(fn ($type) => LeadSource::TYPES[$type])->implode(', ');
                $row = [
                    $lead->reference, $lead->full_name, $lead->email, $lead->phone, $lead->company_name,
                    $products[$lead->interested_product] ?? $lead->interested_product, $sources, $lead->assignee?->name,
                    Lead::STATUSES[$lead->status], Lead::PRIORITIES[$lead->priority],
                    $lead->estimated_value_minor === null ? null : Lead::formatMinor($lead->estimated_value_minor),
                    $lead->currency, $lead->lost_reason, $lead->internal_notes,
                    $lead->created_at?->utc()->toDateTimeString(), $lead->deleted_at?->utc()->toDateTimeString(),
                ];

                fputcsv($output, array_map([CsvSanitizer::class, 'sanitize'], $row), escape: '');
            }
            fclose($output);
        }, 'flowiq-leads-'.now()->toDateString().'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    private function filters(Request $request): array
    {
        $filters = [];
        foreach ([
            'scope' => ['active', 'archived'],
            'view' => ['table', 'kanban'],
            'status' => array_keys(Lead::STATUSES),
            'priority' => array_keys(Lead::PRIORITIES),
            'source' => array_keys(LeadSource::TYPES),
            'product' => array_keys($this->productMap()),
            'sort' => ['newest', 'oldest', 'name', 'updated'],
        ] as $key => $choices) {
            $value = $request->query($key);
            $filters[$key] = in_array($value, $choices, true) ? $value : '';
        }

        $search = $request->query('q');
        $assignee = $request->query('assigned_to');
        $filters['q'] = is_string($search) ? mb_substr(trim($search), 0, 120) : '';
        $filters['assigned_to'] = is_string($assignee) && ($assignee === 'unassigned' || ctype_digit($assignee)) ? $assignee : '';

        return $filters;
    }

    private function filtered(array $filters): Builder
    {
        $query = Lead::with(['assignee', 'sources']);
        if ($filters['scope'] === 'archived') {
            $query->onlyTrashed();
        }

        if ($filters['q'] !== '') {
            $pattern = '%'.addcslashes(mb_strtolower($filters['q']), '\\%_').'%';
            $query->where(function (Builder $search) use ($pattern): void {
                foreach (['reference', 'full_name', 'email', 'phone', 'company_name'] as $column) {
                    $search->orWhereRaw("LOWER({$column}) LIKE ? ESCAPE '\\'", [$pattern]);
                }
            });
        }

        foreach (['status' => 'status', 'priority' => 'priority', 'product' => 'interested_product'] as $key => $column) {
            if ($filters[$key] !== '') {
                $query->where($column, $filters[$key]);
            }
        }

        if ($filters['source'] !== '') {
            $query->whereHas('sources', fn ($query) => $query->where('type', $filters['source']));
        }

        if ($filters['assigned_to'] === 'unassigned') {
            $query->whereNull('assigned_to');
        } elseif ($filters['assigned_to'] !== '') {
            $query->where('assigned_to', $filters['assigned_to']);
        }

        return match ($filters['sort']) {
            'oldest' => $query->orderBy('id'),
            'name' => $query->orderBy('full_name')->orderBy('id'),
            'updated' => $query->latest('updated_at')->latest('id'),
            default => $query->latest('id'),
        };
    }

    private function context(Request $request, string $heading, string $subheading = ''): array
    {
        return $this->dashboard->getSharedAdminContext($request->user(), 'leads') + [
            'pageTitle' => $heading.' — FlowIQ Admin',
            'pageHeading' => $heading,
            'pageSubheading' => $subheading,
            'productMap' => $this->productMap(),
        ];
    }

    private function productMap(): array
    {
        return array_column($this->products->getInternalProducts(), 'name', 'slug');
    }

    private function administrators(?int $current = null)
    {
        return User::query()->where(fn ($query) => $query->where('is_admin', true)->where('is_active', true))
            ->when($current, fn ($query) => $query->orWhere('id', $current))->orderBy('name')->get(['id', 'name', 'is_admin', 'is_active']);
    }
}
