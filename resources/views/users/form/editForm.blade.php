<div class="form-group">
	<div class="row">
		<div class="col-md-4">
			<label>{{ __('app.fields.profile_image') }}</label>
            <input type="file" name="file" class="file-styled" accept="image/jpg,image/png,image/jpeg,image/gif">
            <span class="help-block">{{ __('app.messages.file_formats') }}</span>
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.username') }} <span class="text-danger">*</span></label>
			<input type="text" name="username" value="{{ old('username', (isset($user) ? $user->username : '')) }}" class="form-control" placeholder="{{ __('app.fields.username') }}" required>
		</div>
		<div class="col-md-4">
			<label>{{ __('app.fields.user_role') }} <span class="text-danger">*</span></label>
			<select name="rol" class="form-control" required>
				<option value="" {{ (string) old('rol', (isset($user) ? $user->rol : '')) === '' ? 'selected' : '' }}>{{ __('app.common.select') }}</option>
				<option value="1" {{ (string) old('rol', (isset($user) ? $user->rol : '')) === '1' ? 'selected' : '' }}>{{ __('app.common.administrator') }}</option>
				<option value="0" {{ (string) old('rol', (isset($user) ? $user->rol : '')) === '0' ? 'selected' : '' }}>{{ __('app.common.user') }}</option>
			</select>
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-6">
			<label>{{ __('app.fields.full_name') }} <span class="text-danger">*</span></label>
			<input type="text" name="name" value="{{ old('name', (isset($user) ? $user->name : '')) }}" class="form-control" placeholder="{{ __('app.fields.full_name') }}" required>
		</div>
		<div class="col-md-6">
			<label>{{ __('app.fields.email') }} <span class="text-danger">*</span></label>
			<input type="email" name="email" value="{{ old('email', (isset($user) ? $user->email : '')) }}" class="form-control" placeholder="{{ __('app.fields.email') }}" required>
		</div>
	</div>
</div>
<div class="form-group">
	<div class="row">
		<div class="col-md-12">
			<label>{{ __('app.fields.details') }}</label>
			<textarea name="details" class="form-control" rows="5">{{ old('details', (isset($user) ? $user->details : '')) }}</textarea>
		</div>
	</div>
</div>