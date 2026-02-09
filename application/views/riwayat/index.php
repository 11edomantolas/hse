<!-- <?= $this->session->flashdata('pesan'); ?> -->

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 fw-semibold text-dark">
                <i class="fa-solid fa-helmet-safety me-2 text-primary"></i>
                History Pengajuan APD
            </h5>
            <small class="text-muted">Riwayat pengajuan alat pelindung diri karyawan</small>
        </div>
    </div>

    <div class="card-body bg-light">

        <!-- ================= FILTER ================= -->
        <div class="row mb-4">
            <div class="col-md-4">
                <label class="fw-semibold">Filter Tanggal</label>
                <input type="date" id="filterTanggal" class="form-control">
            </div>

            <div class="col-md-4">
                <label class="fw-semibold">Filter Nama</label>
                <input type="text" id="filterNama" class="form-control" placeholder="Nama Pemohon">
            </div>

            <div class="col-md-4 d-flex align-items-end">
                <button id="resetFilter" class="btn btn-secondary w-100">
                    <i class="fa fa-undo me-1"></i> Reset Filter
                </button>
            </div>
        </div>

        <div class="mb-3 text-end">
            <button id="exportExcel" class="btn btn-success btn-sm">
                <i class="fa fa-file-excel"></i> Export Excel
            </button>
            <button id="exportPdf" class="btn btn-danger btn-sm">
                <i class="fa fa-file-pdf"></i> Export PDF
            </button>
        </div>

        <!-- ================= TABLE ================= -->
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="apdTable">
                <thead class="text-center bg-light border-bottom">
                    <tr class="text-uppercase small text-muted">
                        <th>No</th>
                        <th>Nama</th>
                        <th>Departemen</th>
                        <th>Jenis</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>


                <tbody>
                    <?php if (!empty($history)):
                        $no = 1;
                        foreach ($history as $row): ?>
                            <tr class="row-click" data-bs-toggle="modal" data-bs-target="#detail<?= $row->id_pengajuan; ?>"
                                style="cursor:pointer;">
                                <td class="text-center"><?= $no++; ?></td>
                                <td><?= $row->nama; ?></td>
                                <td><?= $row->departemen; ?></td>
                                <td><?= ucfirst($row->jenis_permintaan); ?></td>
                                <td><?= date('d-m-Y', strtotime($row->created_at)); ?></td>

                                <td class="text-center">
                                    <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#detail<?= $row->id_pengajuan; ?>">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach;
                    else: ?>
                    <?php endif; ?>
                </tbody>
            </table>
            <?php foreach ($history as $row): ?>
                <div class="modal fade" id="detail<?= $row->id_pengajuan; ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content rounded-4 border-0">

                            <div class="modal-header bg-light border-bottom">
                                <h6 class="modal-title fw-semibold">Detail Pengajuan APD</h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body bg-light">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <p><strong>Nama:</strong>
                                            <?= $row->nama; ?>
                                        </p>
                                        <p><strong>Departemen:</strong>
                                            <?= $row->departemen; ?>
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Jenis Permintaan:</strong>
                                            <?= $row->jenis_permintaan; ?>
                                        </p>
                                        <p><strong>Tanggal:</strong>
                                            <?= date('d-m-Y H:i', strtotime($row->created_at)); ?>
                                        </p>
                                    </div>
                                </div>

                                <table class="table table-bordered">
                                    <thead class="table-light text-center">
                                        <tr>
                                            <th>No</th>
                                            <th>Nama APD</th>
                                            <th>Jumlah</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $detail = $this->Pengajuan_model
                                            ->get_detail_by_pengajuan($row->id_pengajuan);

                                        if (!empty($detail)):
                                            $n = 1;
                                            foreach ($detail as $d): ?>
                                                <tr>
                                                    <td class="text-center">
                                                        <?= $n++; ?>
                                                    </td>
                                                    <td>
                                                        <?= $d->nama_apd; ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <?= $d->jumlah; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach;
                                        else: ?>
                                            <tr>
                                                <td colspan="3" class="text-center text-muted">
                                                    Tidak ada data APD
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                    Tutup
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>


<!-- ===== Styling Modern & Responsif ===== -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap4.min.css">

<style>
    .table thead th {
        background-color: #007bff;
        color: #fff;
        font-weight: 700;
        text-align: center;
    }

    .table tbody tr:hover {
        background-color: #f0f8ff;
    }

    tr[data-bs-toggle]:hover {
        background-color: #eaf4ff;
    }

    .card-body label,
    .dataTables_filter label,
    .dataTables_info {
        font-weight: 600;
        color: #212529;
    }
</style>

<!-- ===== JS Plugins ===== -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<!-- ===== DataTables Init + Filter ===== -->
<script>
    $(function () {
        const table = $('#apdTable').DataTable({
            pageLength: 10,
            order: [[4, 'desc']]
        });

        $.fn.dataTable.ext.search.push(function (_, data) {
            const tgl = $('#filterTanggal').val();
            const nama = $('#filterNama').val().toLowerCase();

            if (tgl) {
                const p = tgl.split('-');
                if (data[4] !== `${p[2]}-${p[1]}-${p[0]}`) return false;
            }

            if (nama && !data[1].toLowerCase().includes(nama)) return false;

            return true;
        });

        $('#filterTanggal, #filterNama').on('keyup change', () => table.draw());
        $('#resetFilter').click(() => {
            $('#filterTanggal, #filterNama').val('');
            table.draw();
        });

        $('#exportPdf').click(() => location.href = "<?= base_url('pengajuan/export_pdf') ?>");
        $('#exportExcel').click(() => location.href = "<?= base_url('pengajuan/export_excel') ?>");
    });
</script>