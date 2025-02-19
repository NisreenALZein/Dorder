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
            
                $table->unsignedBigInteger('area_id');
                $table->foreign('area_id')->on('areas')->references('id')->onDelete('cascade'); 
                $table->unsignedBigInteger('package_id');
                $table->foreign('package_id')->on('packages')->references('id')->onDelete('cascade'); 
           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
