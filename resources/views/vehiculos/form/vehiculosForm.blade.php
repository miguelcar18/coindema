<div class="form-group">
	<div class="row">
		<div class="col-md-3">
			<label>{{ __('app.fields.unit') }} <span class="text-danger">*</span></label>
			<input type="text" name="unit" value="{{ old('unit', (isset($vehiculo) ? $vehiculo->unit : '')) }}" class="form-control" placeholder="{{ __('app.fields.unit') }}" required>
		</div>
		<div class="col-md-3">
			<label>{{ __('app.fields.brand') }} <span class="text-danger">*</span></label>
			<input type="text" name="brand" value="{{ old('brand', (isset($vehiculo) ? $vehiculo->brand : '')) }}" class="form-control" placeholder="{{ __('app.fields.brand') }}" required>
		</div>
		<div class="col-md-3">
			<label>{{ __('app.fields.model') }} <span class="text-danger">*</span></label>
			<input type="text" name="model" value="{{ old('model', (isset($vehiculo) ? $vehiculo->model : '')) }}" class="form-control" placeholder="{{ __('app.fields.model') }}" required>
		</div>
		<div class="col-md-3">
			<label>{{ __('app.fields.plate') }} <span class="text-danger">*</span></label>
			<input type="text" name="plate" value="{{ old('plate', (isset($vehiculo) ? $vehiculo->plate : '')) }}" class="form-control" placeholder="{{ __('app.fields.plate') }}" required>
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
			<input type="text" name="body" value="{{ old('body', (isset($vehiculo) ? $vehiculo->body : '')) }}" class="form-control" placeholder="{{ __('app.fields.body') }}" required>
		</div>
		<div class="col-md-3">
			<label>{{ __('app.fields.engine_serial') }} <span class="text-danger">*</span></label>
			<input type="text" name="engine_serial" value="{{ old('engine_serial', (isset($vehiculo) ? $vehiculo->engine_serial : '')) }}" class="form-control" placeholder="{{ __('app.fields.engine_serial') }}" required>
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
			<select name="department_id" id="department_id" class="form-control" required>
				@foreach($departamentos as $key => $label)
					<option value="{{ $key }}" {{ (string) old('department_id', (isset($vehiculo) ? $vehiculo->department_id : '')) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
				@endforeach
			</select>
		</div>
		<div class="col-md-6">
			<label>{{ __('app.fields.status') }} <span class="text-danger">*</span></label>
			<textarea name="status" class="form-control" rows="5">{{ old('status', (isset($vehiculo) ? $vehiculo->status : '')) }}</textarea>
		</div>
	</div>
</div>