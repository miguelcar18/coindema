<div class="form-group">
	<div class="row">
		<div class="col-md-3">
			<label>{{ __('app.fields.unit') }}</label>
			<input type="text" name="unidad" value="{{ old('unidad') }}" class="form-control" placeholder="{{ __('app.fields.unit') }}">
		</div>
		<div class="col-md-3">
			<label>{{ __('app.fields.brand') }}</label>
			<input type="text" name="marca" value="{{ old('marca') }}" class="form-control" placeholder="{{ __('app.fields.brand') }}">
		</div>
		<div class="col-md-3">
			<label>{{ __('app.fields.model') }}</label>
			<input type="text" name="modelo" value="{{ old('modelo') }}" class="form-control" placeholder="{{ __('app.fields.model') }}">
		</div>
		<div class="col-md-3">
			<label>{{ __('app.fields.plate') }}</label>
			<input type="text" name="placa" value="{{ old('placa') }}" class="form-control" placeholder="{{ __('app.fields.plate') }}">
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-3">
			<label>{{ __('app.fields.serial') }}</label>
			<input type="text" name="serial" value="{{ old('serial') }}" class="form-control" placeholder="{{ __('app.fields.serial') }}">
		</div>
		<div class="col-md-3">
			<label>{{ __('app.fields.body') }}</label>
			<input type="text" name="carroceria" value="{{ old('carroceria') }}" class="form-control" placeholder="{{ __('app.fields.body') }}">
		</div>
		<div class="col-md-3">
			<label>{{ __('app.fields.engine_serial') }}</label>
			<input type="text" name="serial_motor" value="{{ old('serial_motor') }}" class="form-control" placeholder="{{ __('app.fields.engine_serial') }}">
		</div>
		<div class="col-md-3">
			<label>{{ __('app.fields.color') }}</label>
			<input type="text" name="color" value="{{ old('color') }}" class="form-control" placeholder="{{ __('app.fields.color') }}">
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-6">
			<label>{{ __('app.fields.department') }}</label>
			<select name="departamento" id="departamento" class="form-control">
				@foreach($departamentos as $key => $label)
					<option value="{{ $key }}" {{ (string) old('departamento') === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
				@endforeach
			</select>
		</div>
		<div class="col-md-6">
			<label>{{ __('app.fields.status') }}</label>
			<textarea name="estado" class="form-control" rows="5">{{ old('estado') }}</textarea>
		</div>
	</div>
</div>