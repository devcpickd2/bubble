<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Suhu Ruangan /</span></h4>

        <div class="card">
            <h5 class="card-header">Supervisor Approval</h5>
            <div class="card-body">
                <form action="<?= base_url('ver_crispy_bubble_spv/update/' . $date) ?>" method="post">
                    <div class="row">
                        <!-- Single supervisor input for all records -->
                        <div class="form-group">
                            <label for="supervisor">Supervisor for All Records:</label>
                            <select name="supervisor" class="form-control" required>
                                <option value="Yonada Khairunnisa" <?= (isset($suhu_ruangan[0]->supervisor) && $suhu_ruangan[0]->supervisor == 'Yonada Khairunnisa') ? 'selected' : '' ?>>Yonada Khairunnisa</option>
                                <option value="Bagus Suryono" <?= (isset($sanitasi[0]->supervisor) && $sanitasi[0]->supervisor == 'Bagus Suryono') ? 'selected' : '' ?>>Bagus Suryono</option>
                            </select>

                            <label for="paraf_spv">Paraf SPV for All Records:</label>
                            <select name="paraf_spv" class="form-control" required>
                                <option value="✔" <?= (isset($suhu_ruangan[0]->paraf_spv) && $suhu_ruangan[0]->paraf_spv == '✔') ? 'selected' : '' ?>>✔ (Sudah Paraf)</option>
                                <option value="✘" <?= (isset($suhu_ruangan[0]->paraf_spv) && $suhu_ruangan[0]->paraf_spv == '✘') ? 'selected' : '' ?>>✘ (Belum Paraf)</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="<?= base_url('suhu_ruangan') ?>" class="btn btn-danger">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
