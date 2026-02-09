<head>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;700&display=swap" rel="stylesheet">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SB Admin Illustration Card</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.4.13/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .card-img-top {
            width: 220px;
            height: auto;
            margin: 20px;
            display: block;
        }

        .card-body {
            text-align: center;
        }

        .image-container {
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>
<!-- New row for welcome message card -->
<div class="row justify-content-center">
    <div class="col-12 col-md-9 mb-4">
        <div class="card border-bottom-info shadow h-100 py-2">
            <div class="card-body">
                <div class="text-center">
                    <img src="<?= base_url('assets/img/KAL.png') ?>" alt="Logo Perusahaan"
                        style="max-width: 30%; height: auto; margin-bottom: 10px;">
                    <h4 class="text-gray-800"
                        style="margin-top: 10px; font-size: 1.25rem; font-family: 'Poppins', sans-serif;">
                        Selamat Datang di Aplikasi UJO Online PT Krakatau Argo Logistics
                    </h4>
                </div>
            </div>
        </div>
    </div>
</div>

<hr>

<?php if (is_admin() || is_super_admin() || is_tl() || is_gm()): ?>

    <div class="row justify-content-center">

        <div class="col-md-3 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-warning text-uppercase">
                            Total APD
                        </div>
                        <div class="h5 font-weight-bold">
                            <?= $total_apd; ?>
                        </div>
                    </div>
                    <i class="fas fa-file-alt fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>


        <div class="col-md-3 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-info text-uppercase">
                            Total User
                        </div>
                        <div class="h5 font-weight-bold">

                        </div>
                    </div>
                    <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-primary text-uppercase">
                            Total Request APD
                        </div>
                        <div class="h5 font-weight-bold">
                            <?= $total_request; ?>
                        </div>
                    </div>
                    <i class="fas fa-database fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>

    </div>
<?php endif; ?>