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
                                            <button class="dropdown-item" data-toggle="modal" data-target="#edit<?= $val->id_penerima ?>"><i class="fas fa-edit"></i> Edit</button>
                                            <a class="dropdown-item text-danger hapus" href="<?= base_url('admin/penerima/delete/' . $val->id_penerima) ?>"><i class="fas fa-trash"></i> Hapus</a>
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
        <h5 class="modal-title">Tambah Penerima Bantuan</h5>
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>
      <form action="<?= base_url('admin/penerima/add') ?>" method="post" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Daftar Penerima <small class="text-danger">*</small></label>
                <select name="id_verifikasi" class="form-control" required>
                  <option value="">-- List Penerima --</option>
                    <?php foreach($verifikasi as $val): ?>
                      <option value="<?= $val->id_verifikasi ?>"><?= $val->nama ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="form-group col-md-6">
              <label>Nomor SK <small class="text-danger">*</small></label>
              <input type="text" class="form-control" name="no_sk" required>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Tanggal Ditetapkan <small class="text-danger">*</small></label>
              <input type="date" class="form-control" name="tgl_ditetapkan" required>
            </div>
            <div class="form-group col-md-6">
                <label>Status <small class="text-danger">*</small></label>
                <select name="status_penerima" class="form-control" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="Ditetapkan">Ditetapkan</option>
                    <option value="Disalurkan">Disalurkan</option>
                    <option value="Dibatalkan">Dibatalkan</option>
                </select>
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

<?php foreach ($penerima as $val): ?>
<div class="modal fade" id="edit<?= $val->id_penerima ?>" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Penerima Bantuan</h5>
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>
      <form action="<?= base_url('admin/penerima/edit/' . $val->id_penerima) ?>" method="post" enctype="multipart/form-data">
        <div class="modal-body">

          <!-- BARIS 1 -->
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Daftar Penerima <small class="text-danger">*</small></label>
              <select name="id_verifikasi" class="form-control" required>
                <option value="">-- List Penerima --</option>
                <?php foreach ($verifikasi as $v): ?>
                  <option value="<?= $v->id_verifikasi ?>"
                    <?= ($v->id_verifikasi == $val->id_stock_alat) ? 'selected' : '' ?>><?= $v->nama ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group col-md-6">
              <label>Nomor SK <small class="text-danger">*</small></label>
              <input type="text" name="no_sk" class="form-control" value="<?= $val->no_sk ?>" required>
            </div>
          </div>

          <!-- BARIS 2 -->
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Tanggal Ditetapkan <small class="text-danger">*</small></label>
              <input type="date" name="tgl_ditetapkan" class="form-control" value="<?= $val->tgl_ditetapkan ?>" required>
            </div>
            <div class="form-group col-md-6">
                <label>Status Penerima <small class="text-danger">*</small></label>
                <select name="status_penerima" class="form-control" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="Ditetapkan" <?= ($val->status_penerima == 'Ditetapkan') ? 'selected' : '' ?>>
                        Ditetapkan
                    </option>
                    <option value="Disalurkan" <?= ($val->status_penerima == 'Disalurkan') ? 'selected' : '' ?>>
                        Disalurkan
                    </option>
                    <option value="Dibatalkan" <?= ($val->status_penerima == 'Dibatalkan') ? 'selected' : '' ?>>
                        Dibatalkan
                    </option>
                </select>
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
