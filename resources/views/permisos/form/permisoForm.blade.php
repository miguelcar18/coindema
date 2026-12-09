<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label>Cédula <span class="text-danger">*</span></label>
			<input type="text" name="cedula" value="{{ old('cedula', (isset($permiso) ? $permiso->cedula : '')) }}" class="form-control" required>
		</div>
		<div class="col-md-4">
			<label>Nombre y apellido <span class="text-danger">*</span></label>
			<input type="text" name="nombre" value="{{ old('nombre', (isset($permiso) ? $permiso->nombre : '')) }}" class="form-control" required>
		</div>
		<div class="col-md-4">
			<label>Cargo <span class="text-danger">*</span></label>
			<input type="text" name="cargo" value="{{ old('cargo', (isset($permiso) ? $permiso->cargo : '')) }}" class="form-control" required>
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label>Tipo de personal <span class="text-danger">*</span></label>
			<input type="text" name="tipo_personal" value="{{ old('tipo_personal', (isset($permiso) ? $permiso->tipo_personal : '')) }}" class="form-control" required>
		</div>
		<div class="col-md-4">
			<label>Adscrito <span class="text-danger">*</span></label>
			<input type="text" name="adscrito" value="{{ old('adscrito', (isset($permiso) ? $permiso->adscrito : '')) }}" class="form-control" required>
		</div>
		<div class="col-md-4">
			<label>Tipo de permiso <span class="text-danger">*</span></label>
			<select name="tipo_permiso" class="form-control" required>
				<option value="" {{ (string) old('tipo_permiso', (isset($permiso) ? $permiso->tipo_permiso : '')) === '' ? 'selected' : '' }}>Seleccione</option>
				<option value="Remunerado" {{ (string) old('tipo_permiso', (isset($permiso) ? $permiso->tipo_permiso : '')) === 'Remunerado' ? 'selected' : '' }}>Remunerado</option>
				<option value="No Remunerado" {{ (string) old('tipo_permiso', (isset($permiso) ? $permiso->tipo_permiso : '')) === 'No Remunerado' ? 'selected' : '' }}>No Remunerado</option>
			</select>
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label>Duración <span class="text-danger">*</span></label>
			<input type="text" name="duracion" value="{{ old('duracion', (isset($permiso) ? $permiso->duracion : '')) }}" class="form-control" required>
		</div>
		<div class="col-md-4">
			<label>Desde <span class="text-danger">*</span></label>
			@if(isset($permiso->desde))
                {{--*/ $separarDesde =  explode('-', $permiso->desde) /*--}}
                {{--*/ $fechaDesde =  $separarDesde[2].'/'.$separarDesde[1].'/'.$separarDesde[0] /*--}}
                <input type="text" name="desde" value="{{ old('desde', $fechaDesde) }}" class="form-control pickadate-comunicacion" required>
            @else
				<input type="text" name="desde" value="{{ old('desde', (isset($permiso) ? $permiso->desde : '')) }}" class="form-control pickadate-comunicacion" required>
			@endif
		</div>
		<div class="col-md-4">
			<label>Hasta <span class="text-danger">*</span></label>
			@if(isset($permiso->hasta))
                {{--*/ $separarHasta =  explode('-', $permiso->hasta) /*--}}
                {{--*/ $fechaHasta =  $separarHasta[2].'/'.$separarHasta[1].'/'.$separarHasta[0] /*--}}
                <input type="text" name="hasta" value="{{ old('hasta', $fechaHasta) }}" class="form-control pickadate-comunicacion" required>
            @else
				<input type="text" name="hasta" value="{{ old('hasta', (isset($permiso) ? $permiso->hasta : '')) }}" class="form-control pickadate-comunicacion" required>
			@endif
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label>Suplencia</label>
			<div class="checkbox-switch">
				<input type="checkbox" name="suplente" value="1" class="switch" data-on-color="success" data-off-color="danger" data-on-text="Si" data-off-text="No" {{ old('suplente', (isset($permiso) ? $permiso->suplente : false)) ? 'checked' : '' }}>
			</div>
		</div>
		<div class="col-md-4">
			<label>Estado</label>
			<div class="checkbox-switch">
				<input type="checkbox" name="aprobacion" value="1" class="switch" data-on-color="success" data-off-color="danger" data-on-text="Aprobado" data-off-text="Rechazado" {{ old('aprobacion', (isset($permiso) ? $permiso->aprobacion : false)) ? 'checked' : '' }}>
			</div>
		</div>
	</div>
</div>