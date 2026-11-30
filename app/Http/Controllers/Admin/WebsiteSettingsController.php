<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\AdminAudit;
use App\Services\Admin\AdminDashboardService;
use App\Services\Settings\WebsiteSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WebsiteSettingsController extends Controller
{
    public function index(Request $request, WebsiteSettings $settings, AdminDashboardService $dashboard)
    {
        $section = $request->query('section');
        $section = is_string($section) && isset(WebsiteSettings::SECTIONS[$section]) ? $section : 'general';

        return view('admin.settings.index', $dashboard->getSharedAdminContext($request->user(), 'settings') + [
            'pageTitle' => 'Website Settings — FlowIQ Admin',
            'pageHeading' => 'Website Settings',
            'pageSubheading' => 'Manage public website content and business preferences.',
            'section' => $section,
            'sections' => WebsiteSettings::SECTIONS,
            'fields' => config('website.'.$section),
            'values' => $settings->values(),
        ]);
    }

    public function update(Request $request, string $section, WebsiteSettings $settings, AdminAudit $audit)
    {
        $validated = $request->validate($settings->rules($section));

        DB::transaction(function () use ($request, $section, $settings, $audit, $validated): void {
            $changed = $settings->update($section, $validated);
            if ($changed) {
                $audit->record($request->user(), 'settings', 'updated', reference: WebsiteSettings::SECTIONS[$section], fields: $changed);
            }
        }, 3);

        return to_route('admin.settings.index', ['section' => $section])->with('admin_notice', 'Website settings saved.');
    }
}
