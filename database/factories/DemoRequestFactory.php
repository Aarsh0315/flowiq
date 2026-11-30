<?php

namespace Database\Factories;

use App\Models\DemoRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DemoRequest>
 */
class DemoRequestFactory extends Factory
{
    protected $model = DemoRequest::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $publicProducts = config('products.public_slugs', [
            'whatsapp-automation',
            'instagram-automation',
            'ai-chatbots-and-assistants',
            'email-automation',
            'ai-voice-agents',
        ]);

        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'business_email' => fake()->unique()->safeEmail(),
            'company_name' => fake()->company(),
            'interested_product' => fake()->randomElement($publicProducts),
            'business_requirements' => fake()->paragraph(2),
            'preferred_contact_method' => fake()->randomElement(['email', 'video', 'phone', 'whatsapp']),
            'country_code' => '+91 (India)',
            'phone_number' => '98765 43210',
            'country' => 'India',
            'preferred_language' => 'English',
            'privacy_consent' => true,
            'status' => DemoRequest::STATUS_NEW,
            'scheduled_at' => null,
            'scheduled_timezone' => null,
            'meeting_link' => null,
            'internal_notes' => null,
            'read_at' => null,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit Test Suite',
            'submitted_at' => now(),
        ];
    }

    public function read(): static
    {
        return $this->state(fn () => ['read_at' => now()]);
    }

    public function status(string $status): static
    {
        return $this->state(fn () => ['status' => $status]);
    }

    public function scheduled(?string $timezone = 'Asia/Kolkata'): static
    {
        return $this->state(fn () => [
            'status' => DemoRequest::STATUS_SCHEDULED,
            'scheduled_at' => now()->addDays(2)->setTime(10, 0),
            'scheduled_timezone' => $timezone,
            'meeting_link' => 'https://meet.example.com/flowiq-walkthrough',
        ]);
    }

    public function archived(): static
    {
        return $this->state(fn () => ['deleted_at' => now()]);
    }
}
