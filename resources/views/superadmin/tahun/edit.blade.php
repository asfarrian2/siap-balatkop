<input type="hidden" name="id" value="{{ Crypt::encrypt($tahun->id_tahun) }}">
    <div class="form-group">
		<label for="recipient-name" class="control-label mb-10">Nama tahun :</label>
		<input type="text" value="{{ $tahun->tahun}}" class="form-control" name="nama" >
	</div>
    <div class="form-group">
		<label for="recipient-name" class="control-label mb-10">Status :</label>
		<select class="form-control" name="status">
			<option value="1" {{ $tahun->status == '1' ? 'selected' : '' }}>Aktif</option>
			<option value="2" {{ $tahun->status == '2' ? 'selected' : '' }}>Nonaktif</option>
		</select>
	</div>
