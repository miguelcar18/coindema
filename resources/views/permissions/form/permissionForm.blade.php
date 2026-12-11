<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label>{{ __('app.fields.id_card') }} <span class="text-danger">*</span></label>
			<input type="text" name="id_card" value="{{ old('id_card', (isset($permission) ? $permission->id_card : '')) }}" class="form-control" required>
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.full_name') }} <span class="text-danger">*</span></label>
			<input type="text" name="name" value="{{ old('name', (isset($permission) ? $permission->name : '')) }}" class="form-control" required>
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.position') }} <span class="text-danger">*</span></label>
			<input type="text" name="position" value="{{ old('position', (isset($permission) ? $permission->position : '')) }}" class="form-control" required>
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label>{{ __('app.fields.staff_type') }} <span class="text-danger">*</span></label>
			<input type="text" name="staff_type" value="{{ old('staff_type', (isset($permission) ? $permission->staff_type : '')) }}" class="form-control" required>
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.assigned_to') }} <span class="text-danger">*</span></label>
			<input type="text" name="assigned_to" value="{{ old('assigned_to', (isset($permission) ? $permission->assigned_to : '')) }}" class="form-control" required>
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.permission_type') }} <span class="text-danger">*</span></label>
			<select name="permission_type" class="form-control" required>
				<option value="" {{ (string) old('permission_type', (isset($permission) ? $permission->permission_type : '')) === '' ? 'selected' : '' }}>{{ __('app.common.select') }}</option>
				<option value="Remunerado" {{ (string) old('permission_type', (isset($permission) ? $permission->permission_type : '')) === 'Remunerado' ? 'selected' : '' }}>{{ __('app.options.paid') }}</option>
				<option value="No Remunerado" {{ (string) old('permission_type', (isset($permission) ? $permission->permission_type : '')) === 'No Remunerado' ? 'selected' : '' }}>{{ __('app.options.unpaid') }}</option>
			</select>
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label>{{ __('app.fields.duration') }} <span class="text-danger">*</span></label>
			<input type="text" name="duration" value="{{ old('duration', (isset($permission) ? $permission->duration : '')) }}" class="form-control" required>
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.since') }} <span class="text-danger">*</span></label>
			@if(isset($permission->since))
                 @php $separarDesde =  explode('-', $permission->since); @endphp
                 @php $fechaDesde =  $separarDesde[2].'/'.$separarDesde[1].'/'.$separarDesde[0]; @endphp
                <input type="text" name="since" value="{{ old('since', $fechaDesde) }}" class="form-control pickadate-comunicacion" required>
            @else
				<input type="text" name="since" value="{{ old('since', (isset($permission) ? $permission->since : '')) }}" class="form-control pickadate-comunicacion" required>
			@endif
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.until') }} <span class="text-danger">*</span></label>
			@if(isset($permission->until))
                 @php $separarHasta =  explode('-', $permission->until); @endphp
                 @php $fechaHasta =  $separarHasta[2].'/'.$separarHasta[1].'/'.$separarHasta[0]; @endphp
                <input type="text" name="until" value="{{ old('until', $fechaHasta) }}" class="form-control pickadate-comunicacion" required>
            @else
				<input type="text" name="until" value="{{ old('until', (isset($permission) ? $permission->until : '')) }}" class="form-control pickadate-comunicacion" required>
			@endif
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label>{{ __('app.fields.substitute') }}</label>
			<div class="checkbox-switch">
				<input type="checkbox" name="substitute" value="1" class="switch" data-on-color="success" data-off-color="danger" data-on-text="{{ __('app.common.yes') }}" data-off-text="{{ __('app.common.no') }}" {{ old('substitute', (isset($permission) ? $permission->substitute : false)) ? 'checked' : '' }}>
			</div>
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.status') }}</label>
			<div class="checkbox-switch">
				<input type="checkbox" name="approval" value="1" class="switch" data-on-color="success" data-off-color="danger" data-on-text="{{ __('app.status.approved') }}" data-off-text="{{ __('app.status.rejected') }}" {{ old('approval', (isset($permission) ? $permission->approval : false)) ? 'checked' : '' }}>
			</div>
		</div>
	</div>
</div>