<input type="hidden" name="id" value="{{ Crypt::encrypt($seksi->id_seksi) }}">
    <div class="form-group">
		<label for="recipient-name" class="control-label mb-10">Nama Seksi :</label>
		<input type="text" value="{{ $seksi->seksi}}" class="form-control" name="nama" >
	</div>
    <div class="form-group">
		<label for="recipient-name" class="control-label mb-10">Status :</label>
		<select class="form-control" name="status">
			<option value="1" {{ $seksi->status == '1' ? 'selected' : '' }}>Aktif</option>
			<option value="2" {{ $seksi->status == '2' ? 'selected' : '' }}>Nonaktif</option>
		</select>
	</div>
