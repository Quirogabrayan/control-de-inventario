@extends('layouts.app')
@section('content')

<div class="container">
<h1>Nueva publicación</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('posts.store') }}">

    @csrf

    <div>
        <label>Título</label>
        <input type="text" name="title"
               value="{{ old('title') }}"
               maxlength="150" required>
    </div>

    <div>
        <label>Slug (opcional)</label>
        <input type="text" name="slug"
               value="{{ old('slug') }}">
    </div>

    <div>
        <label>Contenido</label>
        <textarea name="content" rows="6" required>{{ old('content') }}</textarea>
    </div>

    <div>
        <label>Estado</label>
        <select name="status">
            <option value="draft">Borrador</option>
            <option value="published">Publicado</option>
        </select>
    </div>

    <button type="submit">Guardar</button>
</form>
</div>
@endsection