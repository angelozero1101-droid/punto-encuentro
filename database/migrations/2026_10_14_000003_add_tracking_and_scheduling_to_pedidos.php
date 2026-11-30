<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->uuid('tracking_token')->nullable()->unique();
            $table->dateTime('scheduled_for')->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropUnique(['tracking_token']);
            $table->dropIndex(['scheduled_for']);
            $table->dropColumn(['tracking_token', 'scheduled_for']);
        });
    }
};
