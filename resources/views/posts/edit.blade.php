@extends('layouts.app')
@section('content')

<div class="container">
<h1>Editar publicación</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST"
      action="{{ route('posts.update',$post) }}">

    @csrf
    @method('PUT')

    <div>
        <label>Título</label>
        <input type="text" name="title"
               value="{{ old('title', $post->title) }}"
               maxlength="150" required>
    </div>

    <div>
        <label>Slug (opcional)</label>
        <input type="text" name="slug"
               value="{{ old('slug', $post->slug) }}">
    </div>

    <div>
        <label>Contenido</label>
        <textarea name="content" rows="6" required>{{ old('content', $post->content) }}</textarea>
    </div>

    <div>
        <label>Estado</label>
        <select name="status">
            <option value="draft" {{ $post->status == 'draft' ? 'selected' : '' }}>
                Borrador
            </option>
            <option value="published" {{ $post->status == 'published' ? 'selected' : '' }}>
                Publicado
            </option>
        </select>
    </div>

    <button type="submit">Actualizar</button>
</form>
</div>
@endsection