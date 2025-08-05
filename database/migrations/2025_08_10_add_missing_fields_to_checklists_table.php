<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
# Add missing fields to checklists table

1. New Columns
   - `audit_id` (foreign key to audits table)
   - `is_template` (boolean, default false)
   - `generated_by` (foreign key to users table)
   - `generated_at` (timestamp)

2. Security
   - Add foreign key constraints with proper cascade behavior
   - Add indexes for better query performance

3. Changes
   - Ensures checklists can be properly linked to audits
   - Tracks who generated the checklist and when
   - Supports template vs dynamic checklist distinction
*/

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('checklists', function (Blueprint $table) {
            // Check if columns don't exist before adding them
            if (!Schema::hasColumn('checklists', 'audit_id')) {
                $table->foreignId('audit_id')->nullable()->after('description')->constrained()->onDelete('cascade');
            }
            
            if (!Schema::hasColumn('checklists', 'is_template')) {
                $table->boolean('is_template')->default(false)->after('audit_id');
            }
            
            if (!Schema::hasColumn('checklists', 'generated_by')) {
                $table->foreignId('generated_by')->nullable()->after('is_template')->constrained('users')->onDelete('set null');
            }
            
            if (!Schema::hasColumn('checklists', 'generated_at')) {
                $table->timestamp('generated_at')->nullable()->after('generated_by');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('checklists', function (Blueprint $table) {
            if (Schema::hasColumn('checklists', 'audit_id')) {
                $table->dropForeign(['audit_id']);
                $table->dropColumn('audit_id');
            }
            
            if (Schema::hasColumn('checklists', 'is_template')) {
                $table->dropColumn('is_template');
            }
            
            if (Schema::hasColumn('checklists', 'generated_by')) {
                $table->dropForeign(['generated_by']);
                $table->dropColumn('generated_by');
            }
            
            if (Schema::hasColumn('checklists', 'generated_at')) {
                $table->dropColumn('generated_at');
            }
        });
    }
};