<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dokumen Persetujuan Pengajuan Bantuan</title>
<link rel="stylesheet" href="<?= base_url('assets/bootstrap.min.css') ?>">

<style>
    body {
        margin: 15mm;
        font-family: Arial, sans-serif;
        background: #f4f4f4;
    }

    .card-container {
        background: white;
        padding: 25px;
        border-radius: 10px;
        border: 1px solid #ccc;
    }

    /* HEADER FLEX */
    .header-flex {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 15px;
    }

    .header-flex img {
        height: 110px;
    }

    .header-text {
        flex: 1;
    }

    .header-text .title {
        font-size: 20px;
        font-weight: bold;
        margin: 0;
        letter-spacing: 0.7px;
    }

    .header-text .sub-title {
        font-size: 13px;
        color: #555;
        margin-top: 3px;
    }

    .title-jadwal {
        text-align: center;
        font-weight: bold;
        font-size: 15px;
        margin-top: 5px;
    }

    /* TABEL INFORMASI */
    table.info-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        margin-top: 15px;
    }

    table.info-table th,
    table.info-table td {
        border: 1px solid #ccc;
        padding: 8px 10px;
        vertical-align: top;
    }

    table.info-table th {
        width: 35%;
        font-weight: bold;
        background: #f9f9f9;
        text-align: left;       /* RATA KIRI */
        padding: 8px 10px;      /* AGAR RAPI */
    }

    .text-danger {
        color: red;
    }

    /* TTD */
    .ttd-container {
        margin-top: 40px;
        width: 100%;
        display: flex;
        justify-content: flex-end;
    }

    .ttd-box {
        text-align: center;
        width: 260px;
    }

    .ttd-box .jabatan {
        font-weight: bold;
    }

    .ttd-box .nama {
        margin-top: 70px;
        font-weight: bold;
        text-decoration: underline;
    }

    @media print {
        body { background: white; }
        .no-print { display: none; }
    }
</style>
</head>
<body>

<div class="card-container">

    <!-- HEADER FLEX -->
    <div class="header-flex">
        <img src="<?= base_url('assets/img/logo.png') ?>">

        <div class="header-text">
            <div class="title">DINAS PERTANIAN KABUPATEN KUDUS</div>
            <div class="sub-title">
                Alamat: Jl. Perkantoran Mejobo I, Area Sawah, Mlati Lor, Kec. Kota Kudus, Kabupaten Kudus, Jawa Tengah  <br>
                Telp: (0291) 431024 — Email: dinaspertanian@kuduskab.go.id
            </div>
        </div>
    </div>
    
    <hr>
    <div class="title-jadwal">DOKUMEN BARANG BUKTI ALAT BANTUAN TELAH DITERIMA</div>

    <!-- TABEL INFORMASI -->
    <table class="info-table">
        <tr>
	    			<td>Nomor SK</td>
	    			<td><strong>: <?= $val->no_sk ?></strong></td>
	    		</tr>
	    		<tr>
	    			<td>Nama Penerima</td>
	    			<td><strong>: <?= $val->nama_penerima ?></strong></td>
	    		</tr>
	    		<tr>
	    			<td>NIK</td>
	    			<td><strong>: <?= $val->nik ?></strong></td>
	    		</tr>
	    		<tr>
	    			<td>Nomor Telepon</td>
	    			<td><strong>: <?= $val->no_telp ?></strong></td>
	    		</tr>
	    		<tr>
	    			<td>Alamat</td>
	    			<td><strong>: <?= $val->alamat ?></strong></td>
	    		</tr>
	    		<tr>
	    			<td>Nama Alat</td>
	    			<td><strong>: <?= $val->nama_alat ?></strong></td>
	    		</tr>
	    		<tr>
	    			<td>Jenis Alat</td>
	    			<td><strong>: <?= $val->jenis_alat ?></strong></td>
	    		</tr>
	    		<tr>
	    			<td>Spesifikasi</td>
	    			<td><strong>: <?= $val->spesifikasi ?></strong></td>
	    		</tr>
	    		<tr>
	    			<td>Jumlah Alat Diterima</td>
	    			<td><strong>: <?= $val->jumlah_alat ?></strong></td>
	    		</tr>
	    		<tr>
	    			<td>Tanggal Pengajuan</td>
	    			<td><strong>: <?= doFormalDate($val->tgl_pengajuan) ?></strong></td>
	    		</tr>
	    		<tr>
                    <td>Status</td>
                    <td><strong>:
						<?php if ($val->status_penerima == 'Ditetapkan'): ?>
                                    <span>Ditetapkan</span>
                                    <?php elseif ($val->status_penerima == 'Disalurkan'): ?>
                                      <span>Disalurkan</span>
                                      <?php else: ?>
                                        <span>Dibatalkan</span>
                                        <?php endif; ?>
					</strong></td>
                </tr>
                <tr>
	    			<td>Tanggal Penetapan</td>
	    			<td><strong>: <?= doFormalDate($val->tgl_ditetapkan) ?></strong></td>
	    		</tr>
                <tr>
	    			<td>Nama Penetap</td>
	    			<td><strong>: <?= $val->nama_penetap ?></strong></td>
	    		</tr>
    </table>

    <hr>

    <small class="text-danger">
        *Surat ini dapat dicetak guna sebagai barang bukti bahwa barang bantuan telah diterima.
    </small>

    <!-- TEMPAT TTD KEPALA DINAS -->
    <div class="ttd-container">
        <div class="ttd-box">
            <div class="jabatan">Kepala Dinas Pertanian</div>
            <div class="jabatan">Kabupaten Kudus</div>
                
            <br> <!-- Ruang untuk tanda tangan -->

            <div class="nama">
                ( ............................................. )
            </div>
        </div>
    </div>

</div>

<script>
    window.print();
</script>

</body>
</html>
