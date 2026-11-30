<?php

use Database\Seeders\ProductSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 120)->unique();
            $table->string('name', 160);
            $table->text('short_description');
            $table->text('detailed_description');
            $table->string('development_status', 24)->index();
            $table->boolean('is_visible')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('display_order')->default(0);
            $table->string('seo_title', 160);
            $table->string('meta_description', 320);
            $table->timestamps();
            $table->index(['is_visible', 'display_order']);
        });

        DB::unprepared(<<<'SQL'
            CREATE TRIGGER products_immutable_slug
            BEFORE UPDATE OF slug ON products
            WHEN NEW.slug <> OLD.slug
            BEGIN
                SELECT RAISE(ABORT, 'Product slugs are immutable');
            END
            SQL);

        DB::unprepared(<<<'SQL'
            CREATE TRIGGER products_preserve_referenced_rows
            BEFORE DELETE ON products
            WHEN EXISTS (SELECT 1 FROM contact_enquiries WHERE related_product = OLD.slug)
                OR EXISTS (SELECT 1 FROM demo_requests WHERE interested_product = OLD.slug)
                OR EXISTS (SELECT 1 FROM leads WHERE interested_product = OLD.slug)
            BEGIN
                SELECT RAISE(ABORT, 'Product has historical customer references');
            END
            SQL);

        app(ProductSeeder::class)->run();
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
