<div class="form-group">
	<div class="row">
		<div class="col-md-3">
			<label>{{ __('app.fields.unit') }} <span class="text-danger">*</span></label>
			<input type="text" name="unidad" value="{{ old('unidad', (isset($vehiculo) ? $vehiculo->unidad : '')) }}" class="form-control" placeholder="{{ __('app.fields.unit') }}" required>
		</div>
		<div class="col-md-3">
			<label>{{ __('app.fields.brand') }} <span class="text-danger">*</span></label>
			<input type="text" name="marca" value="{{ old('marca', (isset($vehiculo) ? $vehiculo->marca : '')) }}" class="form-control" placeholder="{{ __('app.fields.brand') }}" required>
		</div>
		<div class="col-md-3">
			<label>{{ __('app.fields.model') }} <span class="text-danger">*</span></label>
			<input type="text" name="modelo" value="{{ old('modelo', (isset($vehiculo) ? $vehiculo->modelo : '')) }}" class="form-control" placeholder="{{ __('app.fields.model') }}" required>
		</div>
		<div class="col-md-3">
			<label>{{ __('app.fields.plate') }} <span class="text-danger">*</span></label>
			<input type="text" name="placa" value="{{ old('placa', (isset($vehiculo) ? $vehiculo->placa : '')) }}" class="form-control" placeholder="{{ __('app.fields.plate') }}" required>
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-3">
			<label>{{ __('app.fields.serial') }} <span class="text-danger">*</span></label>
			<input type="text" name="serial" value="{{ old('serial', (isset($vehiculo) ? $vehiculo->serial : '')) }}" class="form-control" placeholder="{{ __('app.fields.serial') }}" required>
		</div>
		<div class="col-md-3">
			<label>{{ __('app.fields.body') }} <span class="text-danger">*</span></label>
			<input type="text" name="carroceria" value="{{ old('carroceria', (isset($vehiculo) ? $vehiculo->carroceria : '')) }}" class="form-control" placeholder="{{ __('app.fields.body') }}" required>
		</div>
		<div class="col-md-3">
			<label>{{ __('app.fields.engine_serial') }} <span class="text-danger">*</span></label>
			<input type="text" name="serial_motor" value="{{ old('serial_motor', (isset($vehiculo) ? $vehiculo->serial_motor : '')) }}" class="form-control" placeholder="{{ __('app.fields.engine_serial') }}" required>
		</div>
		<div class="col-md-3">
			<label>{{ __('app.fields.color') }} <span class="text-danger">*</span></label>
			<input type="text" name="color" value="{{ old('color', (isset($vehiculo) ? $vehiculo->color : '')) }}" class="form-control" placeholder="{{ __('app.fields.color') }}" required>
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-6">
			<label>{{ __('app.fields.department') }} <span class="text-danger">*</span></label>
			<select name="departamento" id="departamento" class="form-control" required>
				@foreach($departamentos as $key => $label)
					<option value="{{ $key }}" {{ (string) old('departamento', (isset($vehiculo) ? $vehiculo->departamento : '')) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
				@endforeach
			</select>
		</div>
		<div class="col-md-6">
			<label>{{ __('app.fields.status') }} <span class="text-danger">*</span></label>
			<textarea name="estado" class="form-control" rows="5">{{ old('estado', (isset($vehiculo) ? $vehiculo->estado : '')) }}</textarea>
		</div>
	</div>
</div>