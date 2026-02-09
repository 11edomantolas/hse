<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #000;
        }

        .header {
            width: 100%;
            border-bottom: 2px solid #000;
            margin-bottom: 10px;
        }

        .header table {
            width: 100%;
            border: none;
        }

        .header td {
            border: none;
            vertical-align: middle;
        }

        .logo {
            width: 70px;
        }

        .company-name {
            font-size: 14px;
            font-weight: bold;
        }

        .company-info {
            font-size: 9px;
        }

        .doc-info {
            margin: 10px 0;
            font-size: 9px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        table.data th,
        table.data td {
            border: 1px solid #444;
            padding: 6px;
        }

        table.data th {
            background-color: #eaeaea;
            font-weight: bold;
            text-align: center;
        }

        table.data td {
            vertical-align: top;
        }

        .text-left {
            text-align: left;
        }

        .text-center {
            text-align: center;
        }

        .footer {
            position: fixed;
            bottom: -20px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8px;
            color: #555;
        }

        .page-number:before {
            content: counter(page);
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="header">
        <table>
            <tr>
                <td width="15%">
                    <img src="<?= base_url('assets/img/logo.png'); ?>" class="logo">
                </td>
                <td width="85%">
                    <div class="company-name">PT Krakatau Argo Logistics</div>
                    <div class="company-info">
                        Sistem Pengajuan Alat Pelindung Diri (APD)<br>
                        Departemen HSE
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- DOCUMENT INFO -->
    <div class="doc-info">
        <table width="100%" style="border:none;">
            <tr>
                <td width="60%" style="border:none;">
                    <strong>Laporan</strong> : Riwayat Pengajuan APD<br>
                    <strong>Periode</strong> : Januari <?= date('Y'); ?>
                </td>
                <td width="40%" style="border:none; text-align:right;">
                    <strong>Tanggal Cetak</strong> : <?= date('d-m-Y H:i'); ?><br>
                    <strong>Dibuat oleh</strong> : <?= $this->session->userdata('nama'); ?>
                </td>
            </tr>
        </table>
    </div>

    <!-- TABLE -->
    <table class="data">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Nama</th>
                <th width="15%">Departemen</th>
                <th width="10%">Jenis</th>
                <th width="10%">Tanggal</th>
                <th width="45%">Daftar APD</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            foreach ($rows as $r): ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td><?= $r->nama; ?></td>
                    <td><?= $r->departemen; ?></td>
                    <td class="text-center"><?= ucfirst($r->jenis_permintaan); ?></td>
                    <td class="text-center"><?= date('d-m-Y', strtotime($r->created_at)); ?></td>
                    <td class="text-left"><?= $r->daftar_apd; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- FOOTER -->
    <div class="footer">
        Dokumen ini dihasilkan secara otomatis oleh Sistem Pengajuan APD |
        Halaman <span class="page-number"></span>
    </div>

</body>

</html>