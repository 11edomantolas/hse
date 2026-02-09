<?php
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=payment_ujo.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>

<table border="1">
    <!-- Judul laporan -->
    <tr>
        <th colspan="5" style="font-size:16pt; font-weight:bold; text-align:center;">
            Laporan Payment UJO
        </th>
    </tr>
    <!-- Tanggal / keterangan tambahan -->
    <tr>
        <td colspan="5" style="text-align:center; font-style:italic;">
            Periode: <?= date('d-m-Y'); ?>
        </td>
    </tr>
    <!-- Header tabel -->
    <tr>
        <th>No</th>
        <th>Nama Bank</th>
        <th>No Rekening</th>
        <th>UJO</th>
        <th>Driver</th>
    </tr>


    <?php $no = 1; ?>
    <?php foreach ($rows as $r): ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $r->nama_bank; ?></td>
            <td<?= $r->nomor_rekening; ?></td>
                <td><?= number_format($r->ujo, 0, ',', '.'); ?></td>
                <td><?= $r->driver; ?></td>
        </tr>
    <?php endforeach; ?>
</table>