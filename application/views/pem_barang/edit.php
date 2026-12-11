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
                <h5 class="app-title"><?= $is_audit ? 'EDIT DATA AUDIT PEMUSNAHAN BARANG / PRODUK' : 'UPDATE PEMUSNAHAN BARANG / PRODUK' ?></h5>
                <div class="app-actions">
                    <a href="<?= base_url($is_audit ? 'pem_barang/audit' : 'pem_barang') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="app-card-body">
                <form method="POST" action="<?= site_url('pem_barang/update'); ?>" enctype="multipart/form-data" class="app-form">
                    <input type="hidden" name="uuid" value="<?= html_escape($data->uuid) ?>">

                    <div class="app-form-grid">
                        <div class="app-form-group">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" class="form-control"
                            value="<?= html_escape($data->tanggal ?? '') ?>">
                        </div>

                        <div class="app-form-group">
                            <label>Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control"
                            value="<?= html_escape($data->nama_produk ?? '') ?>">
                        </div>

                        <div class="app-form-group">
                            <label>Kode Produksi</label>
                            <input type="text" name="kode_produksi" class="form-control"
                            value="<?= html_escape($data->kode_produksi ?? '') ?>">
                        </div>

                        <div class="app-form-group">
                            <label>Kode Expired</label>
                            <input type="date" name="kode_exp" class="form-control"
                            value="<?= html_escape($data->kode_exp ?? '') ?>">
                        </div>

                        <div class="app-form-group">
                            <label>Analisa Masalah</label>
                            <input type="text" name="analisa_masalah" class="form-control"
                            value="<?= html_escape($data->analisa_masalah ?? '') ?>">
                        </div>

                        <div class="app-form-group">
                            <label>Keterangan</label>
                            <input type="text" name="keterangan" class="form-control"
                            value="<?= html_escape($data->keterangan ?? '') ?>">
                        </div>
                    </div>

                    <div class="app-form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Update
                        </button>
                        <a href="<?= base_url($is_audit ? 'pem_barang/audit' : 'pem_barang') ?>" class="btn btn-secondary">
                            <i class="bx bx-x"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        let inputs = document.querySelectorAll("input");
        let selects = document.querySelectorAll("select");

        inputs.forEach(input => {
            input.addEventListener("input", function () {
                let targetId = "preview_" + input.name;
                let targetElement = document.getElementById(targetId);

                if (targetElement) {
                    targetElement.innerText = input.value;
                }
            });
        });

        selects.forEach(select => {
            select.addEventListener("change", function () {
                let targetId = "preview_" + select.name;
                let targetElement = document.getElementById(targetId);

                if (targetElement) {
                    targetElement.innerText = select.options[select.selectedIndex].text;
                }
            });
        });
    });
</script>
