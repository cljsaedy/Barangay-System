<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('issued_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resident_id')->nullable()->constrained('residents')->onDelete('set null');
            $table->foreignId('official_id')->nullable()->constrained('officials')->onDelete('set null');
            $table->string('owner_name');
            $table->string('document_type');
            $table->string('purpose')->nullable();
            $table->string('business_name')->nullable();
            $table->string('business_address')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('issued_documents');
    }
};
