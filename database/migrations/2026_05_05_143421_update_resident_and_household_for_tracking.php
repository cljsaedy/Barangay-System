<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Update Residents Table
        Schema::table('residents', function (Blueprint $table) {
            $table->boolean('is_voter')->default(false);
            $table->foreignId('household_id')->nullable()->constrained('households')->onDelete('set null');
            $table->string('relationship')->nullable(); // Spouse, Child, Parent, etc.
        });

        // Update Households Table: Remove manual count
        Schema::table('households', function (Blueprint $table) {
            $table->dropColumn('total_members');
        });
    }

    public function down(): void
    {
        Schema::table('residents', function (Blueprint $table) {
            $table->dropConstrainedForeignId('household_id');
            $table->dropColumn(['is_voter', 'relationship']);
        });

        Schema::table('households', function (Blueprint $table) {
            $table->integer('total_members')->default(1);
        });
    }
};
