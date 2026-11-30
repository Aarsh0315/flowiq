<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DemoRequest;
use App\Services\Admin\AdminDashboardService;
use App\Services\Content\ProductContentService;
use App\Services\Email\EmailEvents;
use App\Services\Settings\WebsiteSettings;
use App\Support\CsvSanitizer;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DemoRequestController extends Controller
{
    public function __construct(
        protected AdminDashboardService $dashboardService,
        protected ProductContentService $productService
    ) {}

    /**
     * List, search, filter, and sort Demo Requests (/admin/demo-requests).
     */
    public function index(Request $request): View
    {
        $filters = $this->normalizedFilters($request);
        $query = $this->buildFilteredQuery($filters);

        $demoRequests = $query->paginate(15)->withQueryString();

        $summary = [
            'total_active' => DemoRequest::query()->count(),
            'new_count' => DemoRequest::query()->where('status', DemoRequest::STATUS_NEW)->count(),
            'upcoming_scheduled' => DemoRequest::query()
                ->where('status', DemoRequest::STATUS_SCHEDULED)
                ->whereNotNull('scheduled_at')
                ->where('scheduled_at', '>=', now())
                ->count(),
            'unread_count' => DemoRequest::query()->whereNull('read_at')->count(),
            'archived_count' => DemoRequest::onlyTrashed()->count(),
        ];

        return view('admin.demo-requests.index', array_merge(
            $this->dashboardService->getSharedAdminContext($request->user(), 'demo-requests'),
            [
                'pageTitle' => 'Demo Requests — FlowIQ Admin',
                'pageHeading' => 'Demo Requests',
                'pageSubheading' => 'Review, schedule, annotate, and export product walkthrough requests.',
                'demoRequests' => $demoRequests,
                'filters' => $filters,
                'hasActiveFilters' => $this->hasActiveFilters($filters),
                'summary' => $summary,
                'statuses' => DemoRequest::STATUS_LABELS,
                'productMap' => $this->productNameMap(),
            ]
        ));
    }

    /**
     * Display complete demo request details and manual scheduling panel (/admin/demo-requests/{id}).
     */
    public function show(Request $request, int $id): View
    {
        /** @var DemoRequest $demoRequest */
        $demoRequest = DemoRequest::withTrashed()
            ->with(['notesAuthor', 'leadSource.lead'])
            ->findOrFail($id);

        if ($request->session()->get('keep_demo_unread_once') === $id) {
            $request->session()->forget('keep_demo_unread_once');
        } elseif ($demoRequest->isUnread()) {
            $demoRequest->markAsRead();
            $demoRequest->refresh();
        }

        return view('admin.demo-requests.show', array_merge(
            $this->dashboardService->getSharedAdminContext($request->user(), 'demo-requests'),
            [
                'pageTitle' => $demoRequest->reference . ' — Demo Request | FlowIQ Admin',
                'pageHeading' => 'Demo Request ' . $demoRequest->reference,
                'pageSubheading' => $demoRequest->fullName() . ' · ' . $demoRequest->company_name,
                'demoRequest' => $demoRequest,
                'statuses' => DemoRequest::STATUS_LABELS,
                'timezones' => DemoRequest::COMMON_TIMEZONES,
                'businessTimezone' => app(WebsiteSettings::class)->values()['business_timezone'],
                'productMap' => $this->productNameMap(),
            ]
        ));
    }

    /**
     * Update the workflow status of a demo request with transition and schedule validation.
     */
    public function updateStatus(Request $request, int $id, EmailEvents $emails): RedirectResponse
    {
        return DB::transaction(function () use ($request, $id, $emails): RedirectResponse {
            $validated = $request->validate([
                'status' => ['required', 'string', Rule::in(DemoRequest::validStatuses())],
            ]);

            /** @var DemoRequest $demoRequest */
            $demoRequest = DemoRequest::withTrashed()->findOrFail($id);
            $nextStatus = $validated['status'];

            if (! $demoRequest->canTransitionTo($nextStatus)) {
                $targetLabel = DemoRequest::STATUS_LABELS[$nextStatus];

                return back()->withErrors([
                    'status' => "Cannot change status from {$demoRequest->statusLabel()} to {$targetLabel}. Choose an available status.",
                ]);
            }

            if ($nextStatus === DemoRequest::STATUS_SCHEDULED && $demoRequest->scheduled_at === null) {
                return back()->withErrors([
                    'status' => 'A valid scheduled date and time is required before setting status to Scheduled. Use the Demo Scheduling form to assign a slot.',
                ]);
            }

            $demoRequest->status = $nextStatus;
            if ($demoRequest->isUnread()) {
                $demoRequest->read_at = now();
            }
            $emails->saveDemo($demoRequest);

            return back()->with(
                'admin_notice',
                "Status for {$demoRequest->reference} updated to {$demoRequest->statusLabel()}."
            );
        }, 3);
    }

    /**
     * Manually schedule (or update/clear) a demo walkthrough with timezone handling and optional HTTPS meeting link.
     */
    public function updateSchedule(Request $request, int $id, EmailEvents $emails): RedirectResponse
    {
        return DB::transaction(function () use ($request, $id, $emails): RedirectResponse {
            /** @var DemoRequest $demoRequest */
            $demoRequest = DemoRequest::withTrashed()->findOrFail($id);

            if ($request->boolean('clear_schedule')) {
                $demoRequest->scheduled_at = null;
                $demoRequest->scheduled_timezone = null;
                $demoRequest->meeting_link = null;
                if ($demoRequest->status === DemoRequest::STATUS_SCHEDULED) {
                    $demoRequest->status = DemoRequest::STATUS_CONTACTED;
                }
                $emails->saveDemo($demoRequest);

                return back()->with('admin_notice', "Cleared scheduled slot for {$demoRequest->reference}.");
            }

            $validated = $request->validate([
                'scheduled_date' => ['required', 'date_format:Y-m-d'],
                'scheduled_time' => ['required', 'date_format:H:i'],
                'scheduled_timezone' => ['required', 'string', 'timezone:all'],
                'meeting_link' => ['nullable', 'string', 'max:500', 'url:https'],
            ], [
                'scheduled_date.required' => 'Please choose a demo date.',
                'scheduled_date.date_format' => 'Please provide a valid date in YYYY-MM-DD format.',
                'scheduled_time.required' => 'Please choose a demo time.',
                'scheduled_time.date_format' => 'Please provide a valid 24-hour time (HH:MM).',
                'scheduled_timezone.timezone' => 'Please select a valid timezone.',
                'meeting_link.url' => 'Meeting link must be a valid https:// URL.',
            ]);

            $wallTime = $validated['scheduled_date'] . ' ' . $validated['scheduled_time'];
            $timezone = $validated['scheduled_timezone'];
            $localSlot = Carbon::createFromFormat('!Y-m-d H:i', $wallTime, $timezone);

            if ($localSlot->format('Y-m-d H:i') !== $wallTime) {
                return back()->withInput()->withErrors([
                    'scheduled_time' => 'This time does not exist in the selected timezone. Choose another time.',
                ]);
            }

            $utcSlot = $localSlot->copy()->utc();
            $timestamp = $utcSlot->getTimestamp();
            // Try neighboring UTC offsets to detect a wall time that occurs twice.
            $transitions = $localSlot->getTimezone()->getTransitions($timestamp - 86400, $timestamp + 86400);
            foreach ($transitions as $transition) {
                $candidate = $timestamp + $localSlot->getOffset() - $transition['offset'];
                if ($candidate !== $timestamp
                    && Carbon::createFromTimestamp($candidate, $timezone)->format('Y-m-d H:i') === $wallTime) {
                    return back()->withInput()->withErrors([
                        'scheduled_time' => 'This time occurs twice in the selected timezone. Choose another time or use UTC.',
                    ]);
                }
            }

            if ($utcSlot->lte(now())) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'scheduled_date' => 'Scheduled demo date and time must be in the future.',
                    ]);
            }

            $meetingLink = isset($validated['meeting_link']) ? trim($validated['meeting_link']) : null;

            $demoRequest->scheduled_at = $utcSlot;
            $demoRequest->scheduled_timezone = $validated['scheduled_timezone'];
            $demoRequest->meeting_link = $meetingLink !== '' ? $meetingLink : null;
            $demoRequest->status = DemoRequest::STATUS_SCHEDULED;

            if ($demoRequest->isUnread()) {
                $demoRequest->read_at = now();
            }

            $emails->saveDemo($demoRequest);

            return back()->with(
                'admin_notice',
                "Scheduled {$demoRequest->reference} for {$localSlot->format('M j, Y H:i')} ({$validated['scheduled_timezone']})."
            );
        }, 3);
    }

    /**
     * Save or clear internal administrator notes on a demo request.
     */
    public function updateNotes(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'internal_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        /** @var DemoRequest $demoRequest */
        $demoRequest = DemoRequest::withTrashed()->findOrFail($id);

        $notes = isset($validated['internal_notes']) ? trim($validated['internal_notes']) : null;
        $demoRequest->forceFill([
            'internal_notes' => $notes !== '' ? $notes : null,
            'notes_updated_at' => now(),
            'notes_updated_by' => $request->user()?->id,
        ])->save();

        return back()->with(
            'admin_notice',
            "Internal notes saved for {$demoRequest->reference}."
        );
    }

    /**
     * Toggle read / unread state on a demo request.
     */
    public function toggleRead(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'state' => ['required', 'string', Rule::in(['read', 'unread'])],
        ]);

        /** @var DemoRequest $demoRequest */
        $demoRequest = DemoRequest::withTrashed()->findOrFail($id);

        if ($validated['state'] === 'unread') {
            $demoRequest->markAsUnread();
            $request->session()->flash('keep_demo_unread_once', $id);
            $message = "Marked {$demoRequest->reference} as unread.";
        } else {
            $demoRequest->markAsRead();
            $message = "Marked {$demoRequest->reference} as read.";
        }

        return back()->with('admin_notice', $message);
    }

    /**
     * Soft-delete (archive) an active demo request.
     */
    public function archive(Request $request, int $id): RedirectResponse
    {
        /** @var DemoRequest $demoRequest */
        $demoRequest = DemoRequest::query()->findOrFail($id);
        $reference = $demoRequest->reference;
        $demoRequest->delete();

        if ($request->boolean('redirect_to_index')) {
            return redirect()
                ->route('admin.demo-requests.index')
                ->with('admin_notice', "Demo request {$reference} moved to archive.");
        }

        return back()->with('admin_notice', "Demo request {$reference} moved to archive.");
    }

    /**
     * Restore an archived demo request back to the active queue.
     */
    public function restore(int $id): RedirectResponse
    {
        /** @var DemoRequest $demoRequest */
        $demoRequest = DemoRequest::onlyTrashed()->findOrFail($id);
        $demoRequest->restore();

        return back()->with(
            'admin_notice',
            "Demo request {$demoRequest->reference} restored to the active queue."
        );
    }

    /**
     * Export filtered Demo Requests as a formula-injection-protected CSV file.
     */
    public function export(Request $request): StreamedResponse
    {
        $filters = $this->normalizedFilters($request);
        $query = $this->buildFilteredQuery($filters);
        $productMap = $this->productNameMap();
        $filename = 'flowiq-demo-requests-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($query, $productMap): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, [
                'Reference',
                'Status',
                'Read State',
                'First Name',
                'Last Name',
                'Business Email',
                'Company Name',
                'Selected Product',
                'Preferred Contact Method',
                'Dialing Code',
                'Phone Number',
                'Country',
                'Preferred Language',
                'Business Requirements',
                'Scheduled At (Local)',
                'Scheduled Timezone',
                'Scheduled At (UTC)',
                'Meeting Link',
                'Internal Notes',
                'Submitted At (UTC)',
                'Read At (UTC)',
                'Archived At (UTC)',
            ], escape: '');

            $query->chunk(200, function ($rows) use ($handle, $productMap): void {
                /** @var DemoRequest $row */
                foreach ($rows as $row) {
                    $productName = $productMap[$row->interested_product] ?? $row->interested_product;
                    $localScheduled = $row->scheduledInLocalTimezone();

                    fputcsv($handle, [
                        CsvSanitizer::sanitize($row->reference),
                        CsvSanitizer::sanitize($row->statusLabel()),
                        $row->isUnread() ? 'Unread' : 'Read',
                        CsvSanitizer::sanitize($row->first_name),
                        CsvSanitizer::sanitize($row->last_name),
                        CsvSanitizer::sanitize($row->business_email),
                        CsvSanitizer::sanitize($row->company_name),
                        CsvSanitizer::sanitize($productName),
                        CsvSanitizer::sanitize($row->contactMethodLabel()),
                        CsvSanitizer::sanitize($row->country_code),
                        CsvSanitizer::sanitize($row->phone_number),
                        CsvSanitizer::sanitize($row->country),
                        CsvSanitizer::sanitize($row->preferred_language),
                        CsvSanitizer::sanitize($row->business_requirements),
                        $localScheduled ? $localScheduled->format('Y-m-d H:i') : '',
                        CsvSanitizer::sanitize($row->scheduled_timezone),
                        $row->scheduled_at?->utc()->format('Y-m-d H:i:s') ?? '',
                        CsvSanitizer::sanitize($row->meeting_link),
                        CsvSanitizer::sanitize($row->internal_notes),
                        $row->submitted_at?->utc()->format('Y-m-d H:i:s') ?? '',
                        $row->read_at?->utc()->format('Y-m-d H:i:s') ?? '',
                        $row->deleted_at?->utc()->format('Y-m-d H:i:s') ?? '',
                    ], escape: '');
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
        ]);
    }

    /**
     * @return array{scope: string, q: string, status: string, read: string, product: string, sort: string}
     */
    protected function normalizedFilters(Request $request): array
    {
        $scope = $request->query('scope') === 'archived' ? 'archived' : 'active';
        $q = is_string($request->query('q')) ? mb_substr(trim($request->query('q')), 0, 120) : '';

        $rawStatus = is_string($request->query('status')) ? trim($request->query('status')) : '';
        $status = in_array($rawStatus, DemoRequest::validStatuses(), true) ? $rawStatus : '';

        $rawRead = is_string($request->query('read')) ? trim($request->query('read')) : '';
        $read = in_array($rawRead, ['unread', 'read'], true) ? $rawRead : '';

        $validSlugs = array_keys($this->productNameMap());
        $rawProduct = is_string($request->query('product')) ? trim($request->query('product')) : '';
        $product = in_array($rawProduct, $validSlugs, true) ? $rawProduct : '';

        $rawSort = is_string($request->query('sort')) ? trim($request->query('sort')) : 'newest';
        $sort = in_array($rawSort, ['newest', 'oldest', 'scheduled_soonest', 'name_asc', 'status'], true)
            ? $rawSort
            : 'newest';

        return [
            'scope' => $scope,
            'q' => $q,
            'status' => $status,
            'read' => $read,
            'product' => $product,
            'sort' => $sort,
        ];
    }

    /**
     * @param  array{scope: string, q: string, status: string, read: string, product: string, sort: string}  $filters
     */
    protected function hasActiveFilters(array $filters): bool
    {
        return $filters['q'] !== ''
            || $filters['status'] !== ''
            || $filters['read'] !== ''
            || $filters['product'] !== ''
            || $filters['sort'] !== 'newest';
    }

    /**
     * @param  array{scope: string, q: string, status: string, read: string, product: string, sort: string}  $filters
     * @return Builder<DemoRequest>
     */
    protected function buildFilteredQuery(array $filters): Builder
    {
        $query = $filters['scope'] === 'archived'
            ? DemoRequest::onlyTrashed()
            : DemoRequest::query();

        if ($filters['q'] !== '') {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], mb_strtolower($filters['q']));
            $pattern = '%' . $escaped . '%';

            $query->where(function (Builder $sub) use ($pattern): void {
                $sub->whereRaw("LOWER(reference) LIKE ? ESCAPE '\\'", [$pattern])
                    ->orWhereRaw("LOWER(first_name) LIKE ? ESCAPE '\\'", [$pattern])
                    ->orWhereRaw("LOWER(last_name) LIKE ? ESCAPE '\\'", [$pattern])
                    ->orWhereRaw("LOWER(first_name || ' ' || last_name) LIKE ? ESCAPE '\\'", [$pattern])
                    ->orWhereRaw("LOWER(business_email) LIKE ? ESCAPE '\\'", [$pattern])
                    ->orWhereRaw("LOWER(company_name) LIKE ? ESCAPE '\\'", [$pattern])
                    ->orWhereRaw("LOWER(COALESCE(phone_number, '')) LIKE ? ESCAPE '\\'", [$pattern])
                    ->orWhereRaw("LOWER(business_requirements) LIKE ? ESCAPE '\\'", [$pattern]);
            });
        }

        if ($filters['status'] !== '') {
            $query->where('status', $filters['status']);
        }

        if ($filters['read'] === 'unread') {
            $query->whereNull('read_at');
        } elseif ($filters['read'] === 'read') {
            $query->whereNotNull('read_at');
        }

        if ($filters['product'] !== '') {
            $query->where('interested_product', $filters['product']);
        }

        return match ($filters['sort']) {
            'oldest' => $query->orderBy('submitted_at', 'asc')->orderBy('id', 'asc'),
            'scheduled_soonest' => $query
                ->orderByRaw('CASE WHEN scheduled_at IS NULL THEN 1 ELSE 0 END ASC')
                ->orderBy('scheduled_at', 'asc')
                ->orderBy('submitted_at', 'desc')->orderByDesc('id'),
            'name_asc' => $query->orderBy('first_name', 'asc')->orderBy('last_name', 'asc')->orderBy('id'),
            'status' => $query->orderBy('status', 'asc')->orderBy('submitted_at', 'desc')->orderByDesc('id'),
            default => $query->orderBy('submitted_at', 'desc')->orderBy('id', 'desc'),
        };
    }

    /**
     * @return array<string, string>
     */
    protected function productNameMap(): array
    {
        $map = [];
        foreach ($this->productService->getInternalProducts() as $prod) {
            $map[$prod['slug']] = $prod['name'];
        }

        return $map;
    }
}
