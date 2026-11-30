<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactEnquiry;
use App\Services\Admin\AdminDashboardService;
use App\Services\Content\ProductContentService;
use App\Support\CsvSanitizer;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ContactEnquiryController extends Controller
{
    public function __construct(
        protected AdminDashboardService $dashboardService,
        protected ProductContentService $productService
    ) {}

    /**
     * List, search, filter, and sort Contact Enquiries (/admin/enquiries).
     */
    public function index(Request $request): View
    {
        $filters = $this->normalizedFilters($request);
        $query = $this->buildFilteredQuery($filters);

        $enquiries = $query->paginate(15)->withQueryString();

        $summary = [
            'total_active' => ContactEnquiry::query()->count(),
            'new_count' => ContactEnquiry::query()->where('status', ContactEnquiry::STATUS_NEW)->count(),
            'unread_count' => ContactEnquiry::query()->whereNull('read_at')->count(),
            'resolved_count' => ContactEnquiry::query()
                ->whereIn('status', [ContactEnquiry::STATUS_RESOLVED, ContactEnquiry::STATUS_CLOSED])
                ->count(),
            'archived_count' => ContactEnquiry::onlyTrashed()->count(),
        ];

        return view('admin.enquiries.index', array_merge(
            $this->dashboardService->getSharedAdminContext($request->user(), 'enquiries'),
            [
                'pageTitle' => 'Contact Enquiries — FlowIQ Admin',
                'pageHeading' => 'Contact Enquiries',
                'pageSubheading' => 'Review, triage, annotate, and export public business enquiries.',
                'enquiries' => $enquiries,
                'filters' => $filters,
                'hasActiveFilters' => $this->hasActiveFilters($filters),
                'summary' => $summary,
                'statuses' => ContactEnquiry::STATUS_LABELS,
                'productMap' => $this->productNameMap(),
            ]
        ));
    }

    /**
     * Display complete enquiry details and mark unread enquiries as read (/admin/enquiries/{id}).
     */
    public function show(Request $request, int $id): View
    {
        /** @var ContactEnquiry $enquiry */
        $enquiry = ContactEnquiry::withTrashed()
            ->with(['notesAuthor', 'leadSource.lead'])
            ->findOrFail($id);

        if ($enquiry->isUnread() && ! $request->session()->pull('keep_unread_once', false)) {
            $enquiry->markAsRead();
            $enquiry->refresh();
        }

        return view('admin.enquiries.show', array_merge(
            $this->dashboardService->getSharedAdminContext($request->user(), 'enquiries'),
            [
                'pageTitle' => $enquiry->reference . ' — Contact Enquiry | FlowIQ Admin',
                'pageHeading' => 'Enquiry ' . $enquiry->reference,
                'pageSubheading' => 'Submitted by ' . $enquiry->full_name . ' · ' . $enquiry->company_name,
                'enquiry' => $enquiry,
                'statuses' => ContactEnquiry::STATUS_LABELS,
                'productMap' => $this->productNameMap(),
            ]
        ));
    }

    /**
     * Update the workflow status of an enquiry.
     */
    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(ContactEnquiry::validStatuses())],
        ]);

        /** @var ContactEnquiry $enquiry */
        $enquiry = ContactEnquiry::withTrashed()->findOrFail($id);
        $enquiry->status = $validated['status'];
        if ($enquiry->isUnread()) {
            $enquiry->read_at = now();
        }
        $enquiry->save();

        return back()->with(
            'admin_notice',
            "Status for {$enquiry->reference} updated to {$enquiry->statusLabel()}."
        );
    }

    /**
     * Save or clear internal administrator notes on an enquiry.
     */
    public function updateNotes(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'internal_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        /** @var ContactEnquiry $enquiry */
        $enquiry = ContactEnquiry::withTrashed()->findOrFail($id);

        $notes = isset($validated['internal_notes']) ? trim($validated['internal_notes']) : null;
        $enquiry->forceFill([
            'internal_notes' => $notes !== '' ? $notes : null,
            'notes_updated_at' => now(),
            'notes_updated_by' => $request->user()?->id,
        ])->save();

        return back()->with(
            'admin_notice',
            "Internal notes saved for {$enquiry->reference}."
        );
    }

    /**
     * Explicitly mark an enquiry as read or unread.
     */
    public function toggleRead(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'state' => ['required', 'string', Rule::in(['read', 'unread'])],
        ]);

        /** @var ContactEnquiry $enquiry */
        $enquiry = ContactEnquiry::withTrashed()->findOrFail($id);

        if ($validated['state'] === 'unread') {
            $enquiry->markAsUnread();
            $request->session()->put('keep_unread_once', true);
            $message = "Marked {$enquiry->reference} as unread.";
        } else {
            $enquiry->markAsRead();
            $message = "Marked {$enquiry->reference} as read.";
        }

        return back()->with('admin_notice', $message);
    }

    /**
     * Soft-delete (archive) an active enquiry.
     */
    public function archive(Request $request, int $id): RedirectResponse
    {
        /** @var ContactEnquiry $enquiry */
        $enquiry = ContactEnquiry::query()->findOrFail($id);
        $reference = $enquiry->reference;
        $enquiry->delete();

        if ($request->boolean('redirect_to_index')) {
            return redirect()
                ->route('admin.enquiries.index')
                ->with('admin_notice', "Enquiry {$reference} moved to archive.");
        }

        return back()->with('admin_notice', "Enquiry {$reference} moved to archive.");
    }

    /**
     * Restore a soft-deleted (archived) enquiry back to the active inbox.
     */
    public function restore(int $id): RedirectResponse
    {
        /** @var ContactEnquiry $enquiry */
        $enquiry = ContactEnquiry::onlyTrashed()->findOrFail($id);
        $enquiry->restore();

        return back()->with(
            'admin_notice',
            "Enquiry {$enquiry->reference} restored to the active inbox."
        );
    }

    /**
     * Export filtered Contact Enquiries as a formula-injection-protected CSV file.
     */
    public function export(Request $request): StreamedResponse
    {
        $filters = $this->normalizedFilters($request);
        $query = $this->buildFilteredQuery($filters);
        $productMap = $this->productNameMap();
        $filename = 'flowiq-contact-enquiries-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($query, $productMap): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, [
                'Reference',
                'Status',
                'Read State',
                'Full Name',
                'Business Email',
                'Company Name',
                'Enquiry Focus',
                'Product of Interest',
                'Message',
                'Internal Notes',
                'Submitted At (UTC)',
                'Read At (UTC)',
                'Archived At (UTC)',
            ], escape: '');

            $query->chunk(200, function ($rows) use ($handle, $productMap): void {
                /** @var ContactEnquiry $row */
                foreach ($rows as $row) {
                    $productName = $row->related_product
                        ? ($productMap[$row->related_product] ?? $row->related_product)
                        : 'Not specified';

                    fputcsv($handle, [
                        CsvSanitizer::sanitize($row->reference),
                        CsvSanitizer::sanitize($row->statusLabel()),
                        $row->isUnread() ? 'Unread' : 'Read',
                        CsvSanitizer::sanitize($row->full_name),
                        CsvSanitizer::sanitize($row->business_email),
                        CsvSanitizer::sanitize($row->company_name),
                        CsvSanitizer::sanitize($row->enquiry_type),
                        CsvSanitizer::sanitize($productName),
                        CsvSanitizer::sanitize($row->message),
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
        $status = in_array($rawStatus, ContactEnquiry::validStatuses(), true) ? $rawStatus : '';

        $rawRead = is_string($request->query('read')) ? trim($request->query('read')) : '';
        $read = in_array($rawRead, ['unread', 'read'], true) ? $rawRead : '';

        $validSlugs = array_keys($this->productNameMap());
        $rawProduct = is_string($request->query('product')) ? trim($request->query('product')) : '';
        $product = ($rawProduct === 'none' || in_array($rawProduct, $validSlugs, true)) ? $rawProduct : '';

        $rawSort = is_string($request->query('sort')) ? trim($request->query('sort')) : 'newest';
        $sort = in_array($rawSort, ['newest', 'oldest', 'name_asc', 'status'], true) ? $rawSort : 'newest';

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
     * @return Builder<ContactEnquiry>
     */
    protected function buildFilteredQuery(array $filters): Builder
    {
        $query = $filters['scope'] === 'archived'
            ? ContactEnquiry::onlyTrashed()
            : ContactEnquiry::query();

        if ($filters['q'] !== '') {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], mb_strtolower($filters['q']));
            $pattern = '%' . $escaped . '%';

            $query->where(function (Builder $sub) use ($pattern): void {
                $sub->whereRaw("LOWER(reference) LIKE ? ESCAPE '\\'", [$pattern])
                    ->orWhereRaw("LOWER(full_name) LIKE ? ESCAPE '\\'", [$pattern])
                    ->orWhereRaw("LOWER(business_email) LIKE ? ESCAPE '\\'", [$pattern])
                    ->orWhereRaw("LOWER(company_name) LIKE ? ESCAPE '\\'", [$pattern])
                    ->orWhereRaw("LOWER(enquiry_type) LIKE ? ESCAPE '\\'", [$pattern])
                    ->orWhereRaw("LOWER(message) LIKE ? ESCAPE '\\'", [$pattern]);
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

        if ($filters['product'] === 'none') {
            $query->whereNull('related_product');
        } elseif ($filters['product'] !== '') {
            $query->where('related_product', $filters['product']);
        }

        return match ($filters['sort']) {
            'oldest' => $query->orderBy('submitted_at', 'asc')->orderBy('id', 'asc'),
            'name_asc' => $query->orderBy('full_name', 'asc')->orderBy('submitted_at', 'desc'),
            'status' => $query->orderBy('status', 'asc')->orderBy('submitted_at', 'desc'),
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
