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
                <h5 class="app-title">TAMBAH PEMERIKSAAN PENGAYAKAN</h5>
                <div class="app-actions">
                    <a href="<?= base_url('pem_pengayakan') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="app-card-body">
                <form class="app-form" action="<?= base_url('pem_pengayakan/tambah') ?>" method="post">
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
                            <label for="nama_barang">Nama Barang</label>
                            <input type="text" id="nama_barang" name="nama_barang" class="form-control" required>
                        </div>

                        <div class="app-form-group">
                            <label for="kode_produksi">Kode Produksi</label>
                            <input type="text" id="kode_produksi" name="kode_produksi" class="form-control" required>
                        </div>

                        <div class="app-form-group">
                            <label for="exp_date">Exp. Date</label>
                            <input type="date" id="exp_date" name="exp_date" class="form-control" required>
                        </div>

                        <div class="app-form-group">
                            <label for="jumlah_barang">Jumlah Barang</label>
                            <input type="number" id="jumlah_barang" name="jumlah_barang" class="form-control" min="0" required>
                        </div>

                        <div class="app-form-group">
                            <label for="screen_mess">Screen Mess</label>
                            <input type="number" id="screen_mess" name="screen_mess" class="form-control" required>
                        </div>

                        <div class="app-form-group">
                            <label for="kerikil">Kerikil</label>
                            <input type="number" id="kerikil" name="kerikil" class="form-control">
                        </div>

                        <div class="app-form-group">
                            <label for="benang">Benang</label>
                            <input type="number" id="benang" name="benang" class="form-control">
                        </div>

                        <div class="app-form-group">
                            <label for="kondisi_screen_ayakan">Kondisi Screen Ayakan</label>
                            <select id="kondisi_screen_ayakan" name="kondisi_screen_ayakan" class="form-select" required>
                                <option value="" selected disabled>Pilih Kondisi</option>
                                <option value="Oke">Oke</option>
                                <option value="Tidak Oke">Tidak Oke</option>
                            </select>
                        </div>

                        <div class="app-form-group">
                            <label for="catatan">Catatan</label>
                            <input type="text" id="catatan" name="catatan" class="form-control" placeholder="Isi tanda - jika tidak ada">
                        </div>
                    </div>

                    <div class="app-form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Simpan
                        </button>
                        <a href="<?= base_url('pem_pengayakan') ?>" class="btn btn-secondary">
                            <i class="bx bx-x"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>