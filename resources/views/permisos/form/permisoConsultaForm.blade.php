<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label>Tipo de permiso</label>
			<select name="tipo_permiso" class="form-control">
				<option value="" {{ (string) old('tipo_permiso') === '' ? 'selected' : '' }}>Seleccione</option>
				<option value="Remunerado" {{ (string) old('tipo_permiso') === 'Remunerado' ? 'selected' : '' }}>Remunerado</option>
				<option value="No Remunerado" {{ (string) old('tipo_permiso') === 'No Remunerado' ? 'selected' : '' }}>No Remunerado</option>
			</select>
		</div>
		<div class="col-md-4">
			<label>Desde</label>
				<input type="text" name="desde" value="{{ old('desde') }}" class="form-control pickadate-comunicacion">
		</div>
		<div class="col-md-4">
			<label>Hasta</label>
				<input type="text" name="hasta" value="{{ old('hasta') }}" class="form-control pickadate-comunicacion">
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label>Suplencia</label>
			<div class="checkbox-switch">
				<select name="suplente" class="form-control">
				<option value="" {{ (string) old('suplente') === '' ? 'selected' : '' }}>Seleccione</option>
				<option value="1" {{ (string) old('suplente') === '1' ? 'selected' : '' }}>Si</option>
				<option value="0" {{ (string) old('suplente') === '0' ? 'selected' : '' }}>No</option>
			</select>
			</div>
		</div>
		<div class="col-md-4">
			<label>Estado</label>
			<div class="checkbox-switch">
				<select name="aprobacion" class="form-control">
				<option value="" {{ (string) old('aprobacion') === '' ? 'selected' : '' }}>Seleccione</option>
				<option value="1" {{ (string) old('aprobacion') === '1' ? 'selected' : '' }}>Aprobado</option>
				<option value="0" {{ (string) old('aprobacion') === '0' ? 'selected' : '' }}>Rechazado</option>
			</select>
			</div>
		</div>
	</div>
</div>