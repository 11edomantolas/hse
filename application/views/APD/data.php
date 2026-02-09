<div class="container-fluid">

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Data APD</h6>
            <a href="<?= site_url('apd/add') ?>" class="btn btn-sm btn-primary">
                <i class="fas fa-plus"></i> Tambah APD
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama APD</th>
                            <th width="20%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($apd as $b): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $b['nama_apd'] ?></td>
                                <td class="text-center">
                                    <a href="<?= site_url('apd/edit/' . $b['id']) ?>" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?= site_url('apd/hapus/' . $b['id']) ?>" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (empty($apd)): ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted">
                                    Data APD belum tersedia
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>