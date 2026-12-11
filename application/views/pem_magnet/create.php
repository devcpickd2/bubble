<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card app-card">
            <div class="app-card-header">
                <h5 class="app-title">TAMBAH PEMERIKSAAN KEKUATAN MAGNET TRAP</h5>
                <div class="app-actions">
                    <a href="<?= base_url('pem_magnet') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="app-card-body">
                <form class="app-form" action="<?= base_url('pem_magnet/tambah') ?>" method="post">
                    <div class="app-form-grid">
                        <div class="app-form-group">
                            <label for="tanggal">Tanggal</label>
                            <input type="date" id="tanggal" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="nama_alat">Nama Alat</label>
                            <input type="text" id="nama_alat" name="nama_alat" class="form-control" required>
                        </div>

                        <div class="app-form-group">
                            <label for="gauss">Nilai Pengukuran (Gauss)</label>
                            <input type="text" id="gauss" name="gauss" class="form-control" required>
                        </div>
                    </div>
                    <br>
                    <div class="app-form-grid">
                        <div class="app-form-group">
                            <label for="keterangan">Keterangan</label>
                            <textarea id="keterangan" name="keterangan" class="form-control" rows="2" placeholder="Isi tanda - jika tidak ada"></textarea>
                        </div>

                        <div class="app-form-group">
                            <label for="catatan">Catatan</label>
                            <textarea id="catatan" name="catatan" class="form-control" rows="2" placeholder="Isi tanda - jika tidak ada"></textarea>
                        </div>
                    </div>

                    <div class="app-form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Simpan
                        </button>
                        <a href="<?= base_url('pem_magnet') ?>" class="btn btn-secondary">
                            <i class="bx bx-x"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>