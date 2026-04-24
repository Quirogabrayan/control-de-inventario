<!doctype html>
<html lang="en">
<head>
    <title>Productos</title>
</head>

<body>

<h2>Productos</h2>

<form method="POST" action="/productos">
    @csrf
    <input name="nombre" placeholder="Nombre">
    <input name="cantidad" placeholder="Cantidad">
    <input name="precio" placeholder="Precio">
    <input name="categoria" placeholder="Categoría">
    <button>Guardar</button>
</form>

<hr>

@foreach($productos as $p)
    <div>
        {{ $p->nombre }} - {{ $p->precio }}

        <form method="POST" action="/productos/{{ $p->id }}">
            @csrf
            @method('DELETE')
            <button>Eliminar</button>
        </form>
    </div>
@endforeach

</body>
</html>