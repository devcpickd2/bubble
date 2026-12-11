<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <!--<h4 class="fw-bold py-3 mb-4">Verifikasi Proses Produksi (Crispy Bubble)</h4>-->

        <div class="card">
            <h5 class="card-header">Approval Verifikasi Proses Produksi (Crispy Bubble)</h5>
            <div class="card-body">
                <form action="<?= base_url('ver_crispy_bubble_spv/update') ?>" method="post">
                    <input type="hidden" name="uuid" value="<?= $data->uuid ?>" />
                  <div class="row">
                        <!-- Kolom Kiri -->
                        <div class="col-md-12">

                            <div class="mb-3">
                                <label for="supervisor" class="form-label">Supervisor</label>
                                <select class="form-select" id="supervisor" name="supervisor">
                                    <option value="Yonada Khairunnisa" <?= isset($data->supervisor) && $data->supervisor == 'Yonada Khairunnisa' ? 'selected' : ''; ?>>Yonada Khairunnisa
                                    </option>
                                </select>
                            </div>


                            <div class="mb-3">
                                <label for="paraf_supervisor" class="form-label">Paraf Supervisor</label>
                                <select class="form-select" id="paraf_supervisor" name="paraf_supervisor">
                                    <option value="✔" <?= isset($data->paraf_supervisor) && $data->paraf_supervisor == '✔' ? 'selected' : ''; ?>>✔ (Sudah Paraf)</option>
                                    <option value="✘" <?= isset($data->paraf_supervisor) && $data->paraf_supervisor == '✘' ? 'selected' : ''; ?>>✘ (Belum Paraf)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Update</button>
                        <a href="<?= base_url('ver_crispy_bubble_spv') ?>" class="btn btn-danger"><i class="bx bx-x"></i>
                        Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
