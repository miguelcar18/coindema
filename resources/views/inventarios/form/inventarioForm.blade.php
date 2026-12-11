<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label class="control-label">{{ __('app.fields.product') }} <span class="text-danger">*</span></label>
			<select name="product" class="form-control" required>
				<option value="" {{ (string) old('product', (isset($inventario) ? $inventario->product : '')) === '' ? 'selected' : '' }}>{{ __('app.common.select') }}</option>
				<option value="equipos" {{ (string) old('product', (isset($inventario) ? $inventario->product : '')) === 'equipos' ? 'selected' : '' }}>{{ __('app.options.equipment') }}</option>
				<option value="herramientas" {{ (string) old('product', (isset($inventario) ? $inventario->product : '')) === 'herramientas' ? 'selected' : '' }}>{{ __('app.options.tools') }}</option>
				<option value="maquinarias" {{ (string) old('product', (isset($inventario) ? $inventario->product : '')) === 'maquinarias' ? 'selected' : '' }}>{{ __('app.options.machinery') }}</option>
				<option value="materiales" {{ (string) old('product', (isset($inventario) ? $inventario->product : '')) === 'materiales' ? 'selected' : '' }}>{{ __('app.options.materials') }}</option>
			</select>
		</div>
		<div class="col-md-4">
			<label class="control-label">{{ __('app.fields.model') }} <span class="text-danger">*</span></label>
			<input type="text" name="model" value="{{ old('model', (isset($inventario) ? $inventario->model : '')) }}" class="form-control" placeholder="{{ __('app.fields.model') }}" required>
		</div>
		<div class="col-md-4">
			<label class="control-label">{{ __('app.fields.brand') }} <span class="text-danger">*</span></label>
			<input type="text" name="brand" value="{{ old('brand', (isset($inventario) ? $inventario->brand : '')) }}" class="form-control" placeholder="{{ __('app.fields.brand') }}" required>
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label class="control-label">{{ __('app.fields.quantity') }} <span class="text-danger">*</span></label>
			<input type="number" name="quantity" value="{{ old('quantity', (isset($inventario) ? $inventario->quantity : '')) }}" id="quantity" class="form-control" placeholder="0.00" step="any" min="1">
		</div>
		<div class="col-md-4">
			<label class="control-label">{{ __('app.fields.serial') }} <span class="text-danger">*</span></label>
			<input type="text" name="serial" value="{{ old('serial', (isset($inventario) ? $inventario->serial : '')) }}" class="form-control" placeholder="{{ __('app.fields.serial') }}" required>
		</div>
		<div class="col-md-4">
			<label class="control-label">{{ __('app.fields.department') }} <span class="text-danger">*</span></label>
			<select name="department_id" id="department_id" class="form-control" required>
				@foreach($departamentos as $key => $label)
					<option value="{{ $key }}" {{ (string) old('department_id', (isset($inventario) ? $inventario->department_id : '')) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
				@endforeach
			</select>
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-12">
			<label class="control-label">{{ __('app.fields.observations') }}</label>
			<textarea name="observations" class="form-control" rows="5">{{ old('observations', (isset($inventario) ? $inventario->observations : '')) }}</textarea>
		</div>
	</div>
</div>