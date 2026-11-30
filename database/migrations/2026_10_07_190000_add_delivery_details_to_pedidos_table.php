<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->string('tipo_entrega')->default('delivery');
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('delivery_km', 8, 2)->nullable();
            $table->decimal('delivery_fee', 10, 2)->default(0);
            $table->decimal('delivery_latitude', 10, 7)->nullable();
            $table->decimal('delivery_longitude', 10, 7)->nullable();
        });

        DB::table('pedidos')->where('subtotal', 0)->update(['subtotal' => DB::raw('total')]);
    }

    public function down(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropColumn([
                'tipo_entrega',
                'subtotal',
                'delivery_km',
                'delivery_fee',
                'delivery_latitude',
                'delivery_longitude',
            ]);
        });
    }
};
