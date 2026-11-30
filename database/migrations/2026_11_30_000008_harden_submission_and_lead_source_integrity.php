<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['contact_enquiries', 'demo_requests'] as $table) {
            Schema::table($table, fn (Blueprint $schema) => $schema->index(['submission_hash', 'submitted_at']));
        }
        foreach (['INSERT', 'UPDATE'] as $operation) {
            $name = 'lead_sources_valid_'.strtolower($operation);
            DB::unprepared(<<<SQL
                CREATE TRIGGER {$name}
                BEFORE {$operation} ON lead_sources
                WHEN NOT (
                    (NEW.type = 'manual' AND NEW.contact_enquiry_id IS NULL AND NEW.demo_request_id IS NULL)
                    OR (NEW.type = 'enquiry' AND NEW.contact_enquiry_id IS NOT NULL AND NEW.demo_request_id IS NULL)
                    OR (NEW.type = 'demo' AND NEW.demo_request_id IS NOT NULL AND NEW.contact_enquiry_id IS NULL)
                )
                BEGIN
                    SELECT RAISE(ABORT, 'Invalid lead source relationship');
                END
                SQL);
        }
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS lead_sources_valid_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS lead_sources_valid_update');
        foreach (['contact_enquiries', 'demo_requests'] as $table) {
            Schema::table($table, fn (Blueprint $schema) => $schema->dropIndex(['submission_hash', 'submitted_at']));
        }
    }
};
