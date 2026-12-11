<?php
$revisi_list = !empty($data_form->revisi) ? $data_form->revisi : [['nomor' => '', 'isi' => '']];
?>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card app-card">
            <div class="app-card-header">
                <h5 class="app-title">EDIT NOMOR FORM BUBBLE CRUMB</h5>

                <div class="app-actions">
                    <a href="<?= base_url('data_form') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="app-card-body">
                <form class="app-form" method="post" action="<?= base_url('data_form/edit/' . $data_form->uuid); ?>">
                    <!-- ================= INFORMASI DOKUMEN ================= -->
                    <div class="form-section">
                        <div class="form-section__title">
                            <i class="bx bx-file"></i> Informasi Dokumen
                        </div>

                        <div class="alert alert-warning small py-2 mb-3">
                            Identitas Dokumen Bubble menggunakan awalan QB.
                            Jika nomor dokumen atau nomor revisi masih satuan,
                            tambahkan angka 0 di depan.
                        </div>

                        <div class="app-form-grid">
                            <div class="app-form-group">
                                <label for="nama_form">Nama Form</label>
                                <input type="text" id="nama_form" name="nama_form" class="form-control <?= form_error('nama_form') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('nama_form', $data_form->nama_form)); ?>">
                                <div class="invalid-feedback <?= form_error('nama_form') ? 'd-block' : '' ?>">
                                    <?= form_error('nama_form') ?>
                                </div>
                            </div>

                            <div class="app-form-group">
                                <label for="nomor_dokumen">Nomor Dokumen</label>
                                <input type="text" id="nomor_dokumen" name="nomor_dokumen" placeholder="QB .." class="form-control <?= form_error('nomor_dokumen') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('nomor_dokumen', $data_form->nomor_dokumen)); ?>">
                                <div class="invalid-feedback <?= form_error('nomor_dokumen') ? 'd-block' : '' ?>">
                                    <?= form_error('nomor_dokumen') ?>
                                </div>
                            </div>

                            <div class="app-form-group">
                                <label for="nomor_revisi">Nomor Revisi</label>
                                <input type="text" id="nomor_revisi" name="nomor_revisi" class="form-control <?= form_error('nomor_revisi') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('nomor_revisi', $data_form->nomor_revisi)); ?>">
                                <div class="invalid-feedback <?= form_error('nomor_revisi') ? 'd-block' : '' ?>">
                                    <?= form_error('nomor_revisi') ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <br>
                    <!-- ================= RIWAYAT REVISI ================= -->
                    <div class="form-section">
                        <div class="form-section__title">
                            <i class="bx bx-history"></i> Riwayat Revisi
                        </div>

                        <div id="revisi-container">
                            <?php foreach ($revisi_list as $index => $item): ?>
                                <div class="revisi-item border rounded p-3 mb-3 bg-white">
                                    <div class="app-form-grid">
                                        <div class="app-form-group">
                                            <label>No. Revisi</label>
                                            <input type="text" name="revisi[<?= $index ?>][nomor]" class="form-control" value="<?= html_escape($item['nomor'] ?? ''); ?>">
                                        </div>
                                        <div class="app-form-group">
                                            <label>Isi Revisi</label>
                                            <textarea name="revisi[<?= $index ?>][isi]" class="form-control" rows="2" placeholder="Isi revisi"><?= html_escape($item['isi'] ?? ''); ?></textarea>
                                        </div>
                                        <div class="app-form-group">
                                            <label>&nbsp;</label>
                                            <button type="button" class="btn btn-danger btn-hapus-revisi">
                                                <i class="bx bx-trash"></i> Hapus
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" class="btn btn-primary btn-sm mb-3" id="btn-tambah-revisi">
                            <i class="bx bx-plus"></i> Tambah Revisi
                        </button>
                        <div class="invalid-feedback <?= form_error('revisi') ? 'd-block' : '' ?>">
                            <?= form_error('revisi') ?>
                        </div>
                    </div>

                    <!-- ================= KETERANGAN ================= -->
                    <div class="form-section">
                        <div class="app-form-group">
                            <label for="keterangan">Keterangan</label>
                            <textarea id="keterangan" class="form-control" name="keterangan" rows="4" placeholder="Opsional..."><?= html_escape(set_value('keterangan', $data_form->keterangan)); ?></textarea>
                            <div class="invalid-feedback <?= form_error('keterangan') ? 'd-block' : '' ?>">
                                <?= form_error('keterangan') ?>
                            </div>
                        </div>
                    </div>

                    <!-- ================= TOMBOL ================= -->
                    <div class="app-form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Update
                        </button>
                        <a href="<?= base_url('data_form') ?>" class="btn btn-secondary">
                            <i class="bx bx-x"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        let revisiIndex = <?= count($revisi_list); ?>;
    // ================= TAMBAH REVISI =================
        $('#btn-tambah-revisi').on('click', function () {
            $('#revisi-container').append(`
            <div class="revisi-item border rounded p-3 mb-3 bg-white">
                <div class="app-form-grid">
                    <div class="app-form-group">
                        <label>No. Revisi</label>
                        <input type="text" name="revisi[${revisiIndex}][nomor]" class="form-control">
                    </div>

                    <div class="app-form-group">
                        <label>Isi Revisi</label>
                        <textarea name="revisi[${revisiIndex}][isi]" class="form-control" rows="2" placeholder="Isi revisi"></textarea>
                    </div>

                    <div class="app-form-group">
                        <label>&nbsp;</label>
                        <button type="button" class="btn btn-danger btn-hapus-revisi">
                            <i class="bx bx-trash"></i> Hapus
                        </button>
                    </div>
                </div>
            </div>
            `);
            revisiIndex++;
        });
    // ================= HAPUS REVISI =================
        $(document).on('click', '.btn-hapus-revisi', function () {
            $(this).closest('.revisi-item').remove();
        });
    });
</script>