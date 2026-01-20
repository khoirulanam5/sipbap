<div class="container-fluid">
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h3 class="h3 mb-0 text-gray-800"><i class="fas fa-book"></i> <?= $title ?></h3>
	</div>
	<?= $this->session->flashdata('message') ?>
	<div class="card">
	  <h5 class="card-header"><?= $title ?></h5>
	  <div class="card-body">
	  	<?php foreach ($penerima as $val) : ?>
	  	<div class="row">
	    <div class="col-md-12">
	    	<table class="table">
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
			<div align="left">
				<a class="btn btn-sm btn-secondary" href="<?= base_url('petani/penerima') ?>">Kembali</a>
				<a href="<?= site_url('petani/penerima/print/' . $val->id_penerima); ?>" class="btn btn-success btn-sm" target="_blank">
                    <i class="fa fa-print me-2"></i> Print
                </a>
			</div>
	    </div>
	  	</div>
		<?php endforeach; ?>
	  </div>
	</div>
</div>