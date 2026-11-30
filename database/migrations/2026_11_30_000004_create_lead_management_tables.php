<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 32)->unique();
            $table->string('full_name', 160);
            $table->string('email')->nullable()->index();
            $table->string('phone', 40)->nullable();
            $table->string('phone_digits', 40)->nullable()->index();
            $table->string('company_name', 160)->nullable();
            $table->string('interested_product', 120)->nullable()->index();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 20)->index();
            $table->string('priority', 10)->index();
            $table->unsignedBigInteger('estimated_value_minor')->nullable();
            $table->string('currency', 3)->nullable();
            $table->text('internal_notes')->nullable();
            $table->text('lost_reason')->nullable();
            $table->timestamps();
            $table->softDeletes()->index();
        });

        Schema::create('lead_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->string('type', 24)->index();
            $table->foreignId('contact_enquiry_id')->nullable()->unique()->constrained()->restrictOnDelete();
            $table->foreignId('demo_request_id')->nullable()->unique()->constrained()->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('lead_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type', 32);
            $table->text('description');
            $table->timestamps();
            $table->index(['lead_id', 'id']);
        });

        Schema::create('lead_follow_ups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->string('type', 12);
            $table->dateTime('due_at');
            $table->text('notes')->nullable();
            $table->string('status', 12)->default('pending');
            $table->dateTime('resolved_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'due_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lead_follow_ups');
        Schema::dropIfExists('lead_activities');
        Schema::dropIfExists('lead_sources');
        Schema::dropIfExists('leads');
    }
};
