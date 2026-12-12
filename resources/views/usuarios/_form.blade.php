<div class="marisol-formulario">
    <div class="mb-4">
        <h5 class="font-weight-bold mb-3">
            <i class="fas fa-user mr-2 text-muted"></i> Información de la cuenta
        </h5>

        <div class="form-group">
            <label for="name">Nombre completo <span class="text-danger">*</span></label>
            <input type="text" name="name" id="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $usuario->name ?? '') }}"
                   maxlength="100" required>
            @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="email">Correo electrónico <span class="text-danger">*</span></label>
            <input type="email" name="email" id="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email', $usuario->email ?? '') }}"
                   maxlength="255" required>
            @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
        </div>
    </div>

    <hr>

    <div class="mb-4">
        <h5 class="font-weight-bold mb-2">
            <i class="fas fa-user-shield mr-2 text-muted"></i> Roles de acceso
        </h5>

        <p class="text-muted">
            Puedes seleccionar uno o varios roles. Los permisos se acumularán.
        </p>

        @php
            $rolesSeleccionados = old(
                'roles',
                isset($usuario) ? $usuario->roles->pluck('name')->all() : []
            );
        @endphp

        <div class="row">
            @foreach($roles as $item)
                <div class="col-md-6 col-lg-4 mb-2">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox"
                               class="custom-control-input"
                               name="roles[]"
                               id="rol{{ $item->id }}"
                               value="{{ $item->name }}"
                               @checked(in_array($item->name, $rolesSeleccionados, true))>
                        <label class="custom-control-label" for="rol{{ $item->id }}">
                            {{ ucfirst(str_replace('_', ' ', $item->name)) }}
                        </label>
                    </div>
                </div>
            @endforeach
        </div>

        @error('roles') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
        @error('roles.*') <div class="text-danger small mt-2">{{ $message }}</div> @enderror

        <small class="form-text text-muted">
            El rol cliente se administra desde el módulo de clientes y no aparece aquí.
        </small>
    </div>

    <hr>

    <div class="mt-4">
        <h5 class="font-weight-bold mb-3">
            <i class="fas fa-lock mr-2 text-muted"></i> Seguridad y contraseña
        </h5>

        <div class="form-group">
            <label for="password">
                Contraseña
                @if(isset($usuario))
                    <span class="text-muted font-weight-normal">(opcional)</span>
                @else
                    <span class="text-danger">*</span>
                @endif
            </label>

            <input type="password" name="password" id="password"
                   class="form-control @error('password') is-invalid @enderror"
                   autocomplete="new-password"
                   @if(!isset($usuario)) required @endif>

            @error('password') <span class="invalid-feedback">{{ $message }}</span> @enderror

            @if(isset($usuario))
                <small class="form-text text-muted">
                    Déjalo vacío para conservar la contraseña actual.
                </small>
            @endif
        </div>

        <div class="form-group mb-0">
            <label for="password_confirmation">Confirmar contraseña</label>
            <input type="password" name="password_confirmation"
                   id="password_confirmation" class="form-control"
                   autocomplete="new-password"
                   @if(!isset($usuario)) required @endif>
        </div>
    </div>
</div>