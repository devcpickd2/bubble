<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card app-card">
            <div class="app-card-header">
                <h5 class="app-title">EDIT DATA DEPARTEMEN</h5>
                <div class="app-actions">
                    <a href="<?= base_url('departemen') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="app-card-body">
                <form class="app-form"
                action="<?= base_url('departemen/edit/' . $departemen->uuid) ?>"
                method="post">

                <input type="hidden" name="uuid" value="<?= html_escape($departemen->uuid) ?>">

                <div class="app-form-grid">
                    <div class="app-form-group">
                        <label for="departemen">Nama Departemen</label>
                        <input type="text" id="departemen" name="departemen" class="form-control" value="<?= html_escape($departemen->departemen) ?>" required>
                    </div>
                </div>

                <div class="app-form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save"></i> Update
                    </button>
                    <a href="<?= base_url('departemen') ?>" class="btn btn-secondary">
                        <i class="bx bx-x"></i> Batal
                    </a>
                </div>

            </form>
        </div>
    </div>

</div>
</div>
