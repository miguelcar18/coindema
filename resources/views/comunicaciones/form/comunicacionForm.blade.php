<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label>{{ __('app.fields.order') }} <span class="text-danger">*</span></label>
			<select name="orden" class="form-control" required>
				<option value="" {{ (string) old('orden', (isset($comunicacion) ? $comunicacion->orden : '')) === '' ? 'selected' : '' }}>{{ __('app.common.select') }}</option>
				<option value="coordinacion" {{ (string) old('orden', (isset($comunicacion) ? $comunicacion->orden : '')) === 'coordinacion' ? 'selected' : '' }}>{{ __('app.options.coordination') }}</option>
				<option value="compras" {{ (string) old('orden', (isset($comunicacion) ? $comunicacion->orden : '')) === 'compras' ? 'selected' : '' }}>{{ __('app.options.purchases') }}</option>
				<option value="servicios" {{ (string) old('orden', (isset($comunicacion) ? $comunicacion->orden : '')) === 'servicios' ? 'selected' : '' }}>{{ __('app.options.services') }}</option>
				<option value="entrada" {{ (string) old('orden', (isset($comunicacion) ? $comunicacion->orden : '')) === 'entrada' ? 'selected' : '' }}>{{ __('app.options.in') }}</option>
				<option value="salida" {{ (string) old('orden', (isset($comunicacion) ? $comunicacion->orden : '')) === 'salida' ? 'selected' : '' }}>{{ __('app.options.out') }}</option>
			</select>
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.date') }} <span class="text-danger">*</span></label>
			@if(isset($comunicacion->fecha))
                {{--*/ $separarFecha =  explode('-', $comunicacion->fecha) /*--}}
                {{--*/ $fechaNormal =  $separarFecha[2].'/'.$separarFecha[1].'/'.$separarFecha[0] /*--}}
                <input type="text" name="fecha" value="{{ old('fecha', $fechaNormal) }}" class="form-control pickadate-comunicacion" required>
            @else
				<input type="text" name="fecha" value="{{ old('fecha', (isset($comunicacion) ? $comunicacion->fecha : '')) }}" class="form-control pickadate-comunicacion" required>
			@endif
			<label id="fecha-error" class="validation-error-label" for="fecha"></label>
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.office_number') }} <span class="text-danger">*</span></label>
			<input type="text" name="numero_oficio" value="{{ old('numero_oficio', (isset($comunicacion) ? $comunicacion->numero_oficio : '')) }}" class="form-control" required>
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label>{{ __('app.fields.from') }} <span class="text-danger">*</span></label>
			<input type="text" name="de" value="{{ old('de', (isset($comunicacion) ? $comunicacion->de : '')) }}" class="form-control" required>
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.to') }} <span class="text-danger">*</span></label>
			<input type="text" name="para" value="{{ old('para', (isset($comunicacion) ? $comunicacion->para : '')) }}" class="form-control" required>
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.subject') }} <span class="text-danger">*</span></label>
			<input type="text" name="asunto" value="{{ old('asunto', (isset($comunicacion) ? $comunicacion->asunto : '')) }}" class="form-control" required>
		</div>
	</div>
</div>