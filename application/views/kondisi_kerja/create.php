<?php
date_default_timezone_set('Asia/Jakarta');

$hour = (int) date('H');

if ($hour >= 7 && $hour < 15) {
    $shift = 1;
} elseif ($hour >= 15 && $hour < 23) {
    $shift = 2;
} else {
    $shift = 3;
}

$items = [
    'higiene_karyawan' => 'Higiene Karyawan',
    'kebersihan_area' => 'Kebersihan Area dan Mesin'
];

$fields = [
    'kondisi' => 'Kondisi',
    'problem' => 'Problem',
    'tindakan_koreksi' => 'Tindakan Koreksi',
    'verifikasi_koreksi' => 'Verifikasi Koreksi'
];
?>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="app-card">
            <div class="app-card-header">
                <div>
                    <h5 class="app-title mb-1">Kondisi Kerja Selama Produksi</h5>
                    <small class="text-muted">Input pemeriksaan kondisi kerja selama proses produksi</small>
                </div>

                <div class="app-actions">
                    <a href="<?= base_url('kondisi_kerja') ?>" class="btn btn-outline-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="app-card-body">
                <form action="<?= base_url('kondisi_kerja/tambah') ?>" method="post">
                    <!-- INFORMASI PEMERIKSAAN -->
                    <div class="app-form-grid">
                        <div class="app-form-group">
                            <label class="app-form-label">Tanggal</label>
                            <input type="date" name="date" class="form-control app-input"
                            value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label class="app-form-label">Shift</label>
                            <select name="shift" class="form-select app-input" required>
                                <option value="1" <?= $shift == 1 ? 'selected' : '' ?>>Shift 1</option>
                                <option value="2" <?= $shift == 2 ? 'selected' : '' ?>>Shift 2</option>
                                <option value="3" <?= $shift == 3 ? 'selected' : '' ?>>Shift 3</option>
                            </select>
                        </div>

                        <div class="app-form-group">
                            <label class="app-form-label">Pukul</label>
                            <input type="time" name="pukul" class="form-control app-input"
                            value="<?= date('H:i') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label class="app-form-label">Area</label>
                            <input type="text" name="area" class="form-control app-input"
                            placeholder="Masukkan area produksi" required>
                        </div>
                    </div>
                    <hr>
                    <div class="divider my-1"></div>
                    <!-- INPUT PER ITEM -->
                    <?php foreach ($items as $itemKey => $itemLabel): ?>
                        <div class="kondisi-input-card mb-4">
                            <div class="kondisi-input-heading">
                                <span class="kondisi-item-number">
                                    <?= $itemKey == 'higiene_karyawan' ? '01' : '02' ?>
                                </span>
                                <h6><?= $itemLabel ?></h6>
                            </div>

                            <div class="app-form-grid">
                                <?php foreach ($fields as $fieldKey => $fieldLabel): ?>
                                    <div class="app-form-group">
                                        <label class="app-form-label"><?= $fieldLabel ?></label>
                                        <textarea
                                        name="<?= $fieldKey ?>[<?= $itemKey ?>]"
                                        class="form-control app-input preview-input"
                                        data-field="<?= $fieldKey ?>"
                                        data-item="<?= $itemKey ?>"
                                        rows="3"
                                        placeholder="Isi <?= strtolower($fieldLabel) ?> untuk <?= $itemLabel ?>"></textarea>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <!-- ACTION -->
                    <div class="app-form-actions mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Simpan
                        </button>
                        <a href="<?= base_url('kondisi_kerja') ?>" class="btn btn-outline-secondary">
                            <i class="bx bx-x"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.preview-input').forEach(function(input) {
        input.addEventListener('input', updatePreview);
    });

    function updatePreview() {
        document.querySelectorAll('.preview-input').forEach(function(input) {

            const field = input.dataset.field;
            const item = input.dataset.item;

            const preview = document.getElementById(
                'preview-' + field + '-' + item
            );

            if (preview) {
                preview.textContent = input.value.trim() || '-';
            }
        });
    }

    updatePreview();
</script>
