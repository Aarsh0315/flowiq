<?php

use Database\Seeders\WebsiteSettingSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('website_settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->json('value');
            $table->timestamps();
        });

        Schema::create('admin_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('actor_name');
            $table->string('module', 32);
            $table->string('action', 32);
            $table->unsignedBigInteger('record_id')->nullable();
            $table->string('record_reference', 100)->nullable();
            $table->json('changed_fields');
            $table->timestamp('created_at')->index();
            $table->index(['module', 'action', 'id']);
            $table->index(['actor_id', 'id']);
        });

        app(WebsiteSettingSeeder::class)->run();
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_activity_logs');
        Schema::dropIfExists('website_settings');
    }
};
