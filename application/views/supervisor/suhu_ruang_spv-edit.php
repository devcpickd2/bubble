<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Suhu Ruang Supervisor /</span></h4>

        <div class="card">
            <h5 class="card-header">Supervisor Approval</h5>
            <div class="card-body">
                <form action="<?= base_url('suhu_ruang_spv/update') ?>" method="post">
                    <input type="hidden" name="uuid" value="<?= $data->uuid ?>" />
                    <div class="row">
                        <!-- Single supervisor input for all records -->
                        <div class="form-group">
                            <div class="mb-3">
                                <label for="supervisor" class="form-label">Supervisor</label>
                                <select class="form-select" id="supervisor" name="supervisor">
                                    <option value="">Supervisor</option>
                                    <option value="Yonada Khairunnisa" <?= $data->supervisor == 'Yonada Khairunnisa' ? 'selected' : '' ?>>Yonada Khairunnisa</option>
                                    <option value="Bagus Suryono" <?= $data->supervisor == 'Bagus Suryono' ? 'selected' : '' ?>>Bagus Suryono</option>
                                </select>

                                <label for="paraf_supervisor" class="form-label">Paraf Supervisor</label>
                                <select class="form-select" id="paraf_supervisor" name="paraf_supervisor">
                                    <option value="">Pilih Paraf Produksi</option>
                                    <option value="✔" <?= $data->paraf_supervisor == '✔' ? 'selected' : '' ?>>✔ (Sudah Paraf)</option>
                                    <option value="✘" <?= $data->paraf_supervisor == '✘' ? 'selected' : '' ?>>✘ (Belum Paraf)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="<?= base_url('suhu_ruang_spv') ?>" class="btn btn-danger">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
