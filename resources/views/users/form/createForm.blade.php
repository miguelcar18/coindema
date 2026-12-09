<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label>Imagen de perfil</label>
            <input type="file" name="file" class="file-styled" accept="image/jpg,image/png,image/jpeg,image/gif">
            <span class="help-block">Formatos aceptados: gif, png, jpg. Tamaño máximo del archivo 2 Mb</span>
		</div>
		<div class="col-md-4">
			<label>Nombre de usuario <span class="text-danger">*</span></label>
			<input type="text" name="username" value="{{ old('username') }}" class="form-control" placeholder="Nombre de usuario" required>
		</div>
		<div class="col-md-4">
			<label>Rol de usuario <span class="text-danger">*</span></label>
			<select name="rol" class="form-control" required>
				<option value="" {{ (string) old('rol') === '' ? 'selected' : '' }}>Seleccione</option>
				<option value="1" {{ (string) old('rol') === '1' ? 'selected' : '' }}>Administrador</option>
				<option value="0" {{ (string) old('rol') === '0' ? 'selected' : '' }}>Usuario</option>
			</select>
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-6">
			<label>Contraseña <span class="text-danger">*</span></label>
			<input type="password" name="password" class="form-control" placeholder="Contraseña" required>
		</div>
		<div class="col-md-6">
			<label>Repetir contraseña <span class="text-danger">*</span></label>
			<input type="password" name="password_confirmation" class="form-control" placeholder="Repita la contraseña" required id="password_confirmation">
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-6">
			<label>Nombre y apellido <span class="text-danger">*</span></label>
			<input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Nombre y apellido" required>
		</div>
		<div class="col-md-6">
			<label>Email <span class="text-danger">*</span></label>
			<input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="Email" required>
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-12">
			<label>Detalles</label>
			<textarea name="details" class="form-control" rows="5">{{ old('details') }}</textarea>
		</div>
	</div>
</div>