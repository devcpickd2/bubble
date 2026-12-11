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
        <?php if ($this->session->flashdata('error_msg')): ?>
            <div class="alert alert-danger flash-alert"><?= html_escape($this->session->flashdata('error_msg')) ?></div>
        <?php endif; ?>

        <div class="card app-card">
            <div class="app-card-header">
                <h5 class="app-title">TAMBAH KONTAMINASI BENDA ASING</h5>
                <div class="app-actions">
                    <a href="<?= base_url('kon_asing') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div> 
            </div>

            <div class="app-card-body">
                <form class="app-form" action="<?= base_url('kon_asing/tambah') ?>" method="post" enctype="multipart/form-data">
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
                            <label for="pukul">Pukul</label>
                            <input type="time" id="pukul" name="pukul" class="form-control" value="<?= date('H:i') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="produk">Nama Produk</label>
                            <input type="text" id="produk" name="produk" class="form-control" required>
                        </div>

                        <div class="app-form-group">
                            <label for="kode_produksi">Kode Produksi</label>
                            <input type="text" id="kode_produksi" name="kode_produksi" class="form-control">
                        </div>

                        <div class="app-form-group">
                            <label for="jenis_kontaminan">Jenis Kontaminan</label>
                            <input type="text" id="jenis_kontaminan" name="jenis_kontaminan" class="form-control" required>
                        </div>

                        <div class="app-form-group">
                            <label for="bukti">Bukti</label>
                            <input type="file" id="bukti" name="bukti" class="form-control" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
                            <small class="form-text text-muted">Gambar jpg / jpeg / png, maksimal 3 MB (otomatis dikompres)</small>
                        </div>

                        <div class="app-form-group">
                            <label for="tahapan">Tahapan</label>
                            <input type="text" id="tahapan" name="tahapan" class="form-control">
                        </div>

                        <div class="app-form-group" style="grid-column:1 / -1;">
                            <label for="keterangan">Keterangan</label>
                            <textarea id="keterangan" name="keterangan" class="form-control" rows="2" placeholder="Isi tanda - jika tidak ada"></textarea>
                        </div>

                        <div class="app-form-group" style="grid-column:1 / -1;">
                            <label for="catatan">Catatan</label>
                            <textarea id="catatan" name="catatan" class="form-control" rows="2" placeholder="Isi tanda - jika tidak ada"></textarea>
                        </div>
                    </div>

                    <div class="app-form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Simpan
                        </button>
                        <a href="<?= base_url('kon_asing') ?>" class="btn btn-secondary">
                            <i class="bx bx-x"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>