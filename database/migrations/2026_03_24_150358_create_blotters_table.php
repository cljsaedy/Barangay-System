<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blotters', function (Blueprint $table) {
            $table->id();
            $table->string('complainant'); // Person reporting
            $table->string('respondent');   // Person being reported
            $table->string('incident_type');
            $table->string('location');
            $table->date('incident_date');
            $table->time('incident_time');
            $table->text('details');
            $table->enum('status', ['Open', 'Ongoing', 'Resolved', 'Dismissed'])->default('Open');
            $table->string('evidence_file')->nullable(); // For supporting documents
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blotters');
    }
};
