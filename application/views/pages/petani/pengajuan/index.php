<div class="container-fluid">
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h3 class="h3 mb-0 text-gray-800"><b><?= $title?></b></h3>
	</div>
	<button class="btn btn-sm btn-primary mb-3" data-toggle="modal" data-target="#add"><i class="fas fa-plus fa-sm"></i> Tambah</button>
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
                    <a class="dropdown-item text-primary" href="<?= base_url('petani/pengajuan/detail/' . $val->id_pengajuan) ?>"><i class="fas fa-eye"></i> Detail</a>
                      <?php if($val->status == 1): ?>
                        <button class="dropdown-item" data-toggle="modal" data-target="#edit<?= $val->id_pengajuan ?>"><i class="fas fa-edit"></i> Edit</button>
                        <a class="dropdown-item text-danger hapus" href="<?= base_url('petani/pengajuan/delete/' . $val->id_pengajuan) ?>"><i class="fas fa-trash"></i> Hapus</a>
                      <?php endif; ?>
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

<div class="modal fade" id="add" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Ajukan Bantuan Alat Pertanian</h5>
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>
      <form action="<?= base_url('petani/pengajuan/add') ?>" method="post" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Nama Alat <small class="text-danger">*</small></label>
                <select name="id_stock_alat" class="form-control" required>
                  <option value="">-- Pilih Alat --</option>
                    <?php foreach($stockAlat as $val): ?>
                      <option value="<?= $val->id_stock_alat ?>"><?= $val->nama_alat ?> | Stock (<?= $val->stock ?>)</option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="form-group col-md-6">
              <label>Upload KTP <small class="text-danger">*</small></label>
              <input type="file" class="form-control" name="ktp" accept=".pdf,.jpg,.jpeg,.png" required>
              <small class="text-muted">Format: PDF / JPG / PNG (Max 2MB)</small>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Upload KK <small class="text-danger">*</small></label>
              <input type="file" class="form-control" name="kk" accept=".pdf,.jpg,.jpeg,.png" required>
              <small class="text-muted">Format: PDF / JPG / PNG (Max 2MB)</small>
            </div>
            <div class="form-group col-md-6">
              <label>Upload Surat Permohonan <small class="text-danger">*</small></label>
              <input type="file" class="form-control" name="surat_permohonan" accept=".pdf,.jpg,.jpeg,.png" required>
              <small class="text-muted">Format: PDF / JPG / PNG (Max 2MB)</small>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Jumlah Alat <small class="text-danger">*</small></label>
              <input type="number" name="jumlah_alat" class="form-control" required>
            </div>
            <div class="form-group col-md-6">
              <label>Tanggal Pengajuan <small class="text-danger">*</small></label>
              <input type="date" name="tgl_pengajuan" class="form-control" required>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-success">Ajukan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php foreach ($pengajuan as $val): ?>
<div class="modal fade" id="edit<?= $val->id_pengajuan ?>" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Edit Pengajuan Bantuan Alat Pertanian</h5>
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>

      <form action="<?= base_url('petani/pengajuan/edit/' . $val->id_pengajuan) ?>"
            method="post"
            enctype="multipart/form-data">

        <div class="modal-body">

          <!-- BARIS 1 -->
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Nama Alat <small class="text-danger">*</small></label>
              <select name="id_stock_alat" class="form-control" required>
                <option value="">-- Pilih Alat --</option>
                <?php foreach ($stockAlat as $alat): ?>
                  <option value="<?= $alat->id_stock_alat ?>"
                    <?= ($alat->id_stock_alat == $val->id_stock_alat) ? 'selected' : '' ?>>
                    <?= $alat->nama_alat ?> (Stok: <?= $alat->stock ?>)
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="form-group col-md-6">
              <label>Jumlah Alat <small class="text-danger">*</small></label>
              <input type="number"
                     name="jumlah_alat"
                     class="form-control"
                     value="<?= $val->jumlah_alat ?>"
                     required>
            </div>
          </div>

          <!-- BARIS 2 -->
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Tanggal Pengajuan <small class="text-danger">*</small></label>
              <input type="date"
                     name="tgl_pengajuan"
                     class="form-control"
                     value="<?= $val->tgl_pengajuan ?>"
                     required>
            </div>

            <div class="form-group col-md-6">
              <label>Upload KTP</label>
              <input type="file" name="ktp" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
              <small class="text-muted">Kosongkan jika tidak diubah</small>
            </div>
          </div>

          <!-- BARIS 3 -->
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Upload KK</label>
              <input type="file" name="kk" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
              <small class="text-muted">Kosongkan jika tidak diubah</small>
            </div>

            <div class="form-group col-md-6">
              <label>Upload Surat Permohonan</label>
              <input type="file" name="surat_permohonan" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
              <small class="text-muted">Kosongkan jika tidak diubah</small>
            </div>
          </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-primary">Ubah</button>
        </div>

      </form>

    </div>
  </div>
</div>
<?php endforeach; ?>
