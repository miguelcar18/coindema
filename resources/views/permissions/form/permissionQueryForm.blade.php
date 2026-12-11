<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label>{{ __('app.fields.permission_type') }}</label>
			<select name="permission_type" class="form-control">
				<option value="" {{ (string) old('permission_type') === '' ? 'selected' : '' }}>{{ __('app.common.select') }}</option>
				<option value="Remunerado" {{ (string) old('permission_type') === 'Remunerado' ? 'selected' : '' }}>{{ __('app.options.paid') }}</option>
				<option value="No Remunerado" {{ (string) old('permission_type') === 'No Remunerado' ? 'selected' : '' }}>{{ __('app.options.unpaid') }}</option>
			</select>
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.since') }}</label>
				<input type="text" name="since" value="{{ old('since') }}" class="form-control pickadate-comunicacion">
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.until') }}</label>
				<input type="text" name="until" value="{{ old('until') }}" class="form-control pickadate-comunicacion">
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label>{{ __('app.fields.substitute') }}</label>
			<div class="checkbox-switch">
				<select name="substitute" class="form-control">
				<option value="" {{ (string) old('substitute') === '' ? 'selected' : '' }}>{{ __('app.common.select') }}</option>
				<option value="1" {{ (string) old('substitute') === '1' ? 'selected' : '' }}>{{ __('app.common.yes') }}</option>
				<option value="0" {{ (string) old('substitute') === '0' ? 'selected' : '' }}>{{ __('app.common.no') }}</option>
			</select>
			</div>
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.status') }}</label>
			<div class="checkbox-switch">
				<select name="approval" class="form-control">
				<option value="" {{ (string) old('approval') === '' ? 'selected' : '' }}>{{ __('app.common.select') }}</option>
				<option value="1" {{ (string) old('approval') === '1' ? 'selected' : '' }}>{{ __('app.status.approved') }}</option>
				<option value="0" {{ (string) old('approval') === '0' ? 'selected' : '' }}>{{ __('app.status.rejected') }}</option>
			</select>
			</div>
		</div>
	</div>
</div>