<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Services\Admin\AdminDashboardService;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function __construct(private AdminDashboardService $dashboard) {}

    public function index(Request $request)
    {
        $query = AdminActivityLog::query()->latest('id');
        $term = $request->query('q');
        $term = is_string($term) ? mb_substr(trim($term), 0, 120) : '';
        $module = $request->query('module');
        $module = is_string($module) && isset(AdminActivityLog::MODULES[$module]) ? $module : '';
        $action = $request->query('action');
        $action = is_string($action) && isset(AdminActivityLog::ACTIONS[$action]) ? $action : '';
        $actor = $request->query('actor');
        $actor = is_string($actor) && ctype_digit($actor) ? $actor : '';

        if ($term !== '') {
            $pattern = '%'.addcslashes(mb_strtolower($term), '\\%_').'%';
            $query->where(function ($query) use ($term, $pattern): void {
                $query->whereRaw("LOWER(actor_name) LIKE ? ESCAPE '\\'", [$pattern])
                    ->orWhereRaw("LOWER(record_reference) LIKE ? ESCAPE '\\'", [$pattern])
                    ->orWhereRaw("LOWER(changed_fields) LIKE ? ESCAPE '\\'", [$pattern]);
                if (ctype_digit($term)) {
                    $query->orWhere('record_id', $term);
                }
            });
        }
        foreach (['module' => $module, 'action' => $action, 'actor_id' => $actor] as $field => $value) {
            if ($value !== '') {
                $query->where($field, $value);
            }
        }

        return view('admin.activity-logs.index', $this->context($request) + [
            'logs' => $query->paginate(20)->withQueryString(),
            'filters' => ['q' => $term, 'module' => $module, 'action' => $action, 'actor' => $actor],
            'actors' => AdminActivityLog::query()->whereNotNull('actor_id')
                ->selectRaw('actor_id, MAX(id) AS latest_id')->groupBy('actor_id')->get()
                ->pipe(fn ($rows) => AdminActivityLog::whereIn('id', $rows->pluck('latest_id'))->orderBy('actor_name')->pluck('actor_name', 'actor_id')->all()),
        ]);
    }

    public function show(Request $request, AdminActivityLog $activityLog)
    {
        return view('admin.activity-logs.show', $this->context($request, 'Activity Details') + ['log' => $activityLog]);
    }

    private function context(Request $request, string $heading = 'Activity Logs'): array
    {
        return $this->dashboard->getSharedAdminContext($request->user(), 'activity-logs') + [
            'pageTitle' => $heading.' — FlowIQ Admin',
            'pageHeading' => $heading,
            'pageSubheading' => 'Review administrator actions and their affected records.',
            'modules' => AdminActivityLog::MODULES,
            'actions' => AdminActivityLog::ACTIONS,
        ];
    }
}
