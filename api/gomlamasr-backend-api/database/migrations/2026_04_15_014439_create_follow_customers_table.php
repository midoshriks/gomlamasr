<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('follow_customers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('shope_id');
            $table->unsignedBigInteger('shope_naw_id')->nullable();
            $table->timestamps();

            // Indexes بس من غير foreign keys
            $table->index('customer_id');
            $table->index('shope_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('follow_customers');
    }
};
