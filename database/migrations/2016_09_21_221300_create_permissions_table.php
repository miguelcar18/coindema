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
        Schema::create('permissions', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_card');
            $table->string('name');
            $table->string('position');
            $table->string('staff_type');
            $table->string('assigned_to');
            $table->string('permission_type');
            $table->string('duration');
            $table->date('since');
            $table->date('until');
            $table->string('substitute');
            $table->string('approval');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::drop('permissions');
    }
};
