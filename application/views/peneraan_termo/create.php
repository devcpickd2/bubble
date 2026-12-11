<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card app-card">
            <div class="app-card-header">
                <h5 class="app-title">TAMBAH PENERAAN THERMOMETER</h5>
                <div class="app-actions">
                    <a href="<?= base_url('peneraan_termo') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="app-card-body">
                <form class="app-form" action="<?= base_url('peneraan_termo/tambah') ?>" method="post">
                    <div class="app-form-grid">
                        <div class="app-form-group">
                            <label for="tanggal">Tanggal</label>
                            <input type="date" id="tanggal" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="pukul">Pukul</label>
                            <input type="time" id="pukul" name="pukul" class="form-control" value="<?= date('H:i') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="kode_termometer_area">Kode Termometer</label>
                            <input type="text" id="kode_termometer_area" name="kode_termometer_area" class="form-control" placeholder="Contoh: QC Bubble Crumbs/001">
                        </div>

                        <div class="app-form-group">
                            <label for="area">Area</label>
                            <input type="text" id="area" name="area" class="form-control" placeholder="Contoh: Bubble Crumbs" required>
                        </div>

                        <div class="app-form-group">
                            <label for="hasil_tera">Hasil Tera</label>
                            <input type="text" id="hasil_tera" name="hasil_tera" class="form-control" placeholder="Contoh: 0.1" required>
                        </div>

                        <div class="app-form-group">
                            <label for="tindakan_perbaikan">Tindakan Perbaikan</label>
                            <input type="text" id="tindakan_perbaikan" name="tindakan_perbaikan" class="form-control" placeholder="Isi tanda - jika tidak ada">
                        </div>
                    </div>

                    <div class="app-form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Simpan
                        </button>
                        <a href="<?= base_url('peneraan_termo') ?>" class="btn btn-secondary">
                            <i class="bx bx-x"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>