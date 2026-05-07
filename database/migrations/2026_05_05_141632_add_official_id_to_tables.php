<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blotters', function (Blueprint $table) {
            $table->foreignId('official_id')->nullable()->constrained('officials')->onDelete('set null');
        });

        Schema::table('business_permits', function (Blueprint $table) {
            $table->foreignId('official_id')->nullable()->constrained('officials')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('blotters', function (Blueprint $table) {
            $table->dropForeign(['official_id']);
            $table->dropColumn('official_id');
        });

        Schema::table('business_permits', function (Blueprint $table) {
            $table->dropForeign(['official_id']);
            $table->dropColumn('official_id');
        });
    }
};
