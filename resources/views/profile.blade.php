@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Mi Perfil</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('perfil.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- FOTO DE PERFIL --}}
        <div class="card mb-4 p-4">
            <div class="d-flex align-items-center gap-4 mb-3">
                <div>
                    @if(auth()->user()->foto_perfil)
                        <img src="{{ asset('storage/' . auth()->user()->foto_perfil) }}"
                             id="preview"
                             class="rounded-circle"
                             style="width:90px;height:90px;object-fit:cover;">
                    @else
                        <div id="preview-placeholder"
                             class="rounded-circle bg-primary d-flex align-items-center justify-content-center"
                             style="width:90px;height:90px;">
                            <span class="text-white fs-2">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        </div>
                        <img id="preview" src="" class="rounded-circle d-none"
                             style="width:90px;height:90px;object-fit:cover;">
                    @endif
                </div>
                <div>
                    <label class="btn btn-outline-secondary btn-sm">
                        📷 Cambiar foto
                        <input type="file" name="foto_perfil" accept="image/*" class="d-none"
                               onchange="previewFoto(this)">
                    </label>
                    <p class="text-muted small mt-1 mb-0">JPG o PNG, máx 2MB</p>
                </div>
            </div>
        </div>

        {{-- DATOS PERSONALES --}}
        <div class="card mb-4 p-4">
            <h5 class="mb-3">Datos Personales</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', auth()->user()->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Apellidos</label>
                    <input type="text" name="apellido" class="form-control @error('apellido') is-invalid @enderror"
                           value="{{ old('apellido', auth()->user()->apellido) }}">
                    @error('apellido')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Correo Electrónico</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', auth()->user()->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        {{-- CAMBIAR CONTRASEÑA --}}
        <div class="card mb-4 p-4">
            <h5 class="mb-3">Cambiar Contraseña <small class="text-muted fs-6">(opcional)</small></h5>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Contraseña Actual</label>
                    <input type="password" name="current_password"
                           class="form-control @error('current_password') is-invalid @enderror">
                    @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nueva Contraseña</label>
                    <input type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Confirmar Contraseña</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary px-4">💾 Guardar Cambios</button>
    </form>
</div>

<script>
function previewFoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const preview = document.getElementById('preview');
            const placeholder = document.getElementById('preview-placeholder');
            preview.src = e.target.result;
            preview.classList.remove('d-none');
            if (placeholder) placeholder.classList.add('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection