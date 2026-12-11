<div class="form-group">
	<div class="row">
		<div class="col-md-3">
			<label>{{ __('app.fields.unit') }}</label>
			<input type="text" name="unit" value="{{ old('unit') }}" class="form-control" placeholder="{{ __('app.fields.unit') }}">
		</div>
		<div class="col-md-3">
			<label>{{ __('app.fields.brand') }}</label>
			<input type="text" name="brand" value="{{ old('brand') }}" class="form-control" placeholder="{{ __('app.fields.brand') }}">
		</div>
		<div class="col-md-3">
			<label>{{ __('app.fields.model') }}</label>
			<input type="text" name="model" value="{{ old('model') }}" class="form-control" placeholder="{{ __('app.fields.model') }}">
		</div>
		<div class="col-md-3">
			<label>{{ __('app.fields.plate') }}</label>
			<input type="text" name="plate" value="{{ old('plate') }}" class="form-control" placeholder="{{ __('app.fields.plate') }}">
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
			<input type="text" name="body" value="{{ old('body') }}" class="form-control" placeholder="{{ __('app.fields.body') }}">
		</div>
		<div class="col-md-3">
			<label>{{ __('app.fields.engine_serial') }}</label>
			<input type="text" name="engine_serial" value="{{ old('engine_serial') }}" class="form-control" placeholder="{{ __('app.fields.engine_serial') }}">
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
			<select name="department_id" id="department_id" class="form-control">
				@foreach($departamentos as $key => $label)
					<option value="{{ $key }}" {{ (string) old('department_id') === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
				@endforeach
			</select>
		</div>
		<div class="col-md-6">
			<label>{{ __('app.fields.status') }}</label>
			<textarea name="status" class="form-control" rows="5">{{ old('status') }}</textarea>
		</div>
	</div>
</div>