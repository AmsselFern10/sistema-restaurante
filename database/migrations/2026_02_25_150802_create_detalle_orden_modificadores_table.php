<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalle_orden_modificadores', function (Blueprint $table) {
            $table->id();

            $table->foreignId('detalle_orden_id')
                ->constrained('detalle_orden')
                ->cascadeOnDelete();

            $table->foreignId('modificador_id')
                ->constrained('modificadores')
                ->restrictOnDelete();

            $table->unsignedInteger('cantidad')->default(1);
            $table->decimal('precio_adicional', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->timestamps();

            $table->unique(
    ['detalle_orden_id', 'modificador_id'],
    'det_ord_mod_unique'
);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_orden_modificadores');
    }
};