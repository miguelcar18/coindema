<div class="form-group">
	<div class="row">
		<div class="col-md-3">
			<label>Unidad</label>
			<input type="text" name="unidad" value="{{ old('unidad') }}" class="form-control" placeholder="Unidad">
		</div>
		<div class="col-md-3">
			<label>Marca</label>
			<input type="text" name="marca" value="{{ old('marca') }}" class="form-control" placeholder="Marca">
		</div>
		<div class="col-md-3">
			<label>Modelo</label>
			<input type="text" name="modelo" value="{{ old('modelo') }}" class="form-control" placeholder="Modelo">
		</div>
		<div class="col-md-3">
			<label>Placa</label>
			<input type="text" name="placa" value="{{ old('placa') }}" class="form-control" placeholder="Placa">
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-3">
			<label>Serial</label>
			<input type="text" name="serial" value="{{ old('serial') }}" class="form-control" placeholder="Serial">
		</div>
		<div class="col-md-3">
			<label>Carrocería</label>
			<input type="text" name="carroceria" value="{{ old('carroceria') }}" class="form-control" placeholder="Carroceria">
		</div>
		<div class="col-md-3">
			<label>Serial del motor</label>
			<input type="text" name="serial_motor" value="{{ old('serial_motor') }}" class="form-control" placeholder="Serial del motor">
		</div>
		<div class="col-md-3">
			<label>Color</label>
			<input type="text" name="color" value="{{ old('color') }}" class="form-control" placeholder="Color">
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-6">
			<label>Departamento</label>
			<select name="departamento" id="departamento" class="form-control">
				@foreach($departamentos as $key => $label)
					<option value="{{ $key }}" {{ (string) old('departamento') === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
				@endforeach
			</select>
		</div>
		<div class="col-md-6">
			<label>Estado</label>
			<textarea name="estado" class="form-control" rows="5">{{ old('estado') }}</textarea>
		</div>
	</div>
</div>