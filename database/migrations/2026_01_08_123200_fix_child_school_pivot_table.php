<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // If legacy 'school_child' exists and modern 'child_school' does not, rename it.
        if (Schema::hasTable('school_child') && !Schema::hasTable('child_school')) {
            Schema::rename('school_child', 'child_school');
        }

        // If both exist, drop 'school_child' to avoid duplication
        if (Schema::hasTable('school_child') && Schema::hasTable('child_school')) {
            Schema::dropIfExists('school_child');
        }

        // Ensure 'child_school' has the expected columns
        if (Schema::hasTable('child_school')) {
            if (!Schema::hasColumn('child_school', 'school_name')) {
                Schema::table('child_school', function (Blueprint $table) {
                    $table->string('school_name')->nullable()->after('school_id');
                });
            }

            if (!Schema::hasColumn('child_school', 'created_at')) {
                Schema::table('child_school', function (Blueprint $table) {
                    $table->timestamps();
                });
            }

            // Ensure unique constraint exists
            try {
                DB::statement("ALTER TABLE child_school ADD CONSTRAINT child_school_child_school_unique UNIQUE (child_id, school_id)");
            } catch (\Exception $e) {
                // ignore if already exists
            }
        }
    }

    public function down(): void
    {
        // Nothing for down migration (safe noop)
    }
};
