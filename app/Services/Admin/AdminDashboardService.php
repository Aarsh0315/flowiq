<?php

namespace App\Services\Admin;

use App\Models\ContactEnquiry;
use App\Models\User;
use App\Services\Content\ProductContentService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

class AdminDashboardService
{
    public function __construct(
        protected ProductContentService $productService
    ) {}

    /**
     * Shared layout context for every authenticated Admin view.
     *
     * @return array<string, mixed>
     */
    public function getSharedAdminContext(?User $user, string $activeNav = 'dashboard'): array
    {
        $hasTable = Schema::hasTable('contact_enquiries');

        $unreadCount = $hasTable
            ? ContactEnquiry::query()->whereNull('read_at')->count()
            : 0;

        $unreadNotifications = $hasTable
            ? ContactEnquiry::query()
                ->whereNull('read_at')
                ->orderByDesc('submitted_at')
                ->limit(5)
                ->get()
            : collect();

        return [
            'activeNav' => $activeNav,
            'sidebarItems' => $this->getSidebarNavigation($unreadCount),
            'unreadEnquiriesCount' => $unreadCount,
            'unreadNotifications' => $unreadNotifications,
            'adminUser' => $user,
        ];
    }

    /**
     * Returns the complete FlowIQ Admin sidebar navigation definition.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getSidebarNavigation(int $unreadEnquiriesCount = 0): array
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
                'route' => 'admin.modules.show',
                'params' => ['module' => 'demo-requests'],
                'coming_soon' => true,
                'badge_count' => 0,
            ],
            [
                'key' => 'leads',
                'label' => 'Leads',
                'icon' => 'users',
                'route' => 'admin.modules.show',
                'params' => ['module' => 'leads'],
                'coming_soon' => true,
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
     * Dashboard data integrating live Contact Enquiries while preserving unrelated zero-state modules.
     *
     * @return array<string, mixed>
     */
    public function getDashboardData(): array
    {
        $hasTable = Schema::hasTable('contact_enquiries');

        $totalEnquiries = $hasTable ? ContactEnquiry::query()->count() : 0;
        $newEnquiries = $hasTable
            ? ContactEnquiry::query()->where('status', ContactEnquiry::STATUS_NEW)->count()
            : 0;
        $unreadEnquiries = $hasTable
            ? ContactEnquiry::query()->whereNull('read_at')->count()
            : 0;
        $todayEnquiries = $hasTable
            ? ContactEnquiry::query()->where('submitted_at', '>=', now()->startOfDay())->count()
            : 0;

        $recentEnquiries = $hasTable
            ? ContactEnquiry::query()
                ->orderByDesc('submitted_at')
                ->orderByDesc('id')
                ->limit(5)
                ->get()
            : collect();

        $series7d = $this->buildEnquirySeries(7, $hasTable);
        $series30d = $this->buildEnquirySeries(30, $hasTable);

        $publicProducts = $this->productService->getAllProducts();
        $productInterest = array_map(fn (array $product) => [
            'name' => $product['name'],
            'slug' => $product['slug'],
            'status' => $product['status'],
            'count' => 0,
            'percentage' => 0,
        ], $publicProducts);

        return [
            'enquirySummary' => [
                'total' => $totalEnquiries,
                'new' => $newEnquiries,
                'unread' => $unreadEnquiries,
                'today' => $todayEnquiries,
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
                    'value' => 0,
                    'icon' => 'calendar',
                    'badge' => '0 scheduled',
                    'footnote' => 'Book a Demo form not yet connected',
                ],
                [
                    'key' => 'new_leads',
                    'label' => 'New Leads',
                    'value' => 0,
                    'icon' => 'user-plus',
                    'badge' => '0 active',
                    'footnote' => 'Awaiting inbound qualification pipeline',
                ],
                [
                    'key' => 'converted_leads',
                    'label' => 'Converted Leads',
                    'value' => 0,
                    'icon' => 'user-check',
                    'badge' => '0%',
                    'footnote' => 'No converted lead records yet',
                ],
            ],
            'enquiryActivity' => [
                'total_7d' => $series7d['total'],
                'total_30d' => $series30d['total'],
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
                'total' => 0,
                'items' => $productInterest,
            ],
            'recentEnquiries' => $recentEnquiries,
            'recentDemoRequests' => [],
            'quickActions' => [
                [
                    'title' => 'Manage Contact Enquiries',
                    'description' => 'Triage, annotate, and export incoming business enquiries.',
                    'icon' => 'mail',
                    'href' => route('admin.enquiries.index'),
                    'external' => false,
                ],
                [
                    'title' => 'Open Public Contact Page',
                    'description' => 'Inspect the live Contact submission form in a new tab.',
                    'icon' => 'external-link',
                    'href' => route('contact.index'),
                    'external' => true,
                ],
                [
                    'title' => 'Preview Book a Demo',
                    'description' => 'Review the public product walkthrough request page.',
                    'icon' => 'calendar',
                    'href' => route('demo.show'),
                    'external' => true,
                ],
                [
                    'title' => 'Review Product Suite',
                    'description' => 'Browse the five publicly enabled FlowIQ product pages.',
                    'icon' => 'boxes',
                    'href' => route('products.index'),
                    'external' => true,
                ],
            ],
        ];
    }

    /**
     * Build SVG coordinate series for the Enquiry Activity chart over N days.
     *
     * @return array{total: int, max_y: int, ticks: list<int>, points: list<array<string, mixed>>, polyline: string}
     */
    protected function buildEnquirySeries(int $daysCount, bool $hasTable): array
    {
        $startDate = now()->subDays($daysCount - 1)->startOfDay();

        $countsByDay = [];
        if ($hasTable) {
            $timestamps = ContactEnquiry::query()
                ->where('submitted_at', '>=', $startDate)
                ->pluck('submitted_at');

            foreach ($timestamps as $ts) {
                $key = Carbon::parse($ts)->format('Y-m-d');
                $countsByDay[$key] = ($countsByDay[$key] ?? 0) + 1;
            }
        }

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
            'demo-requests' => [
                'key' => 'demo-requests',
                'title' => 'Demo Requests',
                'icon' => 'calendar',
                'summary' => 'Dedicated queue for scheduling and tracking product walkthrough requests.',
                'planned_capabilities' => [
                    'Product-tagged demo submissions from /book-demo',
                    'Walkthrough status progression (Pending, Scheduled, Completed)',
                    'Country, preferred language, and business requirement review',
                ],
            ],
            'leads' => [
                'key' => 'leads',
                'title' => 'Leads',
                'icon' => 'users',
                'summary' => 'Unified commercial lead pipeline combining qualified enquiries and product demo prospects.',
                'planned_capabilities' => [
                    'Lead stage tracking from New to Qualified and Converted',
                    'Owner assignment and follow-up reminders',
                    'Source attribution across FlowIQ products',
                ],
            ],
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
}
