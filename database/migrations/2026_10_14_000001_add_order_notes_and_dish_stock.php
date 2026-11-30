<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->string('indicaciones', 500)->nullable();
        });

        Schema::table('platos', function (Blueprint $table) {
            $table->unsignedInteger('stock')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('platos', function (Blueprint $table) {
            $table->dropColumn('stock');
        });

        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropColumn('indicaciones');
        });
    }
};
