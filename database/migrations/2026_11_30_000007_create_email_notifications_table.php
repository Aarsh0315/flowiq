<?php

use Database\Seeders\WebsiteSettingSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('demo_requests', function (Blueprint $table) {
            $table->unsignedInteger('email_revision')->default(0);
        });

        Schema::create('email_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('event_key', 64)->unique();
            $table->string('type', 40);
            $table->string('recipient', 255);
            $table->unsignedBigInteger('record_id');
            $table->string('record_reference', 50);
            $table->string('event_version', 64)->nullable();
            $table->string('status', 16)->default('pending');
            $table->unsignedInteger('attempts')->default(0);
            $table->unsignedInteger('generation')->default(1);
            $table->timestamp('attempted_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->string('error_code', 40)->nullable();
            $table->timestamps();
            $table->index(['status', 'id']);
            $table->index(['type', 'id']);
        });

        app(WebsiteSettingSeeder::class)->run();
    }

    public function down(): void
    {
        DB::table('website_settings')->whereIn('key', array_keys(config('website.email')))->delete();
        Schema::dropIfExists('email_notifications');
        Schema::table('demo_requests', fn (Blueprint $table) => $table->dropColumn('email_revision'));
    }
};
