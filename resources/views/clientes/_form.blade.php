<div class="row">
    <div class="col-md-6 form-group">
        <label for="name">Nombre completo <span class="text-danger">*</span></label>
        <input type="text" id="name" name="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $cliente->user->name ?? '') }}"
               maxlength="100" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 form-group">
        <label for="email">Correo electronico <span class="text-danger">*</span></label>
        <input type="email" id="email" name="email"
               class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $cliente->user->email ?? '') }}"
               maxlength="255" required>
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 form-group">
        <label for="celular">Celular</label>
        <input type="text" id="celular" name="celular"
               class="form-control @error('celular') is-invalid @enderror"
               value="{{ old('celular', $cliente->celular ?? '') }}"
               maxlength="25" placeholder="+51 999 999 999">
        @error('celular') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <small class="form-text text-muted">Puedes dejarlo vacio si el cliente no lo proporciono.</small>
    </div>

    <div class="col-md-6 form-group">
        <label for="direccion">Direccion</label>
        <input type="text" id="direccion" name="direccion"
               class="form-control @error('direccion') is-invalid @enderror"
               value="{{ old('direccion', $cliente->direccion ?? '') }}"
               maxlength="255">
        @error('direccion') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    @if($modo === 'crear')
        <div class="col-md-6 form-group">
            <label for="password">Contrasena <span class="text-danger">*</span></label>
            <input type="password" id="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   minlength="8" autocomplete="new-password" required>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6 form-group">
            <label for="password_confirmation">Confirmar contrasena <span class="text-danger">*</span></label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   class="form-control" minlength="8"
                   autocomplete="new-password" required>
        </div>
    @endif
</div>

@if($modo === 'crear')
    <div class="alert alert-info mb-0">
        <i class="fas fa-info-circle mr-1"></i>
        Se creara una cuenta con el rol <strong>cliente</strong> y su ficha asociada.
    </div>
@else
    <div class="alert alert-light border mb-0">
        <i class="fas fa-shield-alt mr-1"></i>
        La edicion no modifica la contrasena, el rol ni el historial de la cuenta.
    </div>
@endif