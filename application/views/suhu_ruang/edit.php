<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Suhu Ruang /</span> Edit</h4>
        <div class="card">
            <h5 class="card-header">Edit Data Suhu Ruang</h5>
            <div class="card-body">
                <form method="POST" action="<?= site_url('suhu_ruang/update'); ?>" enctype="multipart/form-data">
                    <input type="hidden" name="uuid" value="<?= $data->uuid ?>">

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Date</label>
                        <input type="date" name="date" class="form-control" value="<?= $data->date ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Shift</label>
                        <input type="text" name="shift" class="form-control" value="<?= $data->shift ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Kondisi</label>
                        <textarea name="kondisi" class="form-control" rows="3"><?= $data->kondisi ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Problem</label>
                        <textarea name="problem" class="form-control" rows="3"><?= $data->problem ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Tindakan Koreksi</label>
                        <textarea name="tindakan_koreksi" class="form-control"
                            rows="3"><?= $data->tindakan_koreksi ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Verifikasi Koreksi</label>
                        <textarea name="verifikasi_koreksi" class="form-control"
                            rows="3"><?= $data->verifikasi_koreksi ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Produksi</label>
                        <input type="text" name="produksi" class="form-control" value="<?= $data->produksi ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Paraf Produksi</label>
                        <input type="text" name="paraf_produksi" class="form-control"
                            value="<?= $data->paraf_produksi ?>">
                    </div>

                    <div readonly class="mb-3">
                        <label class="form-label font-weight-bold">QC</label>
                        <input type="text" name="nama" class="form-control"
                            value="<?= $data->nama ?>">
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="<?= base_url('suhu_ruang') ?>" class="btn btn-danger">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>