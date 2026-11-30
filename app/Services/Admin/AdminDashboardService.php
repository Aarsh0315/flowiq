<?php

namespace App\Services\Admin;

use App\Services\Content\ProductContentService;

class AdminDashboardService
{
    public function __construct(
        protected ProductContentService $productService
    ) {}

    /**
     * Returns the complete FlowIQ Admin sidebar navigation definition.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getSidebarNavigation(): array
    {
        return [
            [
                'key' => 'dashboard',
                'label' => 'Dashboard',
                'icon' => 'layout-dashboard',
                'route' => 'admin.dashboard',
                'params' => [],
                'coming_soon' => false,
            ],
            [
                'key' => 'enquiries',
                'label' => 'Contact Enquiries',
                'icon' => 'mail',
                'route' => 'admin.modules.show',
                'params' => ['module' => 'enquiries'],
                'coming_soon' => true,
            ],
            [
                'key' => 'demo-requests',
                'label' => 'Demo Requests',
                'icon' => 'calendar',
                'route' => 'admin.modules.show',
                'params' => ['module' => 'demo-requests'],
                'coming_soon' => true,
            ],
            [
                'key' => 'leads',
                'label' => 'Leads',
                'icon' => 'users',
                'route' => 'admin.modules.show',
                'params' => ['module' => 'leads'],
                'coming_soon' => true,
            ],
            [
                'key' => 'products',
                'label' => 'Products',
                'icon' => 'boxes',
                'route' => 'admin.modules.show',
                'params' => ['module' => 'products'],
                'coming_soon' => true,
            ],
            [
                'key' => 'settings',
                'label' => 'Website Settings',
                'icon' => 'settings',
                'route' => 'admin.modules.show',
                'params' => ['module' => 'settings'],
                'coming_soon' => true,
            ],
            [
                'key' => 'activity-logs',
                'label' => 'Activity Logs',
                'icon' => 'activity',
                'route' => 'admin.modules.show',
                'params' => ['module' => 'activity-logs'],
                'coming_soon' => true,
            ],
            [
                'key' => 'profile',
                'label' => 'Admin Profile',
                'icon' => 'user',
                'route' => 'admin.modules.show',
                'params' => ['module' => 'profile'],
                'coming_soon' => true,
            ],
        ];
    }

    /**
     * Zero-state dashboard data ahead of backend form integration in subsequent phases.
     *
     * @return array<string, mixed>
     */
    public function getDashboardData(): array
    {
        $publicProducts = $this->productService->getAllProducts();

        $productInterest = array_map(fn (array $product) => [
            'name' => $product['name'],
            'slug' => $product['slug'],
            'status' => $product['status'],
            'count' => 0,
            'percentage' => 0,
        ], $publicProducts);

        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $days[] = [
                'label' => $date->format('D'),
                'full_date' => $date->format('M j'),
                'enquiries' => 0,
                'demos' => 0,
            ];
        }

        return [
            'metrics' => [
                [
                    'key' => 'total_enquiries',
                    'label' => 'Total Enquiries',
                    'value' => 0,
                    'icon' => 'mail',
                    'badge' => '0 today',
                    'footnote' => 'Contact form capture not yet connected',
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
                'total' => 0,
                'days' => $days,
            ],
            'productInterest' => [
                'total' => 0,
                'items' => $productInterest,
            ],
            'recentEnquiries' => [],
            'recentDemoRequests' => [],
            'notifications' => [],
            'quickActions' => [
                [
                    'title' => 'Open Public Website',
                    'description' => 'Inspect the live FlowIQ marketing homepage in a new tab.',
                    'icon' => 'external-link',
                    'href' => route('home'),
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
                    'title' => 'Preview Contact Page',
                    'description' => 'Review the public business enquiry interface.',
                    'icon' => 'mail',
                    'href' => route('contact.index'),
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
     * Metadata for unfinished sidebar modules marked as Coming Soon in Phase F1.
     *
     * @return array<string, mixed>|null
     */
    public function getModulePlaceholder(string $module): ?array
    {
        $modules = [
            'enquiries' => [
                'key' => 'enquiries',
                'title' => 'Contact Enquiries',
                'icon' => 'mail',
                'summary' => 'Centralized inbox for reviewing, filtering, and responding to public Contact submissions.',
                'planned_capabilities' => [
                    'Structured submission storage from the public Contact page',
                    'Read / unread triage status and internal team notes',
                    'Search, date-range filtering, and spam protection',
                ],
            ],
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
