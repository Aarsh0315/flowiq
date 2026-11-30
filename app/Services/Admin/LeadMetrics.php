<?php

namespace App\Services\Admin;

use App\Models\Lead;
use App\Models\LeadFollowUp;
use Illuminate\Support\Facades\Schema;

class LeadMetrics
{
    public function summary(): array
    {
        $stages = array_fill_keys(array_keys(Lead::STATUSES), 0);
        $converted = 0;
        $followUps = ['upcoming' => 0, 'overdue' => 0];
        $estimates = [];

        if (Schema::hasTable('leads')) {
            $stages = array_replace($stages, Lead::query()
                ->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status')->all());
            $converted = Lead::whereHas('sources', fn ($query) => $query->whereIn('type', ['enquiry', 'demo']))->count();
            $now = now();
            $pending = LeadFollowUp::query()->where('status', 'pending')
                ->whereHas('lead', fn ($query) => $query->whereNull('deleted_at'));
            $followUps = [
                'upcoming' => (clone $pending)->where('due_at', '>=', $now)->count(),
                'overdue' => $pending->where('due_at', '<', $now)->count(),
            ];
            $estimates = Lead::query()->whereNotIn('status', Lead::CLOSED)->whereNotNull('estimated_value_minor')
                ->selectRaw('currency, sum(estimated_value_minor) as total')
                ->groupBy('currency')->orderBy('currency')->pluck('total', 'currency')->all();
        }

        return [
            'total' => array_sum($stages),
            'new' => $stages['new'],
            'active' => array_sum($stages) - $stages['won'] - $stages['lost'],
            'converted' => $converted,
            'stages' => $stages,
            'followUps' => $followUps,
            'estimates' => $estimates,
        ];
    }
}
