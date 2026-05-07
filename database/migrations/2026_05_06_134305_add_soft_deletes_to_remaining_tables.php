<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Fix for the error you saw in the last prompt
        if (!Schema::hasColumn('issued_documents', 'deleted_at')) {
            Schema::table('issued_documents', function (Blueprint $table) { $table->softDeletes(); });
        }

        Schema::table('business_permits', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('officials', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('issued_documents', function (Blueprint $table) { $table->dropSoftDeletes(); });
        Schema::table('business_permits', function (Blueprint $table) { $table->dropSoftDeletes(); });
        Schema::table('officials', function (Blueprint $table) { $table->dropSoftDeletes(); });
    }
};
