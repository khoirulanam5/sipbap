<div class="container-fluid">
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h3 class="h3 mb-0 text-gray-800"><b><?= $title ?></b></h3>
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
                            <th class="text-center">Jenis</th>
                            <th class="text-center">Spesifikasi</th>
                            <th class="text-center">Jumlah</th>
							<th class="text-center">AKSI</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						foreach ($stock_alat as $val) : ?>
							<tr class = "text-center">
								<td class="text-center"><?= $no++ ?></td>
								<td><?= $val->nama_alat ?></td>
                                <td><?= $val->jenis_alat ?></td>
                                <td><?= $val->spesifikasi ?></td>
                                <td><?= $val->stock ?></td>
                                <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-primary" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Aksi
                                    </button>
                                    <div class="dropdown-menu">
                                        <button class="dropdown-item" data-toggle="modal" data-target="#edit<?= $val->id_stock_alat ?>"><i class="fas fa-edit"></i> Edit</button>
                                        <a class="dropdown-item text-danger hapus" href="<?= base_url('admin/stockalat/delete/' . $val->id_stock_alat) ?>"><i class="fas fa-trash"></i> Hapus</a>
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
        <form action="<?= base_url('admin/stockalat/add') ?>" method="post" enctype="multipart/form-data">
        	<div class="form-group">
        		<label>Nama Alat</label>
        		<input type="text" name="nama_alat" class="form-control" required>
                <?= form_error('nama_alat', '<div class="text-danger small ml-3">', '</div>') ?>
        	</div>
        	<div class="form-group">
        		<label>Jenis Alat</label>
        		<input type="text" name="jenis_alat" class="form-control" required>
                <?= form_error('jenis_alat', '<div class="text-danger small ml-3">', '</div>') ?>
        	</div>
            <div class="form-group">
                <label>Spesifikasi</label>
                <textarea name="spesifikasi" class="form-control" required></textarea>
                <?= form_error('spesifikasi', '<div class="text-danger small ml-3">', '</div>') ?>
            </div>
            <div class="form-group">
        		<label>Jumlah Alat</label>
        		<input type="number" name="stock" class="form-control" required>
                <?= form_error('stock', '<div class="text-danger small ml-3">', '</div>') ?>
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

<?php foreach ($stock_alat as $val): ?>
<div class="modal fade" id="edit<?= $val->id_stock_alat ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        	<span area-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="<?= base_url('admin/stockalat/edit/' . $val->id_stock_alat) ?>" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Alat</label>
                    <input type="text" name="nama_alat" class="form-control" value="<?= $val->nama_alat ?>" required>
                    <?= form_error('nama_alat', '<div class="text-danger small ml-3">', '</div>') ?>
                </div>
                <div class="form-group">
                    <label>Jenis Alat</label>
                    <input type="text" name="jenis_alat" class="form-control" value="<?= $val->jenis_alat ?>" required>
                    <?= form_error('jenis_alat', '<div class="text-danger small ml-3">', '</div>') ?>
                </div>
                <div class="form-group">
                    <label>Spesifikasi</label>
                    <textarea name="spesifikasi" class="form-control" required><?= $val->spesifikasi ?></textarea>
                    <?= form_error('spesifikasi', '<div class="text-danger small ml-3">', '</div>') ?>
                </div>
                <div class="form-group">
                    <label>Jumlah Alat</label>
                    <input type="number" name="stock" class="form-control" value="<?= $val->stock ?>" required>
                    <?= form_error('stock', '<div class="text-danger small ml-3">', '</div>') ?>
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