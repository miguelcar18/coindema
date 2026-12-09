<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label class="control-label">Producto</label>
			<select name="producto" class="form-control">
				<option value="" {{ (string) old('producto') === '' ? 'selected' : '' }}>Seleccione</option>
				<option value="equipos" {{ (string) old('producto') === 'equipos' ? 'selected' : '' }}>Equipo</option>
				<option value="herramientas" {{ (string) old('producto') === 'herramientas' ? 'selected' : '' }}>Herramientas</option>
				<option value="maquinarias" {{ (string) old('producto') === 'maquinarias' ? 'selected' : '' }}>Maquinarias</option>
				<option value="materiales" {{ (string) old('producto') === 'materiales' ? 'selected' : '' }}>Materiales</option>
			</select>
		</div>
		<div class="col-md-4">
			<label class="control-label">Modelo</label>
			<input type="text" name="modelo" value="{{ old('modelo') }}" class="form-control" placeholder="Modelo">
		</div>
		<div class="col-md-4">
			<label class="control-label">Marca</label>
			<input type="text" name="marca" value="{{ old('marca') }}" class="form-control" placeholder="Marca">
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label class="control-label">Cantidad</label>
			<input type="number" name="cantidad" value="{{ old('cantidad') }}" id="cantidad" class="form-control" placeholder="0.00" step="any" min="1">
		</div>
		<div class="col-md-4">
			<label class="control-label">Serial</label>
			<input type="text" name="serial" value="{{ old('serial') }}" class="form-control" placeholder="Serial">
		</div>
		<div class="col-md-4">
			<label class="control-label">Departamento</label>
			<select name="departamento" id="departamento" class="form-control">
				@foreach($departamentos as $key => $label)
					<option value="{{ $key }}" {{ (string) old('departamento') === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
				@endforeach
			</select>
		</div>
	</div>
</div>