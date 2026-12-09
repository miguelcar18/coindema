<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label>{{ __('app.fields.order') }}</label>
			<select name="orden" class="form-control">
				<option value="" {{ (string) old('orden') === '' ? 'selected' : '' }}>{{ __('app.common.select') }}</option>
				<option value="coordinacion" {{ (string) old('orden') === 'coordinacion' ? 'selected' : '' }}>{{ __('app.options.coordination') }}</option>
				<option value="compras" {{ (string) old('orden') === 'compras' ? 'selected' : '' }}>{{ __('app.options.purchases') }}</option>
				<option value="servicios" {{ (string) old('orden') === 'servicios' ? 'selected' : '' }}>{{ __('app.options.services') }}</option>
				<option value="entrada" {{ (string) old('orden') === 'entrada' ? 'selected' : '' }}>{{ __('app.options.in') }}</option>
				<option value="salida" {{ (string) old('orden') === 'salida' ? 'selected' : '' }}>{{ __('app.options.out') }}</option>
			</select>
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.date') }}</label>
				<input type="text" name="fecha" value="{{ old('fecha') }}" class="form-control pickadate-comunicacion">
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.office_number') }}</label>
			<input type="text" name="numero_oficio" value="{{ old('numero_oficio') }}" class="form-control">
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label>{{ __('app.fields.from') }}</label>
			<input type="text" name="de" value="{{ old('de') }}" class="form-control">
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.to') }}</label>
			<input type="text" name="para" value="{{ old('para') }}" class="form-control">
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.subject') }}</label>
			<input type="text" name="asunto" value="{{ old('asunto') }}" class="form-control">
		</div>
	</div>
</div>