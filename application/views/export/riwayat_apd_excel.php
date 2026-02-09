<?php
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=riwayat_pengajuan_apd.xls");
?>

<table border="1" cellpadding="5">
    <thead style="background:#f2f2f2;font-weight:bold">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Departemen</th>
            <th>Jenis Permintaan</th>
            <th>Tanggal</th>
            <th>Nama APD</th>
            <th>Jumlah</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        foreach ($rows as $r): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $r->nama; ?></td>
                <td><?= $r->departemen; ?></td>
                <td><?= ucfirst($r->jenis_permintaan); ?></td>
                <td><?= date('d-m-Y H:i', strtotime($r->created_at)); ?></td>
                <td><?= $r->nama_apd ?? '-'; ?></td>
                <td><?= $r->jumlah ?? '-'; ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>