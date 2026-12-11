<div class="form-group">
	<div class="row">
		<div class="col-md-6">
			<label>{{ __('app.fields.name') }} <span class="text-danger">*</span></label>
			<input type="text" name="name" value="{{ old('name', (isset($departamento) ? $departamento->name : '')) }}" class="form-control" required>
		</div>
		<div class="col-md-6">
			<label>{{ __('app.fields.notes') }}</label>
			<textarea name="notes" class="form-control" rows="5">{{ old('notes', (isset($departamento) ? $departamento->notes : '')) }}</textarea>
		</div>
	</div>
</div>