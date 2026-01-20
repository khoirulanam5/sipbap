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
							<th class="text-center">NIK</th>
							<th class="text-center">Nama</th>
							<th class="text-center">Alamat</th>
							<th class="text-center">No. Telp</th>
              <th class="text-center">Username</th>
							<th class="text-center">AKSI</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						foreach ($petani as $val) : ?>
							<tr class = "text-center">
								<td class="text-center"><?= $no++ ?></td>
								<td><?= $val->nik ?></td>
								<td><?= $val->nama ?></td>
								<td><?= $val->alamat ?></td>
                <td><?= $val->no_telp ?></td>
                <td><?= $val->username ?></td>
                <td>
                  <div class="btn-group">
                    <button type="button" class="btn btn-sm btn-primary" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      Aksi
                    </button>
                    <div class="dropdown-menu">
                        <button class="dropdown-item" data-toggle="modal" data-target="#edit<?= $val->id_user ?>"><i class="fas fa-edit"></i> Edit</button>
                          <a class="dropdown-item text-danger hapus" href="<?= base_url('admin/petani/delete/' . $val->id_user) ?>"><i class="fas fa-trash"></i> Hapus</a>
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
        <h5 class="modal-title">Tambah</h5>
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>
      <form action="<?= base_url('admin/petani/add') ?>" method="post">
        <div class="modal-body">
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Nama Lengkap</label>
              <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="form-group col-md-6">
              <label>NIK</label>
              <input type="number" name="nik" class="form-control" required>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Username</label>
              <input type="text" name="username" class="form-control" required>
            </div>
            <div class="form-group col-md-6">
              <label>Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Tanggal Lahir</label>
              <input type="date" name="tgl_lahir" class="form-control" required>
            </div>
            <div class="form-group col-md-6">
              <label>No HP</label>
              <input type="number" name="no_telp" class="form-control" required>
            </div>
          </div>
          <div class="form-group">
            <label>Alamat Lengkap</label>
            <textarea name="alamat" class="form-control" rows="2" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-success">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php foreach ($petani as $val): ?>
<div class="modal fade" id="edit<?= $val->id_user ?>" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit</h5>
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>
      <form action="<?= base_url('admin/petani/edit/' . $val->id_user) ?>" method="post">
        <div class="modal-body">
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Nama Lengkap</label>
              <input type="text" name="nama" value="<?= $val->nama ?>" class="form-control" required>
            </div>
            <div class="form-group col-md-6">
              <label>NIK</label>
              <input type="number" name="nik" value="<?= $val->nik ?>" class="form-control" required>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Username</label>
              <input type="text" name="username" value="<?= $val->username ?>" class="form-control" required>
            </div>
            <div class="form-group col-md-6">
              <label>Password <small>(kosongkan jika tidak diubah)</small></label>
              <input type="password" name="password" class="form-control">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Tanggal Lahir</label>
              <input type="date" name="tgl_lahir" value="<?= $val->tgl_lahir ?>" class="form-control" required>
            </div>
            <div class="form-group col-md-6">
              <label>No HP</label>
              <input type="number" name="no_telp" value="<?= $val->no_telp ?>" class="form-control" required>
            </div>
          </div>
          <div class="form-group">
            <label>Alamat Lengkap</label>
            <textarea name="alamat" class="form-control" required><?= $val->alamat ?></textarea>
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
