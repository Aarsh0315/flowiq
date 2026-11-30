<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('demo_requests', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 24)->unique();

            // Customer & Business Form Fields
            $table->string('first_name', 80)->index();
            $table->string('last_name', 80)->index();
            $table->string('business_email', 255)->index();
            $table->string('company_name', 160)->index();
            $table->string('interested_product', 120)->index();
            $table->text('business_requirements');

            // Contact Preferences
            $table->string('preferred_contact_method', 32)->default('email');
            $table->string('country_code', 40)->nullable();
            $table->string('phone_number', 40)->nullable();
            $table->string('country', 80)->nullable();
            $table->string('preferred_language', 60)->nullable();
            $table->boolean('privacy_consent')->default(true);

            // Workflow Status, Manual Demo Scheduling, Meeting Link & Internal Notes
            $table->string('status', 32)->default('new')->index();
            $table->timestamp('scheduled_at')->nullable()->index();
            $table->string('scheduled_timezone', 64)->nullable();
            $table->string('meeting_link', 500)->nullable();
            $table->text('internal_notes')->nullable();
            $table->timestamp('notes_updated_at')->nullable();
            $table->foreignId('notes_updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('read_at')->nullable()->index();

            // Submission & Duplicate-Prevention Metadata
            $table->string('submission_hash', 64)->index();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 512)->nullable();
            $table->timestamp('submitted_at')->index();

            $table->timestamps();
            $table->softDeletes()->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demo_requests');
    }
};
