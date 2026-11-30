<?php

namespace Database\Factories;

use App\Models\Lead;
use App\Models\LeadFollowUp;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LeadFollowUp> */
class LeadFollowUpFactory extends Factory
{
    public function definition(): array
    {
        return ['lead_id' => Lead::factory(), 'type' => 'call', 'due_at' => now()->addDay(), 'status' => 'pending'];
    }
}
