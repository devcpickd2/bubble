<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <!--<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Pem Pengayakan /</span> Tambah</h4>-->
        <div class="card">
            <h5 class="card-header">PEMERIKSAAN PENGEMASAN</h5>
            <div class="card-body">
                <form action="<?= base_url('pem_pengemasan/tambah') ?>" method="post" enctype="multipart/form-data">

                    <div class="row">
                        <!-- Kolom Kiri -->
                        <div class="col-md-12">
                            <?php
                            $now   = date('H:i');
                            $shift = '';
                            if ($now >= '07:00' && $now <= '14:59') {
                                $shift = '1';
                            } elseif ($now >= '15:00' && $now <= '22:59') {
                                $shift = '2';
                            } else {
                                $shift = '3';
                            }
                            ?>
                            
                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Tanggal</label>
                                <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Shift</label>
                                <select name="shift" class="form-control" required>
                                    <option value="1" <?= $shift == '1' ? 'selected' : '' ?>>Shift 1</option>
                                    <option value="2" <?= $shift == '2' ? 'selected' : '' ?>>Shift 2</option>
                                    <option value="3" <?= $shift == '3' ? 'selected' : '' ?>>Shift 3</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Pukul</label>
                                <input type="time" name="pukul" class="form-control" value="<?= $now ; ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Nama Produk</label>
                                <input type="text" name="nama_produk" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Kode Produksi</label>
                                <input type="text" name="kode_produksi_exp_date" class="form-control" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Exp Date</label>
                                <input type="date" name="exp_date" class="form-control" value="<?= date('Y-m-d'); ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Kadar Air (%)</label>
                                <input type="text" name="kadar_air" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Kondisi Produk</label>
                                <input type="text" name="kondisi_produk" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Kondisi Seal Kemasan</label>
                                <input type="text" name="kondisi_seal_kemasan" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Berat Kotor per Pack (gram)</label>
                                <input type="text" name="berat_kotor_per_pack" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Berat Kotor per Carton (Kg)</label>
                                <input type="text" name="berat_kotor_per_carton" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Labelisasi Karton Box</label>
                                <input type="text" name="labelisasi_karton_box" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Kondisi Seal Karton Box</label>
                                <input type="text" name="kondisi_seal_karton_box" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Keterangan</label>
                                <input type="text" name="keterangan" class="form-control">
                            </div>

                        </div>
                    </div>


                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Simpan</button>
                        <a href="<?= base_url('pem_pengemasan') ?>" class="btn btn-danger"><i class="bx bx-x"></i>
                            Batal</a>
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