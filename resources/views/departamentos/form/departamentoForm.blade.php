<div class="form-group">
	<div class="row">
		<div class="col-md-6">
			<label>{{ __('app.fields.name') }} <span class="text-danger">*</span></label>
			<input type="text" name="nombre" value="{{ old('nombre', (isset($departamento) ? $departamento->nombre : '')) }}" class="form-control" required>
		</div>
		<div class="col-md-6">
			<label>{{ __('app.fields.notes') }}</label>
			<textarea name="notas" class="form-control" rows="5">{{ old('notas', (isset($departamento) ? $departamento->notas : '')) }}</textarea>
		</div>
	</div>
</div>