<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    public function up()
{
    Schema::create('productos', function (Blueprint $table) {
        $table->id();
        $table->string('nombre');
        $table->integer('cantidad');
        $table->decimal('precio', 10, 2);
        $table->string('categoria')->nullable();
        $table->timestamps();
    });
}

protected $fillable = [
    'nombre',
    'cantidad',
    'precio',
    'categoria'
];
}
