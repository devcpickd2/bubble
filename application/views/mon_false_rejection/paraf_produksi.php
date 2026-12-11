<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">monitoring false rejection / Paraf Produksi</span></h4>

        <div class="card">
            <h5 class="card-header">Paraf Produksi</h5>
            <div class="card-body">
                <form action="<?= base_url('mon_false_rejection_produksi/update_paraf_produksi') ?>" method="post">
                    <input type="hidden" name="uuid" value="<?= $data->uuid ?>" />
                    <div class="row">
                        <!-- Single supervisor input for all records -->
                        <div class="form-group">
                            <div class="mb-3">
                                <label for="paraf_produksi" class="form-label">Paraf Produksi</label>
                                <select class="form-select" id="paraf_produksi" name="paraf_produksi">
                                    <option value="">Pilih Paraf Produksi</option>
                                    <option value="✔" <?= $data->paraf_produksi == '✔' ? 'selected' : '' ?>>✔ (Sudah Paraf)</option>
                                    <option value="✘" <?= $data->paraf_produksi == '✘' ? 'selected' : '' ?>>✘ (Belum Paraf)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="<?= base_url('mon_false_rejection_produksi') ?>" class="btn btn-danger">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
