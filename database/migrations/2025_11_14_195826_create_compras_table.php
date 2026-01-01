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
        Schema::create('compras', function (Blueprint $table) {
            $table->id('id_compra');
            $table->integer('cantidad');
            $table->decimal('precio_compra',10,2);
            $table->date('fecha');
            $table->time('hora');

            $table->foreignId('id_cliente')
               ->constrained('clientes', 'id_cliente')
               ->onDelete('cascade');

            $table->foreignId('id_producto')
               ->constrained('productos', 'id_producto')
               ->onDelete('cascade');

            $table->foreignId('id_pago')
               ->nullable()
               ->constrained('pagos','id_pago')
               ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compras');
    }
};
