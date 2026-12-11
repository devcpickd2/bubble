<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Pemeriksaan Kekuatan Magnet Trap /</span> Edit
        </h4>
        <div class="card">
            <h5 class="card-header">Edit Data Pemeriksaan Kekuatan Magnet Trap</h5>
            <div class="card-body">
                <form method="POST" action="<?= site_url('pem_magnet/update'); ?>" enctype="multipart/form-data">
                    <input type="hidden" name="uuid" value="<?= $data->uuid ?>">

                    <div class="row">
                        <!-- Kolom Kiri -->
                        <div class="col-md-12">

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Tanggal</label>
                                <input type="date" name="tanggal" class="form-control"
                                    value="<?= isset($data->tanggal) ? $data->tanggal : ''; ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Nama Alat</label>
                                <input type="text" name="nama_alat" class="form-control"
                                    value="<?= isset($data->nama_alat) ? $data->nama_alat : ''; ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Gauss</label>
                                <input type="text" name="gauss" class="form-control"
                                    value="<?= isset($data->gauss) ? $data->gauss : ''; ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Keterangan</label>
                                <textarea name="keterangan"
                                    class="form-control"><?= isset($data->keterangan) ? $data->keterangan : ''; ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Catatan</label>
                                <textarea name="catatan"
                                    class="form-control"><?= isset($data->catatan) ? $data->catatan : ''; ?></textarea>
                            </div>


                        </div>
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Update</button>
                        <a href="<?= base_url('pem_magnet') ?>" class="btn btn-danger"><i class="bx bx-x"></i>
                            Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        let inputs = document.querySelectorAll("input");
        let selects = document.querySelectorAll("select");

        // Update preview when input values change
        inputs.forEach(input => {
            input.addEventListener("input", function () {
                let targetId = "preview_" + input.name;
                let targetElement = document.getElementById(targetId);
                if (targetElement) {
                    targetElement.innerText = input.value;
                }
            });
        });

        // Update preview when select options change
        selects.forEach(select => {
            select.addEventListener("change", function () {
                let targetId = "preview_" + select.name;
                let targetElement = document.getElementById(targetId);
                if (targetElement) {
                    targetElement.innerText = select.options[select.selectedIndex].text;
                }
            });
        });
    });
</script>