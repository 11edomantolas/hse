<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Permintaan APD</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="<?= base_url('assets/img/LOGO.png'); ?>" type="image/x-icon">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
        body {
            background-color: #f3f4f6;
        }

        .card-custom {
            max-width: 600px;
            margin: auto;
        }

        .form-card {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .1);
        }

        .form-label {
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 6px;
            display: block;
        }

        .required {
            color: red;
        }

        .form-input {
            width: 100%;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 10px;
            font-size: 14px;
        }

        .radio-simple {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            margin-bottom: 6px;
        }

        .btn-primary-custom {
            background-color: #dc2626;
            border: none;
            color: #ffffff;
        }

        .btn-primary-custom:hover {
            background-color: #b91c1c;
            color: #ffffff;
        }
    </style>
</head>

<body>

    <div class="container py-5">
        <div class="card card-custom">
            <div class="card-body">

                <!-- HEADER -->
                <div class="mb-4">
                    <h4 class="font-weight-bold">Permintaan APD</h4>
                    <p class="text-muted mb-0">
                        Isi form ini untuk mengajukan APD yang dibutuhkan.
                    </p>
                </div>

                <!-- FLASH MESSAGE -->
                <!-- <?= $this->session->flashdata('message'); ?> -->

                <!-- FORM -->
                <?= form_open('pengajuan/store'); ?>

                <!-- Nama -->
                <div class="form-card">
                    <label class="form-label">Nama lengkap <span class="required">*</span></label>
                    <input type="text" name="nama" class="form-input" required>
                </div>

                <!-- Jenis Kelamin -->
                <div class="form-card">
                    <label class="form-label">Jenis Kelamin <span class="required">*</span></label>
                    <select name="jenis_kelamin" class="form-input" required>
                        <option value="" disabled selected>Pilih Jenis Kelamin</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>

                <!-- Departemen -->
                <div class="form-card">
                    <label class="form-label">Departemen <span class="required">*</span></label>
                    <input type="text" name="departemen" class="form-input" required>
                </div>

                <!-- Jenis Permintaan -->
                <div class="form-card">
                    <label class="form-label">Jenis permintaan APD <span class="required">*</span></label>
                    <label class="radio-simple"><input type="radio" name="jenis_permintaan" value="baru" required> APD
                        baru</label>
                    <label class="radio-simple"><input type="radio" name="jenis_permintaan" value="penggantian">
                        Penggantian APD rusak</label>
                    <label class="radio-simple"><input type="radio" name="jenis_permintaan" value="penambahan">
                        Penambahan APD</label>
                </div>

                <!-- APD -->
                <div class="form-card">
                    <label class="form-label">APD yang dibutuhkan <span class="required">*</span></label>

                    <div id="apdList"></div>

                    <button type="button" onclick="addAPD()" class="btn btn-outline-secondary btn-sm mt-2">
                        + Tambah APD
                    </button>
                </div>

                <!-- Keterangan -->
                <div class="form-card">
                    <label class="form-label">Keterangan tambahan</label>
                    <textarea name="description" rows="3" class="form-input"></textarea>
                </div>

                <button type="submit" class="btn btn-primary-custom btn-block py-2">
                    Kirim Permintaan
                </button>

                <?= form_close(); ?>

            </div>
        </div>
    </div>

    <!-- JS -->
    <script>
        let index = 0;

        function addAPD() {
            const apdList = document.getElementById('apdList');
            const row = document.createElement('div');
            row.className = 'row no-gutters mb-2 apd-row';

            row.innerHTML = `
        <div class="col-12 col-md-6 mb-2 pr-md-2">
            <select name="apd[${index}][id_apd]" 
                    class="form-input apd-select" 
                    required 
                    onchange="updateAPDOptions()">
                <option value="">Pilih APD</option>
                <?php foreach ($apd as $b): ?>
                    <option value="<?= $b['id']; ?>">
                        <?= $b['nama_apd']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-6 col-md-3 pr-md-2">
            <input type="number"
                   name="apd[${index}][jumlah]"
                   min="1"
                   class="form-input text-center"
                   placeholder="Qty"
                   required>
        </div>

        <div class="col-6 col-md-3">
            <button type="button"
                    onclick="removeAPD(this)"
                    class="btn btn-danger btn-block">
                Hapus
            </button>
        </div>
        `;

            apdList.appendChild(row);
            index++;
            updateAPDOptions();
        }

        function removeAPD(button) {
            button.closest('.apd-row').remove();
            updateAPDOptions();
        }

        function updateAPDOptions() {
            const selects = document.querySelectorAll('.apd-select');
            const selectedValues = [];

            selects.forEach(select => {
                if (select.value) {
                    selectedValues.push(select.value);
                }
            });

            selects.forEach(select => {
                const currentValue = select.value;
                Array.from(select.options).forEach(option => {
                    if (
                        option.value !== "" &&
                        option.value !== currentValue &&
                        selectedValues.includes(option.value)
                    ) {
                        option.disabled = true;
                    } else {
                        option.disabled = false;
                    }
                });
            });
        }

        // default 1 baris APD
        addAPD();
    </script>


</body>

</html>