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
                <h5 class="app-title">TAMBAH PEMERIKSAAN TIMBANGAN</h5>
                <div class="app-actions">
                    <a href="<?= base_url('pem_timbangan') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="app-card-body">
                <form class="app-form" action="<?= base_url('pem_timbangan/tambah') ?>" method="post">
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
                            <label for="kode_timbangan">Kode Timbangan</label>
                            <input type="text" id="kode_timbangan" name="kode_timbangan" class="form-control" required>
                        </div>

                        <div class="app-form-group">
                            <label for="kapasitas_model_lokasi">Kapasitas</label>
                            <input type="text" id="kapasitas_model_lokasi" name="kapasitas_model_lokasi" class="form-control" required>
                        </div>

                        <div class="app-form-group">
                            <label for="model">Model</label>
                            <input type="text" id="model" name="model" class="form-control">
                        </div>

                        <div class="app-form-group">
                            <label for="lokasi">Lokasi</label>
                            <input type="text" id="lokasi" name="lokasi" class="form-control">
                        </div>

                        <div class="app-form-group">
                            <label for="standar_g">Standar (gram)</label>
                            <input type="text" id="standar_g" name="standar_g" class="form-control" required>
                        </div>

                        <div class="app-form-group">
                            <label for="pemeriksaan">Hasil Pemeriksaan</label>
                            <select id="pemeriksaan" name="pemeriksaan" class="form-select" required>
                                <option value="" selected disabled>Pilih</option>
                                <option value="OK">OK</option>
                                <option value="TIDAK OK">TIDAK OK</option>
                            </select>
                        </div>

                        <div class="app-form-group">
                            <label for="keterangan">Keterangan</label>
                            <input type="text" id="keterangan" name="keterangan" class="form-control" placeholder="Isi tanda - jika tidak ada">
                        </div>
                    </div>

                    <div class="app-form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Simpan
                        </button>
                        <a href="<?= base_url('pem_timbangan') ?>" class="btn btn-secondary">
                            <i class="bx bx-x"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>