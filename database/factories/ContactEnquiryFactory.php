<?php

namespace Database\Factories;

use App\Models\ContactEnquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactEnquiry>
 */
class ContactEnquiryFactory extends Factory
{
    protected $model = ContactEnquiry::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $topics = [
            'Product Demonstration & Early-Access Enquiry',
            'WhatsApp or Instagram Messaging Automation',
            'Website AI Chatbot or Voice Assistant Enquiry',
            'Smart Email Inbox Automation',
            'General Business Consultation',
        ];

        $products = [
            'whatsapp-automation',
            'instagram-automation',
            'ai-chatbots-and-assistants',
            'email-automation',
            'ai-voice-agents',
            null,
        ];

        return [
            'full_name' => fake()->name(),
            'business_email' => fake()->unique()->safeEmail(),
            'company_name' => fake()->company(),
            'enquiry_type' => fake()->randomElement($topics),
            'related_product' => fake()->randomElement($products),
            'message' => fake()->paragraph(2),
            'privacy_consent' => true,
            'status' => ContactEnquiry::STATUS_NEW,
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

    public function archived(): static
    {
        return $this->state(fn () => ['deleted_at' => now()]);
    }
}
