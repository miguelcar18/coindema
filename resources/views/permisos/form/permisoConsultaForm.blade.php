<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label>{{ __('app.fields.permit_type') }}</label>
			<select name="tipo_permiso" class="form-control">
				<option value="" {{ (string) old('tipo_permiso') === '' ? 'selected' : '' }}>{{ __('app.common.select') }}</option>
				<option value="Remunerado" {{ (string) old('tipo_permiso') === 'Remunerado' ? 'selected' : '' }}>{{ __('app.options.paid') }}</option>
				<option value="No Remunerado" {{ (string) old('tipo_permiso') === 'No Remunerado' ? 'selected' : '' }}>{{ __('app.options.unpaid') }}</option>
			</select>
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.since') }}</label>
				<input type="text" name="desde" value="{{ old('desde') }}" class="form-control pickadate-comunicacion">
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.until') }}</label>
				<input type="text" name="hasta" value="{{ old('hasta') }}" class="form-control pickadate-comunicacion">
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label>{{ __('app.fields.substitute') }}</label>
			<div class="checkbox-switch">
				<select name="suplente" class="form-control">
				<option value="" {{ (string) old('suplente') === '' ? 'selected' : '' }}>{{ __('app.common.select') }}</option>
				<option value="1" {{ (string) old('suplente') === '1' ? 'selected' : '' }}>{{ __('app.common.yes') }}</option>
				<option value="0" {{ (string) old('suplente') === '0' ? 'selected' : '' }}>{{ __('app.common.no') }}</option>
			</select>
			</div>
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.status') }}</label>
			<div class="checkbox-switch">
				<select name="aprobacion" class="form-control">
				<option value="" {{ (string) old('aprobacion') === '' ? 'selected' : '' }}>{{ __('app.common.select') }}</option>
				<option value="1" {{ (string) old('aprobacion') === '1' ? 'selected' : '' }}>{{ __('app.status.approved') }}</option>
				<option value="0" {{ (string) old('aprobacion') === '0' ? 'selected' : '' }}>{{ __('app.status.rejected') }}</option>
			</select>
			</div>
		</div>
	</div>
</div>