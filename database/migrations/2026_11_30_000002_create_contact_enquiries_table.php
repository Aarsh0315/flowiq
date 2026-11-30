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
        Schema::create('contact_enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 24)->unique();

            // Customer & Enquiry Form Fields
            $table->string('full_name', 120)->index();
            $table->string('business_email', 255)->index();
            $table->string('company_name', 160)->index();
            $table->string('enquiry_type', 160)->index();
            $table->string('related_product', 120)->nullable()->index();
            $table->text('message');
            $table->boolean('privacy_consent')->default(true);

            // Workflow Status, Read Tracking & Internal Notes
            $table->string('status', 32)->default('new')->index();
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
        Schema::dropIfExists('contact_enquiries');
    }
};
