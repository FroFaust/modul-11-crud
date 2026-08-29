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
        Schema::create('dpos', function (Blueprint $table) {
            $table->string('kode_drop_point')->primary();
            $table->string('kode_branch');
            $table->string('name_drop_point');
            $table->string('address_drop_point');
            $table->string('google_maps_drop_point');

            $table->foreign('kode_branch')
                ->references('kode_branch')
                ->on('branches')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dpos');
    }
};