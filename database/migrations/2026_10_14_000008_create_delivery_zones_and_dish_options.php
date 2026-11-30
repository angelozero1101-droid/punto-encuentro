<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_zones', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->decimal('fee', 10, 2)->default(0);
            $table->decimal('max_km', 8, 2)->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::table('pedidos', function (Blueprint $table) {
            $table->foreignId('delivery_zone_id')->nullable()->constrained('delivery_zones')->nullOnDelete();
            $table->string('delivery_zone_name')->nullable();
        });

        Schema::create('dish_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plato_id')->constrained('platos')->cascadeOnDelete();
            $table->string('name');
            $table->string('group_name')->default('Extras');
            $table->string('type', 20)->default('extra');
            $table->decimal('price_delta', 10, 2)->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->index(['plato_id', 'active']);
        });

        Schema::table('pedido_items', function (Blueprint $table) {
            $table->decimal('option_amount', 10, 2)->default(0);
            $table->json('selected_options')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pedido_items', function (Blueprint $table) {
            $table->dropColumn(['option_amount', 'selected_options']);
        });
        Schema::dropIfExists('dish_options');
        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('delivery_zone_id');
            $table->dropColumn('delivery_zone_name');
        });
        Schema::dropIfExists('delivery_zones');
    }
};
