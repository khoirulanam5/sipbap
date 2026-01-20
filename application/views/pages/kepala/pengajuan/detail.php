<div class="container-fluid">
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h3 class="h3 mb-0 text-gray-800"><i class="fas fa-book"></i> <?= $title ?></h3>
	</div>
	<?= $this->session->flashdata('message') ?>
	<div class="card">
	  <h5 class="card-header"><?= $title ?></h5>
	  <div class="card-body">
	  	<?php foreach ($pengajuan as $val) : ?>
	  	<div class="row">
	    <div class="col-md-12">
	    	<table class="table">
	    		<tr>
	    			<td>Nama Petani</td>
	    			<td><strong>: <?= $val->nama ?></strong></td>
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
	    			<td>Jumlah Unit</td>
	    			<td><strong>: <?= $val->jumlah_alat ?></strong></td>
	    		</tr>
	    		<tr>
	    			<td>Tanggal Pengajuan</td>
	    			<td><strong>: <?= doFormalDate($val->tgl_pengajuan) ?></strong></td>
	    		</tr>
	    		<tr>
					<td>KTP</td>
					<td><strong>:
						<?= tampilkanBerkas($val->ktp, 'KTP') ?>
					</strong></td>
				</tr>

				<tr>
					<td>Kartu Keluarga (KK)</td>
					<td><strong>:
						<?= tampilkanBerkas($val->kk, 'KK') ?>
					</strong></td>
				</tr>

				<tr>
					<td>Surat Permohonan</td>
					<td><strong>:
						<?= tampilkanBerkas($val->surat_permohonan, 'Surat Permohonan') ?>
					</strong></td>
				</tr>
	    		<tr>
                    <td>Status</td>
                    <td><strong>:
						<?php if ($val->status == 1): ?>
							<span>Menunggu Verifikasi Admin</span>
						<?php elseif ($val->status == 2): ?>
							<span>Menunggu Verifikasi Kepala</span>
						<?php elseif ($val->status == 3): ?>
							<span>Pengajuan Terverifikasi</span>
						<?php else: ?>
							<span>Pengajuan Ditolak</span>
						<?php endif; ?>
					</strong></td>
                </tr>
	    	</table>
			<div align="left">
				<a class="btn btn-sm btn-secondary" href="<?= base_url('kepala/pengajuan') ?>">Kembali</a>
                <?php if($val->status == '2'): ?>
                    <a href="<?= site_url('kepala/pengajuan/verifikasi/' . $val->id_pengajuan); ?>" class="btn btn-success btn-sm verifikasi">
                        <i class="fa fa-check me-2"></i> Verifikasi
                    </a>
                    <a href="<?= site_url('kepala/pengajuan/tolak/' . $val->id_pengajuan); ?>" class="btn btn-danger btn-sm tolak">
                        <i class="fa fa-times me-2"></i> Tolak
                    </a>
				<?php elseif($val->status == '3'): ?>
					<a href="<?= site_url('kepala/pengajuan/print/' . $val->id_pengajuan); ?>" class="btn btn-success btn-sm" target="_blank">
                        <i class="fa fa-print me-2"></i> Print
                    </a>
                <?php endif; ?>
			</div>
	    </div>
	  	</div>
		<?php endforeach; ?>
	  </div>
	</div>
</div>