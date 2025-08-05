<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
# Add missing fields to checklist_items table

1. New Columns
   - `is_placeholder` (boolean, default false)
   - Ensure rating fields exist with proper defaults

2. Changes
   - Supports distinction between template placeholders and real questions
   - Ensures all rating-related fields are properly configured
*/

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('checklist_items', function (Blueprint $table) {
            // Check if is_placeholder column doesn't exist before adding it
            if (!Schema::hasColumn('checklist_items', 'is_placeholder')) {
                $table->boolean('is_placeholder')->default(false)->after('display_order');
            }
            
            // Ensure rating_type has a proper default if it doesn't exist
            if (!Schema::hasColumn('checklist_items', 'rating_type')) {
                $table->string('rating_type')->default('scale_1_7')->after('question_text');
            }
            
            // Ensure other rating fields exist
            if (!Schema::hasColumn('checklist_items', 'rating_value')) {
                $table->integer('rating_value')->nullable()->after('rating_type');
            }
            
            if (!Schema::hasColumn('checklist_items', 'rating_notes')) {
                $table->text('rating_notes')->nullable()->after('rating_value');
            }
            
            if (!Schema::hasColumn('checklist_items', 'rating_options')) {
                $table->json('rating_options')->nullable()->after('rating_notes');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('checklist_items', function (Blueprint $table) {
            $columnsToCheck = ['is_placeholder', 'rating_type', 'rating_value', 'rating_notes', 'rating_options'];
            
            foreach ($columnsToCheck as $column) {
                if (Schema::hasColumn('checklist_items', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};