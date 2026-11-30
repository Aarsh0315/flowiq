<?php

namespace App\Services\Admin;

use App\Models\ContactEnquiry;
use App\Models\DemoRequest;
use App\Models\User;
use App\Services\Content\ProductContentService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

class AdminDashboardService
{
    public function __construct(
        protected ProductContentService $productService,
        protected LeadMetrics $leadMetrics
    ) {}

    /**
     * Shared layout context for every authenticated Admin view.
     *
     * @return array<string, mixed>
     */
    public function getSharedAdminContext(?User $user, string $activeNav = 'dashboard'): array
    {
        $hasEnquiries = Schema::hasTable('contact_enquiries');
        $hasDemos = Schema::hasTable('demo_requests');

        $unreadEnquiriesCount = $hasEnquiries
            ? ContactEnquiry::query()->whereNull('read_at')->count()
            : 0;

        $unreadDemoCount = $hasDemos
            ? DemoRequest::query()->whereNull('read_at')->count()
            : 0;

        $unreadTotalCount = $unreadEnquiriesCount + $unreadDemoCount;
        $productMap = $this->productNameMap();

        $notificationItems = collect();

        if ($hasEnquiries) {
            $enquiryAlerts = ContactEnquiry::query()
                ->whereNull('read_at')
                ->orderByDesc('submitted_at')
                ->limit(5)
                ->get()
                ->map(fn (ContactEnquiry $item): array => [
                    'type' => 'enquiry',
                    'type_label' => 'Enquiry',
                    'title' => $item->full_name . ' (' . $item->company_name . ')',
                    'subtitle' => $item->enquiry_type,
                    'href' => route('admin.enquiries.show', $item->id),
                    'submitted_at' => $item->submitted_at,
                ]);
            $notificationItems = $notificationItems->concat($enquiryAlerts);
        }

        if ($hasDemos) {
            $demoAlerts = DemoRequest::query()
                ->whereNull('read_at')
                ->orderByDesc('submitted_at')
                ->limit(5)
                ->get()
                ->map(fn (DemoRequest $item): array => [
                    'type' => 'demo',
                    'type_label' => 'Demo Request',
                    'title' => $item->fullName() . ' (' . $item->company_name . ')',
                    'subtitle' => $productMap[$item->interested_product] ?? $item->interested_product,
                    'href' => route('admin.demo-requests.show', $item->id),
                    'submitted_at' => $item->submitted_at,
                ]);
            $notificationItems = $notificationItems->concat($demoAlerts);
        }

        $unreadNotifications = $notificationItems
            ->sortByDesc(fn (array $entry) => $entry['submitted_at']?->getTimestamp() ?? 0)
            ->take(6)
            ->values();

        return [
            'activeNav' => $activeNav,
            'sidebarItems' => $this->getSidebarNavigation($unreadEnquiriesCount, $unreadDemoCount),
            'unreadEnquiriesCount' => $unreadEnquiriesCount,
            'unreadDemoCount' => $unreadDemoCount,
            'unreadTotalCount' => $unreadTotalCount,
            'unreadNotifications' => $unreadNotifications,
            'adminUser' => $user,
        ];
    }

    /**
     * Returns the complete FlowIQ Admin sidebar navigation definition.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getSidebarNavigation(int $unreadEnquiriesCount = 0, int $unreadDemoCount = 0): array
    {
        return [
            [
                'key' => 'dashboard',
                'label' => 'Dashboard',
                'icon' => 'layout-dashboard',
                'route' => 'admin.dashboard',
                'params' => [],
                'coming_soon' => false,
                'badge_count' => 0,
            ],
            [
                'key' => 'enquiries',
                'label' => 'Contact Enquiries',
                'icon' => 'mail',
                'route' => 'admin.enquiries.index',
                'params' => [],
                'coming_soon' => false,
                'badge_count' => $unreadEnquiriesCount,
            ],
            [
                'key' => 'demo-requests',
                'label' => 'Demo Requests',
                'icon' => 'calendar',
                'route' => 'admin.demo-requests.index',
                'params' => [],
                'coming_soon' => false,
                'badge_count' => $unreadDemoCount,
            ],
            [
                'key' => 'leads',
                'label' => 'Leads',
                'icon' => 'users',
                'route' => 'admin.leads.index',
                'params' => [],
                'coming_soon' => false,
                'badge_count' => 0,
            ],
            [
                'key' => 'products',
                'label' => 'Products',
                'icon' => 'boxes',
                'route' => 'admin.modules.show',
                'params' => ['module' => 'products'],
                'coming_soon' => true,
                'badge_count' => 0,
            ],
            [
                'key' => 'settings',
                'label' => 'Website Settings',
                'icon' => 'settings',
                'route' => 'admin.modules.show',
                'params' => ['module' => 'settings'],
                'coming_soon' => true,
                'badge_count' => 0,
            ],
            [
                'key' => 'activity-logs',
                'label' => 'Activity Logs',
                'icon' => 'activity',
                'route' => 'admin.modules.show',
                'params' => ['module' => 'activity-logs'],
                'coming_soon' => true,
                'badge_count' => 0,
            ],
            [
                'key' => 'profile',
                'label' => 'Admin Profile',
                'icon' => 'user',
                'route' => 'admin.modules.show',
                'params' => ['module' => 'profile'],
                'coming_soon' => true,
                'badge_count' => 0,
            ],
        ];
    }

    /**
     * Dashboard data integrating live Contact Enquiries and Demo Requests.
     *
     * @return array<string, mixed>
     */
    public function getDashboardData(): array
    {
        $leadSummary = $this->leadMetrics->summary();
        $hasEnquiries = Schema::hasTable('contact_enquiries');
        $hasDemos = Schema::hasTable('demo_requests');
        $productMap = $this->productNameMap();

        // Contact Enquiries counts
        $totalEnquiries = $hasEnquiries ? ContactEnquiry::query()->count() : 0;
        $newEnquiries = $hasEnquiries
            ? ContactEnquiry::query()->where('status', ContactEnquiry::STATUS_NEW)->count()
            : 0;
        $unreadEnquiries = $hasEnquiries
            ? ContactEnquiry::query()->whereNull('read_at')->count()
            : 0;
        $todayEnquiries = $hasEnquiries
            ? ContactEnquiry::query()->where('submitted_at', '>=', now()->startOfDay())->count()
            : 0;

        $recentEnquiries = $hasEnquiries
            ? ContactEnquiry::query()
                ->orderByDesc('submitted_at')
                ->orderByDesc('id')
                ->limit(5)
                ->get()
            : collect();

        // Demo Requests counts
        $totalDemoRequests = $hasDemos ? DemoRequest::query()->count() : 0;
        $newDemoRequests = $hasDemos
            ? DemoRequest::query()->where('status', DemoRequest::STATUS_NEW)->count()
            : 0;
        $unreadDemoRequests = $hasDemos
            ? DemoRequest::query()->whereNull('read_at')->count()
            : 0;
        $upcomingScheduledDemos = $hasDemos
            ? DemoRequest::query()
                ->where('status', DemoRequest::STATUS_SCHEDULED)
                ->whereNotNull('scheduled_at')
                ->where('scheduled_at', '>=', now())
                ->count()
            : 0;

        $recentDemoRequests = $hasDemos
            ? DemoRequest::query()
                ->orderByDesc('submitted_at')
                ->orderByDesc('id')
                ->limit(5)
                ->get()
            : collect();

        // Enquiry Activity 7D / 30D + Demo counts
        $series7d = $this->buildEnquirySeries(7, $hasEnquiries, $hasDemos);
        $series30d = $this->buildEnquirySeries(30, $hasEnquiries, $hasDemos);

        // Live Product Interest distribution from Demo Requests
        $countsByProduct = [];
        if ($hasDemos && $totalDemoRequests > 0) {
            $countsByProduct = DemoRequest::query()
                ->selectRaw('interested_product, COUNT(*) as aggregate')
                ->groupBy('interested_product')
                ->pluck('aggregate', 'interested_product')
                ->all();
        }

        $publicProducts = $this->productService->getAllProducts();
        $productInterestItems = array_map(function (array $product) use ($countsByProduct, $totalDemoRequests): array {
            $slug = $product['slug'];
            $count = (int) ($countsByProduct[$slug] ?? 0);
            $percentage = $totalDemoRequests > 0
                ? (int) round(($count / $totalDemoRequests) * 100)
                : 0;

            return [
                'name' => $product['name'],
                'slug' => $slug,
                'status' => $product['status'],
                'count' => $count,
                'percentage' => $percentage,
            ];
        }, $publicProducts);

        return [
            'leadSummary' => $leadSummary,
            'productMap' => $productMap,
            'enquirySummary' => [
                'total' => $totalEnquiries,
                'new' => $newEnquiries,
                'unread' => $unreadEnquiries,
                'today' => $todayEnquiries,
            ],
            'demoSummary' => [
                'total' => $totalDemoRequests,
                'new' => $newDemoRequests,
                'unread' => $unreadDemoRequests,
                'upcoming_scheduled' => $upcomingScheduledDemos,
            ],
            'metrics' => [
                [
                    'key' => 'total_enquiries',
                    'label' => 'Total Enquiries',
                    'value' => $totalEnquiries,
                    'icon' => 'mail',
                    'badge' => $newEnquiries . ' new',
                    'footnote' => $unreadEnquiries . ' unread · ' . $todayEnquiries . ' received today',
                ],
                [
                    'key' => 'total_demo_requests',
                    'label' => 'Total Demo Requests',
                    'value' => $totalDemoRequests,
                    'icon' => 'calendar',
                    'badge' => $upcomingScheduledDemos . ' scheduled',
                    'footnote' => $newDemoRequests . ' new · ' . $upcomingScheduledDemos . ' upcoming scheduled',
                ],
                [
                    'label' => 'Total Leads',
                    'value' => $leadSummary['total'],
                    'icon' => 'users',
                    'badge' => 'CRM',
                    'footnote' => 'All stages in the lead workspace',
                ],
                [
                    'label' => 'New Leads',
                    'value' => $leadSummary['new'],
                    'icon' => 'user-plus',
                    'badge' => 'New',
                    'footnote' => 'Awaiting first contact',
                ],
                [
                    'label' => 'Active Leads',
                    'value' => $leadSummary['active'],
                    'icon' => 'activity',
                    'badge' => 'Open',
                    'footnote' => 'New through Negotiation',
                ],
                [
                    'label' => 'Converted Leads',
                    'value' => $leadSummary['converted'],
                    'icon' => 'user-check',
                    'badge' => 'Inbound',
                    'footnote' => 'Leads linked to an enquiry or demo request',
                ],
                [
                    'label' => 'Upcoming Follow-ups',
                    'value' => $leadSummary['followUps']['upcoming'],
                    'icon' => 'calendar',
                    'badge' => 'Pending',
                    'footnote' => 'Scheduled reminders for administrators',
                ],
                [
                    'label' => 'Overdue Follow-ups',
                    'value' => $leadSummary['followUps']['overdue'],
                    'icon' => 'clock',
                    'badge' => 'Pending',
                    'footnote' => 'Past-due reminders for administrators',
                ],
            ],
            'enquiryActivity' => [
                'total_7d' => $series7d['total'],
                'total_30d' => $series30d['total'],
                'demos_7d' => $series7d['demos_total'],
                'demos_30d' => $series30d['demos_total'],
                'max_y_7d' => $series7d['max_y'],
                'max_y_30d' => $series30d['max_y'],
                'ticks_7d' => $series7d['ticks'],
                'ticks_30d' => $series30d['ticks'],
                'days_7d' => $series7d['points'],
                'days_30d' => $series30d['points'],
                'polyline_7d' => $series7d['polyline'],
                'polyline_30d' => $series30d['polyline'],
            ],
            'productInterest' => [
                'total' => $totalDemoRequests,
                'items' => $productInterestItems,
            ],
            'recentEnquiries' => $recentEnquiries,
            'recentDemoRequests' => $recentDemoRequests,
            'quickActions' => [
                [
                    'title' => 'Manage Demo Requests',
                    'description' => 'Review and schedule incoming product walkthrough requests.',
                    'icon' => 'calendar',
                    'href' => route('admin.demo-requests.index'),
                    'external' => false,
                ],
                [
                    'title' => 'Manage Contact Enquiries',
                    'description' => 'Triage, annotate, and export incoming business enquiries.',
                    'icon' => 'mail',
                    'href' => route('admin.enquiries.index'),
                    'external' => false,
                ],
                [
                    'title' => 'Open Public Book a Demo',
                    'description' => 'Inspect the live Book a Demo form in a new tab.',
                    'icon' => 'external-link',
                    'href' => route('demo.show'),
                    'external' => true,
                ],
                [
                    'title' => 'Open Public Contact Page',
                    'description' => 'Inspect the live Contact submission form in a new tab.',
                    'icon' => 'external-link',
                    'href' => route('contact.index'),
                    'external' => true,
                ],
            ],
        ];
    }

    /**
     * Build SVG coordinate series for the Enquiry Activity chart over N days.
     *
     * @return array{total: int, demos_total: int, max_y: int, ticks: list<int>, points: list<array<string, mixed>>, polyline: string}
     */
    protected function buildEnquirySeries(int $daysCount, bool $hasEnquiries, bool $hasDemos): array
    {
        $startDate = now()->subDays($daysCount - 1)->startOfDay();

        $countsByDay = [];
        if ($hasEnquiries) {
            $timestamps = ContactEnquiry::query()
                ->where('submitted_at', '>=', $startDate)
                ->pluck('submitted_at');

            foreach ($timestamps as $ts) {
                $key = Carbon::parse($ts)->format('Y-m-d');
                $countsByDay[$key] = ($countsByDay[$key] ?? 0) + 1;
            }
        }

        $demosTotal = $hasDemos
            ? DemoRequest::query()->where('submitted_at', '>=', $startDate)->count()
            : 0;

        $rawDays = [];
        $total = 0;
        $peak = 0;

        for ($i = $daysCount - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $key = $date->format('Y-m-d');
            $count = $countsByDay[$key] ?? 0;
            $total += $count;
            $peak = max($peak, $count);

            $rawDays[] = [
                'date_key' => $key,
                'label' => $daysCount <= 7 ? $date->format('D') : $date->format('M j'),
                'full_date' => $date->format('M j, Y'),
                'enquiries' => $count,
            ];
        }

        $maxY = max(6, (int) ceil(max(1, $peak) / 3) * 3);
        $ticks = [$maxY, (int) round($maxY * 2 / 3), (int) round($maxY / 3), 0];

        $xStart = 58.0;
        $xEnd = 526.0;
        $yTop = 24.0;
        $yBottom = 144.0;
        $stepX = count($rawDays) > 1 ? ($xEnd - $xStart) / (count($rawDays) - 1) : 0.0;

        $points = [];
        $polyCoords = [];
        foreach ($rawDays as $idx => $day) {
            $cx = round($xStart + ($idx * $stepX), 1);
            $ratio = $maxY > 0 ? ($day['enquiries'] / $maxY) : 0;
            $cy = round($yBottom - ($ratio * ($yBottom - $yTop)), 1);

            $showLabel = $daysCount <= 7 || ($idx % 5 === 0) || ($idx === count($rawDays) - 1);

            $points[] = array_merge($day, [
                'cx' => $cx,
                'cy' => $cy,
                'show_label' => $showLabel,
            ]);
            $polyCoords[] = "{$cx},{$cy}";
        }

        return [
            'total' => $total,
            'demos_total' => $demosTotal,
            'max_y' => $maxY,
            'ticks' => $ticks,
            'points' => $points,
            'polyline' => implode(' ', $polyCoords),
        ];
    }

    /**
     * Metadata for unfinished sidebar modules marked as Coming Soon.
     *
     * @return array<string, mixed>|null
     */
    public function getModulePlaceholder(string $module): ?array
    {
        $modules = [
            'products' => [
                'key' => 'products',
                'title' => 'Products',
                'icon' => 'boxes',
                'summary' => 'Visibility, status, and metadata management for FlowIQ’s product portfolio.',
                'planned_capabilities' => [
                    'Toggle public visibility and development status badges',
                    'Manage product headlines, descriptions, and SEO metadata',
                    'Inspect per-product demo interest counts',
                ],
            ],
            'settings' => [
                'key' => 'settings',
                'title' => 'Website Settings',
                'icon' => 'settings',
                'summary' => 'Global configuration controls for FlowIQ brand metadata, indexing safeguards, and notifications.',
                'planned_capabilities' => [
                    'Sitewide SEO defaults and search-indexing controls',
                    'Enquiry notification recipient preferences',
                    'Maintenance and public preview banners',
                ],
            ],
            'activity-logs' => [
                'key' => 'activity-logs',
                'title' => 'Activity Logs',
                'icon' => 'activity',
                'summary' => 'Immutable audit trail of administrator authentication events and configuration updates.',
                'planned_capabilities' => [
                    'Sign-in, sign-out, and failed authentication audit entries',
                    'Record-level change history across leads and settings',
                    'Filterable timestamp, IP address, and actor inspection',
                ],
            ],
            'profile' => [
                'key' => 'profile',
                'title' => 'Admin Profile',
                'icon' => 'user',
                'summary' => 'Personal administrator account details, password rotation, and session security controls.',
                'planned_capabilities' => [
                    'Update administrator display name and email address',
                    'Secure current-password-verified password rotation',
                    'Active browser session review and revocation',
                ],
            ],
        ];

        return $modules[$module] ?? null;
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
