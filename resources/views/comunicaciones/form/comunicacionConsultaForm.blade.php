<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label>{{ __('app.fields.order') }}</label>
			<select name="order" class="form-control">
				<option value="" {{ (string) old('order') === '' ? 'selected' : '' }}>{{ __('app.common.select') }}</option>
				<option value="coordinacion" {{ (string) old('order') === 'coordinacion' ? 'selected' : '' }}>{{ __('app.options.coordination') }}</option>
				<option value="compras" {{ (string) old('order') === 'compras' ? 'selected' : '' }}>{{ __('app.options.purchases') }}</option>
				<option value="servicios" {{ (string) old('order') === 'servicios' ? 'selected' : '' }}>{{ __('app.options.services') }}</option>
				<option value="entrada" {{ (string) old('order') === 'entrada' ? 'selected' : '' }}>{{ __('app.options.in') }}</option>
				<option value="salida" {{ (string) old('order') === 'salida' ? 'selected' : '' }}>{{ __('app.options.out') }}</option>
			</select>
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.date') }}</label>
				<input type="text" name="date" value="{{ old('date') }}" class="form-control pickadate-comunicacion">
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.office_number') }}</label>
			<input type="text" name="office_number" value="{{ old('office_number') }}" class="form-control">
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label>{{ __('app.fields.from') }}</label>
			<input type="text" name="from" value="{{ old('from') }}" class="form-control">
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.to') }}</label>
			<input type="text" name="to" value="{{ old('to') }}" class="form-control">
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.subject') }}</label>
			<input type="text" name="subject" value="{{ old('subject') }}" class="form-control">
		</div>
	</div>
</div>