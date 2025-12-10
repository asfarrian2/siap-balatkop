<input type="hidden" name="id" value="{{ Crypt::encrypt($diklat->id_diklat) }}">
    <div class="form-group">
		<label for="recipient-name" class="control-label mb-10">Judul Diklat :</label>
		<input type="text" value="{{ $diklat->nama}}" class="form-control" name="nama" >
	</div>
    <div class="form-group">
		<label for="recipient-name" class="control-label mb-10">Tanggal Mulai :</label>
		<input type="date" value="{{ $diklat->tgl_mulai}}" class="form-control" name="tgl_mulai" >
	</div>
    <div class="form-group">
		<label for="recipient-name" class="control-label mb-10">Tanggal Akhir :</label>
		<input type="date" value="{{ $diklat->tgl_akhir}}" class="form-control" name="tgl_akhir" >
	</div>
    <div class="form-group">
		<label for="recipient-name" class="control-label mb-10">Penyelenggara / Seksi :</label>
		<select class="form-control" name="id_seksi" required>
            <option value="">- Pilih Penyelenggara -</option>
            @foreach ($seksi as $d)
                <option {{ $diklat->id_seksi == $d->id_seksi ? 'selected' : '' }} value="{{ $d->id_seksi }}">{{ $d->seksi }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
		<label for="recipient-name" class="control-label mb-10">Tahun Anggaran :</label>
		<select class="form-control" name="id_tahun" required>
            <option value="">- Tahun Anggaran -</option>
            @foreach ($tahun as $d)
                <option {{ $diklat->id_tahun == $d->id_tahun ? 'selected' : '' }} value="{{ $d->id_tahun }}">{{ $d->tahun }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
		<label for="recipient-name" class="control-label mb-10">Status :</label>
		<select class="form-control" name="status">
            <option value="">- Pilih Status -</option>
            <option value="1" {{ $diklat->status == '1' ? 'selected' : '' }}>Batal</option>
			<option value="0" {{ $diklat->status == '0' ? 'selected' : '' }}>Terjadwal</option>
            <option value="2" {{ $diklat->status == '2' ? 'selected' : '' }}>Sedang Berlangsung</option>
			<option value="3" {{ $diklat->status == '3' ? 'selected' : '' }}>Selesai</option>
		</select>
	</div>
