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
        Schema::table('experience', function (Blueprint $table) {
            $table->string('technologies')->nullable()->after('description');
            // Sekalian benerin start_date & end_date jadi string biar gampang input "Jan 2025"
            $table->string('start_date')->change();
            $table->string('end_date')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('experience', function (Blueprint $table) {
            $table->dropColumn('technologies');
            $table->date('start_date')->change();
            $table->date('end_date')->nullable()->change();
        });
    }
};
