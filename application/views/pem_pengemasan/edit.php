<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <!--<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Pem pengemasan /</span> Edit</h4>-->
        <div class="card">
            <h5 class="card-header">UPDATE PEMERIKSAAN PENGEMASAN</h5>
            <div class="card-body">
                <form method="POST" action="<?= site_url('pem_pengemasan/update'); ?>" enctype="multipart/form-data">
                    <input type="hidden" name="uuid" value="<?= $data->uuid ?>">

                    <div class="row">
                        <!-- Kolom Kiri -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Tanggal</label>
                                <input type="date" name="tanggal" class="form-control"
                                    value="<?= isset($data->tanggal) ? $data->tanggal : ''; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Shift</label>
                                <input type="text" name="shift" class="form-control"
                                    value="<?= isset($data->shift) ? $data->shift : ''; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Pukul</label>
                                <input type="time" name="pukul" class="form-control"
                                    value="<?= isset($data->pukul) ? $data->pukul : ''; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Nama Produk</label>
                                <input type="text" name="nama_produk" class="form-control"
                                    value="<?= isset($data->nama_produk) ? $data->nama_produk : ''; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Kode Produksi</label>
                                <input type="text" name="kode_produksi_exp_date" class="form-control"
                                    value="<?= isset($data->kode_produksi_exp_date) ? $data->kode_produksi_exp_date : ''; ?>"
                                    required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Expired Date</label>
                                <input type="date" name="exp_date" class="form-control"
                                    value="<?= isset($data->exp_date) ? $data->exp_date : ''; ?>"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Kadar Air (%)</label>
                                <input type="text" name="kadar_air" class="form-control"
                                    value="<?= isset($data->kadar_air) ? $data->kadar_air : ''; ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Kondisi Produk</label>
                                <input type="text" name="kondisi_produk" class="form-control"
                                    value="<?= isset($data->kondisi_produk) ? $data->kondisi_produk : ''; ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Kondisi Seal Kemasan</label>
                                <input type="text" name="kondisi_seal_kemasan" class="form-control"
                                    value="<?= isset($data->kondisi_seal_kemasan) ? $data->kondisi_seal_kemasan : ''; ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Berat Kotor per Pack (gram)</label>
                                <input type="text" name="berat_kotor_per_pack" class="form-control"
                                    value="<?= isset($data->berat_kotor_per_pack) ? $data->berat_kotor_per_pack : ''; ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Berat Kotor per Carton (Kg)</label>
                                <input type="text" name="berat_kotor_per_carton" class="form-control"
                                    value="<?= isset($data->berat_kotor_per_carton) ? $data->berat_kotor_per_carton : ''; ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Labelisasi Karton Box</label>
                                <input type="text" name="labelisasi_karton_box" class="form-control"
                                    value="<?= isset($data->labelisasi_karton_box) ? $data->labelisasi_karton_box : ''; ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Kondisi Seal Karton Box</label>
                                <input type="text" name="kondisi_seal_karton_box" class="form-control"
                                    value="<?= isset($data->kondisi_seal_karton_box) ? $data->kondisi_seal_karton_box : ''; ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Keterangan</label>
                                <input type="text" name="keterangan" class="form-control"
                                    value="<?= isset($data->keterangan) ? $data->keterangan : ''; ?>">
                            </div>
                          

                        </div>
                    </div>

                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Update</button>
                        <a href="<?= base_url('pem_pengemasan') ?>" class="btn btn-danger"><i class="bx bx-x"></i>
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