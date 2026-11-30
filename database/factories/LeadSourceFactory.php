<?php

namespace Database\Factories;

use App\Models\ContactEnquiry;
use App\Models\DemoRequest;
use App\Models\Lead;
use App\Models\LeadSource;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LeadSource> */
class LeadSourceFactory extends Factory
{
    public function definition(): array
    {
        return ['lead_id' => Lead::factory(), 'type' => 'manual'];
    }

    public function enquiry(): static
    {
        return $this->state(['type' => 'enquiry', 'contact_enquiry_id' => ContactEnquiry::factory()]);
    }

    public function demo(): static
    {
        return $this->state(['type' => 'demo', 'demo_request_id' => DemoRequest::factory()]);
    }
}
