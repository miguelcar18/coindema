<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label class="control-label">{{ __('app.fields.product') }}</label>
			<select name="producto" class="form-control">
				<option value="" {{ (string) old('producto') === '' ? 'selected' : '' }}>{{ __('app.common.select') }}</option>
				<option value="equipos" {{ (string) old('producto') === 'equipos' ? 'selected' : '' }}>{{ __('app.options.equipment') }}</option>
				<option value="herramientas" {{ (string) old('producto') === 'herramientas' ? 'selected' : '' }}>{{ __('app.options.tools') }}</option>
				<option value="maquinarias" {{ (string) old('producto') === 'maquinarias' ? 'selected' : '' }}>{{ __('app.options.machinery') }}</option>
				<option value="materiales" {{ (string) old('producto') === 'materiales' ? 'selected' : '' }}>{{ __('app.options.materials') }}</option>
			</select>
		</div>
		<div class="col-md-4">
			<label class="control-label">{{ __('app.fields.model') }}</label>
			<input type="text" name="modelo" value="{{ old('modelo') }}" class="form-control" placeholder="{{ __('app.fields.model') }}">
		</div>
		<div class="col-md-4">
			<label class="control-label">{{ __('app.fields.brand') }}</label>
			<input type="text" name="marca" value="{{ old('marca') }}" class="form-control" placeholder="{{ __('app.fields.brand') }}">
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label class="control-label">{{ __('app.fields.quantity') }}</label>
			<input type="number" name="cantidad" value="{{ old('cantidad') }}" id="cantidad" class="form-control" placeholder="0.00" step="any" min="1">
		</div>
		<div class="col-md-4">
			<label class="control-label">{{ __('app.fields.serial') }}</label>
			<input type="text" name="serial" value="{{ old('serial') }}" class="form-control" placeholder="{{ __('app.fields.serial') }}">
		</div>
		<div class="col-md-4">
			<label class="control-label">{{ __('app.fields.department') }}</label>
			<select name="departamento" id="departamento" class="form-control">
				@foreach($departamentos as $key => $label)
					<option value="{{ $key }}" {{ (string) old('departamento') === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
				@endforeach
			</select>
		</div>
	</div>
</div>