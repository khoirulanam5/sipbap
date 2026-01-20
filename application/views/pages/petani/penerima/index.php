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
							<th class="text-center">Nomor SK</th>
							<th class="text-center">Nama Penerima</th>
							<th class="text-center">Nama Alat</th>
							<th class="text-center">Jenis Alat</th>
							<th class="text-center">Jumlah Unit</th>
							<th class="text-center">Tanggal Ditetapkan</th>
							<th class="text-center">Status Penerima</th>
							<th class="text-center">Nama Penetap</th>
							<th class="text-center">AKSI</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						foreach ($penerima as $val) : ?>
							<tr class = "text-center">
								<td class="text-center"><?= $no++ ?></td>
								<td><?= $val->no_sk ?></td>
								<td><?= $val->nama_penerima ?></td>
								<td><?= $val->nama_alat ?></td>
								<td><?= $val->jenis_alat ?></td>
                                <td><?= $val->jumlah_alat ?></td>
                                <td><?= doFormalDate($val->tgl_ditetapkan) ?></td>
                                <td>
                                  <?php if ($val->status_penerima == 'Ditetapkan'): ?>
                                    <span>Ditetapkan</span>
                                    <?php elseif ($val->status_penerima == 'Disalurkan'): ?>
                                      <span>Disalurkan</span>
                                      <?php else: ?>
                                        <span>Dibatalkan</span>
                                        <?php endif; ?>
                                      </td>
                                      <td><?= $val->nama_penetap ?></td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-primary" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Aksi
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item text-primary" href="<?= base_url('petani/penerima/detail/' . $val->id_penerima) ?>"><i class="fas fa-eye"></i> Detail</a>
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