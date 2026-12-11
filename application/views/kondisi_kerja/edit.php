<?php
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

// Membaca data JSON atau format lama
$decodedData = [];

foreach ($fields as $fieldKey => $fieldLabel) {

    $raw = $data->$fieldKey ?? '';

    $json = json_decode($raw, true);

    if (json_last_error() === JSON_ERROR_NONE && is_array($json)) {
        $decodedData[$fieldKey] = $json;
    } else {
        // Kompatibilitas data lama
        $oldValues = explode(',', (string) $raw, 2);

        $decodedData[$fieldKey] = [
            'higiene_karyawan' => trim($oldValues[0] ?? ''),
            'kebersihan_area' => trim($oldValues[1] ?? '')
        ];
    }
}
?>

<?php $is_audit = (int) $data->is_audit === 1; ?>
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        <?php if ($is_audit): ?>
            <div class="audit-banner" role="note" aria-label="Informasi mode edit audit">
                <div class="audit-banner__main">
                    <div class="audit-banner__icon"><i class="bx bx-user-check"></i></div>
                    <div>
                        <h5 class="audit-banner__title"><i class="bx bx-edit"></i> MODE EDIT DATA AUDIT</h5>
                        <p class="audit-banner__text">
                            Anda sedang mengedit salinan data khusus untuk keperluan <strong>Audit QC System</strong>. Data operasional utama tidak terpengaruh.
                        </p>
                    </div>
                </div>
                <span class="audit-banner__badge"><i class="bx bx-check-double"></i> AUDIT PERSISTENCE ACTIVE</span>
            </div>
        <?php endif; ?>

        <div class="card app-card">
            <div class="app-card-header">
                <h5 class="app-title"><?= $is_audit ? 'EDIT DATA AUDIT KONDISI KERJA SELAMA PRODUKSI' : 'UPDATE KONDISI KERJA SELAMA PRODUKSI' ?></h5>
                <div class="app-actions">
                    <a href="<?= base_url($is_audit ? 'kondisi_kerja/audit' : 'kondisi_kerja') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="app-card-body">
                <form method="POST" action="<?= site_url('kondisi_kerja/update') ?>">
                    <input type="hidden" name="uuid" value="<?= htmlspecialchars($data->uuid, ENT_QUOTES, 'UTF-8') ?>">
                    <!-- INFORMASI PEMERIKSAAN -->
                    <div class="app-form-grid">
                        <div class="app-form-group">
                            <label class="app-form-label">Tanggal</label>
                            <input type="date" name="date" class="form-control app-input"
                            value="<?= htmlspecialchars($data->date, ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="app-form-group">
                            <label class="app-form-label">Shift</label>
                            <input type="text" name="shift" class="form-control app-input"
                            value="<?= htmlspecialchars($data->shift, ENT_QUOTES, 'UTF-8') ?>" readonly>
                        </div>
                        <div class="app-form-group">
                            <label class="app-form-label">Pukul</label>
                            <input type="time" name="pukul" class="form-control app-input"
                            value="<?= htmlspecialchars($data->pukul, ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="app-form-group">
                            <label class="app-form-label">Area</label>
                            <input type="text" name="area" class="form-control app-input"
                            value="<?= htmlspecialchars($data->area, ENT_QUOTES, 'UTF-8') ?>">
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
                                        <?php
                                        $pesan = '';
                                        $standar = $standar ?? [];

                                        if ($is_audit && isset($standar[$fieldKey])) {
                                            $std  = $standar[$fieldKey];
                                            $now  = trim((string) ($decodedData[$fieldKey][$itemKey] ?? ''));
                                            $norm = preg_replace('/\boke\b/', 'ok', strtolower($now));

                                            if ($norm !== strtolower($std)) {
                                                $pesan = 'Diubah dari ' . ($now !== '' ? $now : 'Belum diisi') . ' menjadi ' . $std . ' sesuai standar Master Audit.';
                                                $decodedData[$fieldKey][$itemKey] = $std;
                                            }
                                        }
                                        ?>
                                        <label class="app-form-label"><?= $fieldLabel ?></label>
                                        <textarea name="<?= $fieldKey ?>[<?= $itemKey ?>]" class="form-control app-input preview-input" data-field="<?= $fieldKey ?>" data-item="<?= $itemKey ?>" rows="3" placeholder="Isi <?= strtolower($fieldLabel) ?> untuk <?= $itemLabel ?>"><?= htmlspecialchars($decodedData[$fieldKey][$itemKey] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                                        <?php if ($pesan !== ''): ?>
                                            <div class="app-hint text-warning">
                                                <i class="bx bx-info-circle"></i> <?= html_escape($pesan) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <!-- ACTION -->
                    <div class="app-form-actions mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Update
                        </button>
                        <a href="<?= base_url($is_audit ? 'kondisi_kerja/audit' : 'kondisi_kerja') ?>" class="btn btn-outline-secondary">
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