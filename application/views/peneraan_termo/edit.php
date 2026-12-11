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
                <h5 class="app-title"><?= $is_audit ? 'EDIT DATA AUDIT PENERAAN THERMOMETER' : 'UPDATE KONDISI PENERAAN THERMOMETER' ?></h5>
                <div class="app-actions">
                    <a href="<?= base_url($is_audit ? 'peneraan_termo/audit' : 'peneraan_termo') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>


            <div class="app-card-body">
                <form class="app-form" action="<?= base_url('peneraan_termo/update') ?>" method="post">
                    <input type="hidden" name="uuid" value="<?= html_escape($data->uuid) ?>">

                    <div class="app-form-grid">
                        <div class="app-form-group">
                            <label for="tanggal">Tanggal</label>
                            <input type="date" id="tanggal" name="tanggal" class="form-control"
                            value="<?= html_escape($data->tanggal ?? '') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="pukul">Pukul</label>
                            <input type="time" id="pukul" name="pukul" class="form-control"
                            value="<?= html_escape(!empty($data->pukul) ? substr($data->pukul, 0, 5) : '') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="kode_termometer_area">Kode Termometer</label>
                            <input type="text" id="kode_termometer_area" name="kode_termometer_area" class="form-control"
                            value="<?= html_escape($data->kode_termometer_area ?? '') ?>">
                        </div>

                        <div class="app-form-group">
                            <label for="area">Area</label>
                            <input type="text" id="area" name="area" class="form-control"
                            value="<?= html_escape($data->area ?? '') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <?php
                            $pesan_tera = '';
                            $nilai_tera = (string) ($data->hasil_tera ?? '');
                            $standar    = $standar ?? [];

                            if ($is_audit && isset($standar['hasil_tera'])) {
                                $std = (string) $standar['hasil_tera'];
                                $now = str_replace(',', '.', trim($nilai_tera));

                                $sama = is_numeric($now)
                                ? abs((float) $now - (float) $std) < 0.00001
                                : $now === $std;

                                if (!$sama) {
                                    $pesan_tera = 'Diubah dari ' . (trim($nilai_tera) !== '' ? trim($nilai_tera) : 'Belum diisi') . ' menjadi ' . $std . ' sesuai standar Master Audit.';
                                    $nilai_tera = $std;
                                }
                            }
                            ?>
                            <label for="hasil_tera">Hasil Tera</label>
                            <input type="text" id="hasil_tera" name="hasil_tera" class="form-control"
                            value="<?= html_escape($nilai_tera) ?>" required>
                            <?php if ($pesan_tera !== ''): ?>
                                <div class="app-hint text-warning">
                                    <i class="bx bx-info-circle"></i> <?= html_escape($pesan_tera) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="app-form-group">
                            <label for="tindakan_perbaikan">Tindakan Perbaikan</label>
                            <input type="text" id="tindakan_perbaikan" name="tindakan_perbaikan" class="form-control"
                            value="<?= html_escape($data->tindakan_perbaikan ?? '') ?>" placeholder="Isi tanda - jika tidak ada">
                        </div>
                    </div>

                    <div class="app-form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Update
                        </button>
                        <a href="<?= base_url($is_audit ? 'peneraan_termo/audit' : 'peneraan_termo') ?>" class="btn btn-secondary">
                            <i class="bx bx-x"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>