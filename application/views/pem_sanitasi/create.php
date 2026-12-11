<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card app-card">
            <div class="app-card-header">
                <h5 class="app-title">TAMBAH PEMERIKSAAN SANITASI</h5>
                <div class="app-actions">
                    <a href="<?= base_url('pem_sanitasi') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="app-card-body">
                <form class="app-form" action="<?= base_url('pem_sanitasi/tambah') ?>" method="post" enctype="multipart/form-data">

                    <div class="app-form-grid">
                        <div class="app-form-group">
                            <label for="tanggal">Tanggal</label>
                            <input type="date" id="tanggal" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>">
                        </div>

                        <div class="app-form-group">
                            <label for="shift">Shift</label>
                            <select id="shift" name="shift" class="form-select">
                                <option value="1">Shift 1</option>
                                <option value="2">Shift 2</option>
                                <option value="3">Shift 3</option>
                            </select>
                        </div>

                        <div class="app-form-group">
                            <label for="pukul">Pukul</label>
                            <input type="time" id="pukul" name="pukul" class="form-control" value="<?= date('H:i') ?>">
                        </div>

                        <div class="app-form-group">
                            <label for="std_handbasin">Standar (50 ppm)</label>
                            <select id="std_handbasin" name="std_handbasin" class="form-select">
                                <option value="Sesuai">Sesuai</option>
                                <option value="Tidak Sesuai">Tidak Sesuai</option>
                            </select>
                        </div>

                        <div class="app-form-group span-2">
                            <label for="hand_basin">Aktual Hand Basin</label>
                            <input type="file" id="hand_basin" name="hand_basin" class="form-control" accept=".jpg,.jpeg,.png,image/*">
                            <div class="app-hint">Format: .jpg, .jpeg, .png, maksimal 3 MB (otomatis dikompres)</div>

                            <div class="app-preview" id="previewNew">
                                <img src="" alt="Preview">
                                <div class="app-preview-info">
                                    <div class="app-preview-title">Gambar yang dipilih</div>
                                    <div class="app-preview-name"></div>
                                </div>
                            </div>
                        </div>

                        <div class="app-form-group">
                            <label for="keterangan">Keterangan</label>
                            <textarea id="keterangan" name="keterangan" class="form-control" placeholder="Tulis keterangan..."></textarea>
                        </div>

                        <div class="app-form-group">
                            <label for="catatan">Catatan</label>
                            <textarea id="catatan" name="catatan" class="form-control" placeholder="Tulis catatan..."></textarea>
                        </div>

                    </div>

                    <div class="app-form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Simpan
                        </button>
                        <a href="<?= base_url('pem_sanitasi') ?>" class="btn btn-secondary">
                            <i class="bx bx-x"></i> Batal
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var input = document.getElementById('hand_basin');
        var box   = document.getElementById('previewNew');
        if (!input || !box) return;

        input.addEventListener('change', function () {
            var f = this.files[0];
            if (!f || f.type.indexOf('image/') !== 0) { box.classList.remove('show'); return; }
            box.querySelector('img').src = URL.createObjectURL(f);
            box.querySelector('.app-preview-name').textContent = f.name + ' (' + Math.round(f.size / 1024) + ' KB)';
            box.classList.add('show');
        });
    });
</script>