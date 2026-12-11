<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Verif Crispy Bubble / Paraf Qc</span></h4>

        <div class="card">
            <h5 class="card-header">Paraf Qc</h5>
            <div class="card-body">
                <form action="<?= base_url('ver_crispy_bubble/update_paraf_qc') ?>" method="post">
                    <input type="hidden" name="uuid" value="<?= $data->uuid ?>" />
                    <div class="row">
                        <!-- Single supervisor input for all records -->
                        <div class="form-group">
                            <div class="mb-3">
                                <label for="paraf_qc" class="form-label">Paraf Qc</label>
                                <select class="form-select" id="paraf_qc" name="paraf_qc">
                                    <option value="">Pilih Paraf Qc</option>
                                    <option value="✔" <?= $data->paraf_qc == '✔' ? 'selected' : '' ?>>✔ (Sudah Paraf)</option>
                                    <option value="✘" <?= $data->paraf_qc == '✘' ? 'selected' : '' ?>>✘ (Belum Paraf)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="<?= base_url('ver_crispy_bubble_spv') ?>" class="btn btn-danger">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
