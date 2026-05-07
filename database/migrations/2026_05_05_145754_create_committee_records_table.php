<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('committee_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('committee_id')->constrained()->onDelete('cascade');
            $table->string('record_type'); // Activity, Accomplishment, Partnership, Inventory, List
            $table->string('title');
            $table->text('details')->nullable();
            $table->date('date_recorded');
            $table->string('attachment_path')->nullable(); // For Photos/Videos/PDFs
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('committee_records');
    }
};
