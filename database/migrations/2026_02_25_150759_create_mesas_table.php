<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mesas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->unsignedInteger('capacidad');
            $table->string('area')->nullable();
            $table->string('estado')->default('Libre');
            $table->string('notas')->nullable();
            $table->timestamps();

            $table->index(['estado', 'area']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mesas');
    }
};