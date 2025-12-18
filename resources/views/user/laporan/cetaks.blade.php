<!DOCTYPE html>
<html>
<head>
    <title>Siap-Balatkop Kalsel</title>
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/profile/Default Picture Profile.png') }}">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" >
    <style>
            body {
        height: auto;
    }

        #title {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            font-weight: bold;
        }

        .ttd {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 12px;

        }

        .tabelkolom {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        .tabelkolom tr th {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            border: 1px solid #131212;
            padding: 8px;
            font-size: 11px;
            background-color:rgb(165, 219, 255);
        }

        .tabelkolom tr td {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            border: 1px solid #131212;
            padding: 5px;
            font-size: 10px;
        }

        .foto {
            width: 40px;
            height: 30px;

        }
    </style>

</head>
<body>
<br>
<table style="width: 100%">
        <tr>
            <td style="text-align: center;" colspan="10">
                <span id="title">
                      LAPORAN JADWAL DIKLAT<br> BALAI PELATIHAN KOPERASI & USAHA KECIL PROV. KALSEL<br> TAHUN ANGGARAN {{ $tahun->tahun }}
                </span>
            </td>
        </tr>
</table>
<br>
<table class="ttd" style="width: 100%">
        <tr>
            <td>
                <span>
                      {{ $seksi->seksi }}
                </span>
            </td>
        </tr>
</table>

    @php
        $totalTarget = 0;
    @endphp
    <table class="tabelkolom" style="width: 100%; margin: auto;">
        <thead>
            <tr>
                <th style="color: black; text-align: center;">NO</th>
                <th style="color: black; text-align: center;">NAMA DIKLAT</th>
                <th style="color: black; text-align: center;">TANGGAL</th>
                <th style="color: black; text-align: center;">STATUS</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($diklat as $d)
            <tr>
                <td style="color: black; text-align:center;">{{ $loop->iteration }}</td>
                <td style="color: black;">{{ $d->nama }}</td>
                <td style="color: black; text-align: center;">{{ date('d-m-Y', strtotime($d->tgl_mulai)) }} - {{ date('d-m-Y', strtotime($d->tgl_akhir)) }}</td>
                @if ($d->status == 3)
				<td style="text-align:center;"><span>Selesai</span></td>
                @elseif($d->status == 2)
				<td style="text-align:center;"><span>Sedang Berlangsung</span></td>
                @elseif($d->status == 1)
				<td style="text-align:center;"><span>Batal</span></td>
                @else
                <td style="text-align:center;"><span>Terjadwal</span></td>
                @endif
            @endforeach
        </tbody>
    </table>
    <table width="100%" class="ttd" style="margin-top:100px;">
            <tr>
                <td style="text-align: center; width: 300px;" colspan="3"></td>
                <?php
                    function tgl_indo($tanggal){
                    	$bulan = array (
		            1 =>   'Januari',
		            'Februari',
		            'Maret',
		            'April',
		            'Mei',
		            'Juni',
		            'Juli',
		            'Agustus',
		            'September',
		            'Oktober',
		            'November',
		            'Desember'
	            );
	            $pecahkan = explode('-', $tanggal);

	            // variabel pecahkan 0 = tanggal
	            // variabel pecahkan 1 = bulan
	            // variabel pecahkan 2 = tahun

	        return $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];
            } ?>
            <td style="text-align: center">Banjarbaru, <?php echo tgl_indo(date('Y-m-d')); ?></td>
            </tr>
            <tr>
                <td style="text-align: center;" colspan="3"></td>

                <td style="text-align: center">Mengetahui,</td>
            </tr>
            <tr>
                <td style="text-align: center;" colspan="3"></td>

                <td style="text-align: center;"><b>
                KEPALA BALAI PELATIHAN KOPERASI<br> DAN USAHA KECIL PROVINSI KALIMANTAN SELATAN
            </b></td>

            </tr>
            <tr>
                <td style="text-align: center; vertical-align:bottom" colspan="3" height="100px"></td>
                <td style="text-align: center; vertical-align:bottom" colspan="3">
                <b><u>YULIANSYAH, S. Sos, M.M.</b></u><br>
                <span>NIP. 19741015 201001 1 001<span>
                </td>
            </tr>
        </table>
</body>
</html>
