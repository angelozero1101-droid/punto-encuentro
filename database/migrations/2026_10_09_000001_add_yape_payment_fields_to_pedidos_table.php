<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->string('metodo_pago', 30)->default('efectivo');
            $table->string('yape_comprobante')->nullable();
            $table->string('estado_pago', 30)->default('no_aplica');
            $table->timestamp('fecha_pago')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropColumn([
                'metodo_pago',
                'yape_comprobante',
                'estado_pago',
                'fecha_pago',
            ]);
        });
    }
};
