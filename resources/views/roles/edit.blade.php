@extends('adminlte::page')

@section('title', 'Editar rol')

@section('content_header')
    <h1 class="marisol-titulo mb-1">
        <i class="fas fa-user-shield mr-2"></i>
        Editar rol
    </h1>
    <p class="marisol-subtitulo">Define los permisos que tendrá este rol.</p>
@stop

@section('content')
    <div class="card marisol-card marisol-card-primary">
        <form action="{{ route('roles.update', $role) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="card-body">
                <div class="form-group">
                    <label for="name">Nombre interno del rol</label>
                    <input type="text" name="name" id="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $role->name ?? '') }}"
                           placeholder="Ejemplo: encargado_caja"
                           pattern="[a-z][a-z0-9_]*"
                           maxlength="100" required>
                    @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    <small class="form-text text-muted">
                        Utiliza minúsculas, números y guion bajo. No uses espacios ni tildes.
                    </small>
                </div>

                <hr>

                <div class="d-flex justify-content-between flex-wrap align-items-center mb-3">
                    <h5 class="font-weight-bold mb-2">Permisos por módulo</h5>
                    <button type="button" class="btn btn-outline-primary btn-sm" id="seleccionarTodos">
                        Seleccionar todos
                    </button>
                </div>

                @php
                    $seleccionados = old(
                        'permissions',
                        isset($role) ? $role->permissions->pluck('id')->map(fn($id) => (string)$id)->all() : []
                    );
                @endphp

                <div class="row">
                    @foreach($permisos as $modulo => $lista)
                        <div class="col-lg-6 mb-3">
                            <div class="card card-outline card-secondary h-100">
                                <div class="card-header py-2">
                                    <strong class="text-capitalize">
                                        {{ str_replace('_', ' ', $modulo) }}
                                    </strong>
                                </div>
                                <div class="card-body">
                                    @foreach($lista as $permiso)
                                        <div class="custom-control custom-checkbox mb-2">
                                            <input type="checkbox"
                                                   class="custom-control-input permiso-checkbox"
                                                   name="permissions[]"
                                                   id="permiso{{ $permiso->id }}"
                                                   value="{{ $permiso->id }}"
                                                   @checked(in_array((string)$permiso->id, $seleccionados, true))>
                                            <label class="custom-control-label" for="permiso{{ $permiso->id }}">
                                                {{ ucfirst(str_replace('_', ' ', explode('.', $permiso->name, 2)[1] ?? $permiso->name)) }}
                                                <small class="d-block text-muted">{{ $permiso->name }}</small>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @error('permissions') <div class="text-danger">{{ $message }}</div> @enderror
                @error('permissions.*') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-1"></i> Volver
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save mr-1"></i> Guardar rol
                </button>
            </div>
        </form>
    </div>
@stop

@section('adminlte_js')
    @parent
    <script>
        document.getElementById('seleccionarTodos')?.addEventListener('click', function () {
            const casillas = Array.from(document.querySelectorAll('.permiso-checkbox'));
            const seleccionar = casillas.some(c => !c.checked);
            casillas.forEach(c => c.checked = seleccionar);
            this.textContent = seleccionar ? 'Desmarcar todos' : 'Seleccionar todos';
        });
    </script>
@stop