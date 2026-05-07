<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('households', function (Blueprint $table) {
            $table->id();
            $table->string('household_number')->unique();
            $table->string('purok_name'); // We track the Purok at the Household level
            $table->foreignId('head_of_family_id')->constrained('residents')->onDelete('cascade');
            $table->integer('total_members')->default(1);
            $table->string('purok_leader')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('households');
    }
};
