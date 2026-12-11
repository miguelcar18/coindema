<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label>{{ __('app.fields.order') }} <span class="text-danger">*</span></label>
			<select name="order" class="form-control" required>
				<option value="" {{ (string) old('order', (isset($comunicacion) ? $comunicacion->order : '')) === '' ? 'selected' : '' }}>{{ __('app.common.select') }}</option>
				<option value="coordinacion" {{ (string) old('order', (isset($comunicacion) ? $comunicacion->order : '')) === 'coordinacion' ? 'selected' : '' }}>{{ __('app.options.coordination') }}</option>
				<option value="compras" {{ (string) old('order', (isset($comunicacion) ? $comunicacion->order : '')) === 'compras' ? 'selected' : '' }}>{{ __('app.options.purchases') }}</option>
				<option value="servicios" {{ (string) old('order', (isset($comunicacion) ? $comunicacion->order : '')) === 'servicios' ? 'selected' : '' }}>{{ __('app.options.services') }}</option>
				<option value="entrada" {{ (string) old('order', (isset($comunicacion) ? $comunicacion->order : '')) === 'entrada' ? 'selected' : '' }}>{{ __('app.options.in') }}</option>
				<option value="salida" {{ (string) old('order', (isset($comunicacion) ? $comunicacion->order : '')) === 'salida' ? 'selected' : '' }}>{{ __('app.options.out') }}</option>
			</select>
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.date') }} <span class="text-danger">*</span></label>
			@if(isset($comunicacion->date))
                 @php $separarFecha =  explode('-', $comunicacion->date); @endphp
                 @php $fechaNormal =  $separarFecha[2].'/'.$separarFecha[1].'/'.$separarFecha[0]; @endphp
                <input type="text" name="date" value="{{ old('date', $fechaNormal) }}" class="form-control pickadate-comunicacion" required>
            @else
				<input type="text" name="date" value="{{ old('date', (isset($comunicacion) ? $comunicacion->date : '')) }}" class="form-control pickadate-comunicacion" required>
			@endif
			<label id="date-error" class="validation-error-label" for="date"></label>
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.office_number') }} <span class="text-danger">*</span></label>
			<input type="text" name="office_number" value="{{ old('office_number', (isset($comunicacion) ? $comunicacion->office_number : '')) }}" class="form-control" required>
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label>{{ __('app.fields.from') }} <span class="text-danger">*</span></label>
			<input type="text" name="from" value="{{ old('from', (isset($comunicacion) ? $comunicacion->from : '')) }}" class="form-control" required>
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.to') }} <span class="text-danger">*</span></label>
			<input type="text" name="to" value="{{ old('to', (isset($comunicacion) ? $comunicacion->to : '')) }}" class="form-control" required>
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.subject') }} <span class="text-danger">*</span></label>
			<input type="text" name="subject" value="{{ old('subject', (isset($comunicacion) ? $comunicacion->subject : '')) }}" class="form-control" required>
		</div>
	</div>
</div>