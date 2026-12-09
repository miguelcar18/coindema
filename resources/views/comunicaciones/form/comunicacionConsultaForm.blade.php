<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label>Orden</label>
			<select name="orden" class="form-control">
				<option value="" {{ (string) old('orden') === '' ? 'selected' : '' }}>Seleccione</option>
				<option value="coordinacion" {{ (string) old('orden') === 'coordinacion' ? 'selected' : '' }}>Coordinación</option>
				<option value="compras" {{ (string) old('orden') === 'compras' ? 'selected' : '' }}>Compras</option>
				<option value="servicios" {{ (string) old('orden') === 'servicios' ? 'selected' : '' }}>Servicios</option>
				<option value="entrada" {{ (string) old('orden') === 'entrada' ? 'selected' : '' }}>Entrada</option>
				<option value="salida" {{ (string) old('orden') === 'salida' ? 'selected' : '' }}>Salida</option>
			</select>
		</div>
		<div class="col-md-4">
			<label>Fecha</label>
				<input type="text" name="fecha" value="{{ old('fecha') }}" class="form-control pickadate-comunicacion">
		</div>
		<div class="col-md-4">
			<label>Número de oficio</label>
			<input type="text" name="numero_oficio" value="{{ old('numero_oficio') }}" class="form-control">
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label>De</label>
			<input type="text" name="de" value="{{ old('de') }}" class="form-control">
		</div>
		<div class="col-md-4">
			<label>Para</label>
			<input type="text" name="para" value="{{ old('para') }}" class="form-control">
		</div>
		<div class="col-md-4">
			<label>Asunto</label>
			<input type="text" name="asunto" value="{{ old('asunto') }}" class="form-control">
		</div>
	</div>
</div>