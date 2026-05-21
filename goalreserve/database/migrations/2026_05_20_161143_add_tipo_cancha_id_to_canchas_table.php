<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('canchas', function (Blueprint $table) {

            $table->foreignId('tipo_cancha_id')
                  ->nullable()
                  ->constrained()
                  ->onDelete('cascade');

        });
    }

    public function down(): void
    {
        Schema::table('canchas', function (Blueprint $table) {

            $table->dropForeign(['tipo_cancha_id']);

            $table->dropColumn('tipo_cancha_id');

        });
    }
};