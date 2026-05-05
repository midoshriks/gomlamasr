<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->string('link_type')->nullable()->after('path');
            $table->unsignedBigInteger('link_id')->nullable()->after('link_type');
            $table->string('link_url')->nullable()->after('link_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->dropColumn(['link_type', 'link_id', 'link_url']);
        });
    }
};
