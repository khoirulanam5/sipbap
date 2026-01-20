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
							<th class="text-center">Nama</th>
              <th class="text-center">Username</th>
              <th class="text-center">Jabatan</th>
							<th class="text-center">AKSI</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						foreach ($user as $val) : ?>
							<tr class = "text-center">
								<td class="text-center"><?= $no++ ?></td>
								<td><?= $val->nama ?></td>
                <td><?= $val->username ?></td>
                <td><?= $val->role ?></td>
                <td>
                  <div class="btn-group">
                    <button type="button" class="btn btn-sm btn-primary" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Aksi
                    </button>
                    <div class="dropdown-menu">
                        <button class="dropdown-item" data-toggle="modal" data-target="#edit<?= $val->id_user ?>"><i class="fas fa-edit"></i> Edit</button>
                          <a class="dropdown-item text-danger hapus" href="<?= base_url('admin/user/delete/' . $val->id_user) ?>"><i class="fas fa-trash"></i> Hapus</a>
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

<div class="modal fade" id="add" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Tambah</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        	<span area-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="<?= base_url('admin/user/add') ?>" method="post" enctype="multipart/form-data">
        	<div class="form-group">
        		<label>Nama</label>
        		<input type="text" name="nama" class="form-control" required>
                <?= form_error('nama', '<div class="text-danger small ml-3">', '</div>') ?>
        	</div>
            <div class="form-group">
        		<label>Username</label>
        		<input type="text" name="username" class="form-control" required>
                <?= form_error('username', '<div class="text-danger small ml-3">', '</div>') ?>
        	</div>
            <div class="form-group">
        		<label>Password</label>
        		<input type="password" name="password" class="form-control" required>
                <?= form_error('password', '<div class="text-danger small ml-3">', '</div>') ?>
        	</div>
            <div class="form-group">
                <label>Jabatan</label>
                <select name="role" class="form-control" required>
                    <option value="">-- Pilih Jabatan --</option>
                    <option value="Kepala Dinas">Kepala Dinas</option>
                    <option value="Admin Dinas">Admin Dinas</option>
                </select>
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

<?php foreach ($user as $val): ?>
<div class="modal fade" id="edit<?= $val->id_user ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        	<span area-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="<?= base_url('admin/user/edit/' . $val->id_user) ?>" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" value="<?= $val->nama ?>" required>
                    <?= form_error('nama', '<div class="text-danger small ml-3">', '</div>') ?>
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" value="<?= $val->username ?>" required>
                    <?= form_error('username', '<div class="text-danger small ml-3">', '</div>') ?>
                </div>
                <div class="form-group">
                    <label>
                        Password <small class="text-muted">(kosongkan jika tidak diubah)</small>
                    </label>
                    <input type="password" name="password" class="form-control">
                    <?= form_error('password', '<div class="text-danger small ml-3">', '</div>') ?>
                </div>
                <div class="form-group">
                    <label>Jabatan</label>
                    <select name="role" class="form-control" required>
                        <option value="">-- Pilih Jabatan --</option>
                        <option value="Kepala Dinas" <?= ($val->role == 'Kepala Dinas') ? 'selected' : '' ?>>Kepala Dinas</option>
                        <option value="Admin Dinas" <?= ($val->role == 'Admin Dinas') ? 'selected' : '' ?>>Admin Dinas</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
                <button type="submit" class="btn btn-success">Ubah</button>
            </div>
        </form>
    </div>
  </div>
</div>
<?php endforeach; ?>