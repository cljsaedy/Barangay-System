<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_permits', function (Blueprint $table) {
            $table->id();
            $table->string('permit_number')->unique(); // The Reference Number
            $table->string('business_name');
            $table->string('owner_name');
            $table->string('business_type')->nullable();
            $table->date('issue_date');
            $table->date('expiry_date');
            $table->enum('status', ['Active', 'Expired', 'Renewed'])->default('Active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_permits');
    }
};
