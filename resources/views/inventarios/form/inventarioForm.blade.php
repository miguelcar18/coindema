<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label class="control-label">{{ __('app.fields.product') }} <span class="text-danger">*</span></label>
			<select name="producto" class="form-control" required>
				<option value="" {{ (string) old('producto', (isset($inventario) ? $inventario->producto : '')) === '' ? 'selected' : '' }}>{{ __('app.common.select') }}</option>
				<option value="equipos" {{ (string) old('producto', (isset($inventario) ? $inventario->producto : '')) === 'equipos' ? 'selected' : '' }}>{{ __('app.options.equipment') }}</option>
				<option value="herramientas" {{ (string) old('producto', (isset($inventario) ? $inventario->producto : '')) === 'herramientas' ? 'selected' : '' }}>{{ __('app.options.tools') }}</option>
				<option value="maquinarias" {{ (string) old('producto', (isset($inventario) ? $inventario->producto : '')) === 'maquinarias' ? 'selected' : '' }}>{{ __('app.options.machinery') }}</option>
				<option value="materiales" {{ (string) old('producto', (isset($inventario) ? $inventario->producto : '')) === 'materiales' ? 'selected' : '' }}>{{ __('app.options.materials') }}</option>
			</select>
		</div>
		<div class="col-md-4">
			<label class="control-label">{{ __('app.fields.model') }} <span class="text-danger">*</span></label>
			<input type="text" name="modelo" value="{{ old('modelo', (isset($inventario) ? $inventario->modelo : '')) }}" class="form-control" placeholder="{{ __('app.fields.model') }}" required>
		</div>
		<div class="col-md-4">
			<label class="control-label">{{ __('app.fields.brand') }} <span class="text-danger">*</span></label>
			<input type="text" name="marca" value="{{ old('marca', (isset($inventario) ? $inventario->marca : '')) }}" class="form-control" placeholder="{{ __('app.fields.brand') }}" required>
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label class="control-label">{{ __('app.fields.quantity') }} <span class="text-danger">*</span></label>
			<input type="number" name="cantidad" value="{{ old('cantidad', (isset($inventario) ? $inventario->cantidad : '')) }}" id="cantidad" class="form-control" placeholder="0.00" step="any" min="1">
		</div>
		<div class="col-md-4">
			<label class="control-label">{{ __('app.fields.serial') }} <span class="text-danger">*</span></label>
			<input type="text" name="serial" value="{{ old('serial', (isset($inventario) ? $inventario->serial : '')) }}" class="form-control" placeholder="{{ __('app.fields.serial') }}" required>
		</div>
		<div class="col-md-4">
			<label class="control-label">{{ __('app.fields.department') }} <span class="text-danger">*</span></label>
			<select name="departamento" id="departamento" class="form-control" required>
				@foreach($departamentos as $key => $label)
					<option value="{{ $key }}" {{ (string) old('departamento', (isset($inventario) ? $inventario->departamento : '')) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
				@endforeach
			</select>
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-12">
			<label class="control-label">{{ __('app.fields.observations') }}</label>
			<textarea name="observaciones" class="form-control" rows="5">{{ old('observaciones', (isset($inventario) ? $inventario->observaciones : '')) }}</textarea>
		</div>
	</div>
</div>