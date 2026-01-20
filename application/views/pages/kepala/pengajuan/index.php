<div class="container-fluid">
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h3 class="h3 mb-0 text-gray-800"><b><?= $title?></b></h3>
	</div>
	<?= $this->session->flashdata('message') ?>
	<div class="card shadow">
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-striped table-bordered" id="dataTable">
					<thead>
						<tr>
							<th class="text-center">No.</th>
							<th class="text-center">Nama Alat</th>
							<th class="text-center">Jenis Alat</th>
							<th class="text-center">Spesifikasi</th>
							<th class="text-center">Jumlah Unit</th>
							<th class="text-center">Tanggal Pengajuan</th>
							<th class="text-center">Status Pengajuan</th>
							<th class="text-center">AKSI</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						foreach ($pengajuan as $val) : ?>
							<tr class = "text-center">
								<td class="text-center"><?= $no++ ?></td>
								<td><?= $val->nama_alat ?></td>
								<td><?= $val->jenis_alat ?></td>
								<td><?= $val->spesifikasi ?></td>
								<td><?= $val->jumlah_alat ?></td>
								<td><?= doFormalDate($val->tgl_pengajuan) ?></td>
								<td>
									<?php if ($val->status == 1): ?>
										<span>Menunggu Verifikasi Admin</span>
									<?php elseif ($val->status == 2): ?>
										<span>Menunggu Verifikasi Kepala</span>
									<?php elseif ($val->status == 3): ?>
										<span>Pengajuan Terverifikasi</span>
									<?php else: ?>
										<span>Pengajuan Ditolak</span>
									<?php endif; ?>
								</td>
								<td>
								<div class="btn-group">
									<button type="button" class="btn btn-sm btn-primary" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
									Aksi
									</button>
									<div class="dropdown-menu">
										<a class="dropdown-item text-primary" href="<?= base_url('kepala/pengajuan/detail/' . $val->id_pengajuan) ?>"><i class="fas fa-eye"></i> Detail</a>
									</div>
								</div>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>