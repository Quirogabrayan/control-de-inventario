@extends('layouts.app')

@section('content')

<div class="container">

    <h1>{{ $post->title }}</h1>

    <p><strong>Slug:</strong> {{ $post->slug }}</p>

    <hr>

    <div class="border p-3 mb-3">
        {{ $post->content }}
    </div>

    <a href="{{ route('posts.index') }}" class="btn btn-secondary">
        Volver
    </a>

    <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning">
        Editar
    </a>

    <form method="POST"
          action="{{ route('posts.destroy', $post) }}"
          style="display:inline">

        @csrf
        @method('DELETE')

        <button class="btn btn-danger"
                onclick="return confirm('¿Eliminar esta publicación?')">
            Eliminar
        </button>
    </form>

</div>

@endsection