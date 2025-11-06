<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->string('categoria', 50)->default('General')->after('descripcion');
            $table->string('metodo_pago', 20)->default('Efectivo')->after('categoria');
            $table->string('nota', 255)->nullable()->after('metodo_pago');
        });
    }

    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropColumn(['categoria', 'metodo_pago', 'nota']);
        });
    }
};
