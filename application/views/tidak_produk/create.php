<?php
date_default_timezone_set('Asia/Jakarta');
$jam = (int) date('H');
// Shift otomatis: 07:00-14:59 = 1, 15:00-22:59 = 2, selain itu = 3
if ($jam >= 7 && $jam < 15) {
    $shift = 1;
} elseif ($jam >= 15 && $jam < 23) {
    $shift = 2;
} else {
    $shift = 3;
}
?>
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card app-card">
            <div class="app-card-header">
                <h5 class="app-title">TAMBAH KETIDAKSESUAIAN PRODUK</h5>
                <div class="app-actions">
                    <a href="<?= base_url('tidak_produk') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="app-card-body">
                <form class="app-form" action="<?= base_url('tidak_produk/tambah') ?>" method="post">
                    <div class="app-form-grid">
                        <div class="app-form-group">
                            <label for="tanggal">Tanggal</label>
                            <input type="date" id="tanggal" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="shift">Shift</label>
                            <select id="shift" name="shift" class="form-select" required>
                                <option value="1" <?= $shift == 1 ? 'selected' : '' ?>>Shift 1</option>
                                <option value="2" <?= $shift == 2 ? 'selected' : '' ?>>Shift 2</option>
                                <option value="3" <?= $shift == 3 ? 'selected' : '' ?>>Shift 3</option>
                            </select>
                        </div>

                        <div class="app-form-group">
                            <label for="jam">Jam</label>
                            <input type="time" id="jam" name="jam" class="form-control" value="<?= date('H:i') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="produk">Produk</label>
                            <input type="text" id="produk" name="produk" class="form-control" required>
                        </div>

                        <div class="app-form-group">
                            <label for="uraian_ketidaksesuaian">Uraian Ketidaksesuaian</label>
                            <textarea id="uraian_ketidaksesuaian" name="uraian_ketidaksesuaian" class="form-control" rows="2" required></textarea>
                        </div>

                        <div class="app-form-group">
                            <label for="analisis_penyebab">Analisis Penyebab</label>
                            <textarea id="analisis_penyebab" name="analisis_penyebab" class="form-control" rows="2"></textarea>
                        </div>

                        <div class="app-form-group">
                            <label for="tindakan">Tindakan</label>
                            <textarea id="tindakan" name="tindakan" class="form-control" rows="2"></textarea>
                        </div>

                        <div class="app-form-group">
                            <label for="verifikasi">Verifikasi</label>
                            <textarea id="verifikasi" name="verifikasi" class="form-control" rows="2"></textarea>
                        </div>
                    </div>

                    <div class="app-form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Simpan
                        </button>
                        <a href="<?= base_url('tidak_produk') ?>" class="btn btn-secondary">
                            <i class="bx bx-x"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>