<div class="container-fluid">

    <div class="card shadow-sm">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">Edit Data APD</h6>
        </div>

        <div class="card-body">

            <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>
            <?= form_open('apd/edit/' . $apd['id']); ?>

            <div class="form-group">
                <label>Nama APD</label>
                <input type="text" name="nama_apd" class="form-control" value="<?= $apd['nama_apd']; ?>" required
                    onkeyup="capitalizeEachWord(this)">
            </div>

            <div class="text-right">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save"></i> Update
                </button>
                <a href="<?= site_url('apd'); ?>" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

            <?= form_close(); ?>

        </div>
    </div>

</div>

<script>
    function capitalizeEachWord(input) {
        let words = input.value.toLowerCase().split(' ');
        for (let i = 0; i < words.length; i++) {
            if (words[i].length > 0) {
                words[i] = words[i][0].toUpperCase() + words[i].substr(1);
            }
        }
        input.value = words.join(' ');
    }
</script>