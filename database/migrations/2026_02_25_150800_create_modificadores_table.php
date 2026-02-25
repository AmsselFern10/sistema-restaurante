<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modificadores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')
                ->constrained('menus')
                ->cascadeOnDelete();

            $table->string('nombre'); // ej: Extra queso
            $table->decimal('precio_adicional', 10, 2)->default(0);
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->index(['menu_id', 'activo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modificadores');
    }
};