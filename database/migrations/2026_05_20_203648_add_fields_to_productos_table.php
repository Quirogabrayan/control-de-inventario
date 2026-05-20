<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->string('codigo')->unique()->after('id');
            $table->string('nombre')->after('codigo');
            $table->string('categoria')->nullable()->after('nombre');
            $table->decimal('precio', 10, 2)->default(0)->after('categoria');
            $table->integer('stock')->default(0)->after('precio');
            $table->integer('stock_minimo')->default(0)->after('stock');
            $table->integer('stock_target')->default(0)->after('stock_minimo');
        });
    }

    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->dropColumn(['codigo','nombre','categoria','precio','stock','stock_minimo','stock_target']);
        });
    }
};