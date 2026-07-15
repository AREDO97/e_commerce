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
        Schema::table('users', function (Blueprint $table) {
            //image path
            $table->string('image')->nullable();
            $table->string('year_of_study')->nullable();
            $table->string('course')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //for roll back
            $table->dropColumn('image');
            $table->dropColumn('year_of_study');
            $table->dropColumn('course');

        });
    }
};
