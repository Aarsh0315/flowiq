<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\AdminDashboardService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        protected AdminDashboardService $dashboardService
    ) {}

    /**
     * Display the protected FlowIQ Admin Dashboard (/admin).
     */
    public function index(Request $request): View
    {
        return view('admin.dashboard', array_merge(
            $this->dashboardService->getDashboardData(),
            [
                'pageTitle' => 'Dashboard — FlowIQ Admin',
                'pageHeading' => 'Dashboard',
                'pageSubheading' => 'Overview of enquiries, product demo requests, and lead activity.',
                'activeNav' => 'dashboard',
                'sidebarItems' => $this->dashboardService->getSidebarNavigation(),
                'adminUser' => $request->user(),
            ]
        ));
    }

    /**
     * Render a structured Coming Soon preview for unfinished sidebar modules.
     */
    public function module(Request $request, string $module): View
    {
        $moduleData = $this->dashboardService->getModulePlaceholder($module);

        abort_if($moduleData === null, 404);

        return view('admin.module-coming-soon', [
            'pageTitle' => $moduleData['title'] . ' (Coming Soon) — FlowIQ Admin',
            'pageHeading' => $moduleData['title'],
            'pageSubheading' => $moduleData['summary'],
            'activeNav' => $moduleData['key'],
            'module' => $moduleData,
            'sidebarItems' => $this->dashboardService->getSidebarNavigation(),
            'adminUser' => $request->user(),
        ]);
    }
}
