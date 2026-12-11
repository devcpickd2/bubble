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
                <h5 class="app-title">TAMBAH MONITORING FALSE REJECTION</h5>
                <div class="app-actions">
                    <a href="<?= base_url('mon_false_rejection') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="app-card-body">
                <form class="app-form" action="<?= base_url('mon_false_rejection/tambah') ?>" method="post">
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
                            <label for="mesin">Mesin</label>
                            <input type="text" id="mesin" name="mesin" class="form-control">
                        </div>

                        <div class="app-form-group">
                            <label for="nama_produk">Nama Produk</label>
                            <input type="text" id="nama_produk" name="nama_produk" class="form-control">
                        </div>

                        <div class="app-form-group">
                            <label for="kode_produksi">Kode Produksi</label>
                            <input type="text" id="kode_produksi" name="kode_produksi" class="form-control">
                        </div>

                        <div class="app-form-group">
                            <label for="jumlah_pack_bag_tidak_lolos">Jumlah Pack/Bag Tidak Lolos</label>
                            <input type="number" id="jumlah_pack_bag_tidak_lolos" name="jumlah_pack_bag_tidak_lolos" class="form-control" min="0">
                        </div>

                        <div class="app-form-group">
                            <label for="jumlah_pack_bag_terdapat_kontaminan">Jumlah Pack/Bag Terdapat Kontaminan</label>
                            <input type="number" id="jumlah_pack_bag_terdapat_kontaminan" name="jumlah_pack_bag_terdapat_kontaminan" class="form-control" min="0">
                        </div>

                        <div class="app-form-group">
                            <label for="jenis_kontaminan">Jenis Kontaminan</label>
                            <input type="text" id="jenis_kontaminan" name="jenis_kontaminan" class="form-control">
                        </div>

                        <div class="app-form-group">
                            <label for="posisi_kontaminan">Posisi Kontaminan</label>
                            <input type="text" id="posisi_kontaminan" name="posisi_kontaminan" class="form-control">
                        </div>

                        <div class="app-form-group">
                            <label for="false_rejections">False Rejections</label>
                            <input type="text" id="false_rejections" name="false_rejections" class="form-control">
                        </div>

                        <div class="app-form-group">
                            <label for="catatan">Catatan</label>
                            <textarea id="catatan" name="catatan" class="form-control" rows="2"></textarea>
                        </div>
                    </div>

                    <div class="app-form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Simpan
                        </button>
                        <a href="<?= base_url('mon_false_rejection') ?>" class="btn btn-secondary">
                            <i class="bx bx-x"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>