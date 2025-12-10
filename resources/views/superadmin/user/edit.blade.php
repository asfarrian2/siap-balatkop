<input type="hidden" name="id" value="{{ Crypt::encrypt($user->id_user) }}">
    <div class="form-group">
		<label for="recipient-name" class="control-label mb-10">Username :</label>
		<input type="text" value="{{ $user->username}}" class="form-control" name="username" >
	</div>
    <div class="form-group">
		<label for="recipient-name" class="control-label mb-10">Nama Lengkap :</label>
		<input type="text" value="{{ $user->nama}}" class="form-control" name="nama" >
	</div>
    <div class="form-group">
		<label for="recipient-name" class="control-label mb-10">NIP :</label>
		<input type="text" value="{{ $user->nip}}" class="form-control" name="nip" >
	</div>
    <div class="form-group">
		<label for="recipient-name" class="control-label mb-10">Tanggal Lahir :</label>
		<input type="date" value="{{ $user->tgl_lahir}}" class="form-control" name="tgl_lahir" >
	</div>
        <div class="form-group">
		<label for="recipient-name" class="control-label mb-10">Jabatan :</label>
		<input type="text" value="{{ $user->jabatan}}" class="form-control" name="jabatan" >
	</div>
    <div class="form-group">
		<label for="recipient-name" class="control-label mb-10">Role :</label>
		<select class="form-control" name="role">
			<option value="1" {{ $user->role == '1' ? 'selected' : '' }}>Admin</option>
			<option value="2" {{ $user->role == '2' ? 'selected' : '' }}>User</option>
		</select>
    <div class="form-group">
		<label for="recipient-name" class="control-label mb-10">Status :</label>
		<select class="form-control" name="status">
			<option value="1" {{ $user->status == '1' ? 'selected' : '' }}>Aktif</option>
			<option value="2" {{ $user->status == '2' ? 'selected' : '' }}>Nonaktif</option>
		</select>
	</div>
