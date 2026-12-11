<?php
// 1. Persiapan data
$selected_module = $selected_module ?? '';

// table_name => nama_form (hanya form yang punya table_name)
$module_list = [];
foreach ($form_list as $form) {
    if (!empty($form->table_name)) {
        $module_list[$form->table_name] = $form->nama_form;
    }
}

$success = $this->session->flashdata('success');
$error   = $this->session->flashdata('error');

$field_label = [];

// Sanitasi
$parameter_sanitasi = [
    'std_handbasin' => [
        'label'   => 'Standar Handbasin (50 ppm)',
        'options' => ['Sesuai', 'Tidak Sesuai']
    ]
];

$field_label['std_handbasin'] = 'Sanitasi Handbasin (50 ppm)';

// Kebersihan ruang produksi (form keb_produksi): 0 = Bersih, 1-6 = Kondisi Kotor
$kondisi_ruang_options = [
    '0' => '0 - Bersih',
    '1' => '1 - Berdebu',
    '2' => '2 - Basah',
    '3' => '3 - Pecah/Retak',
    '4' => '4 - Sisa produk (terigu/produk)',
    '5' => '5 - Noda (tinta/karat)',
    '6' => '6 - Jamur / Bau busuk',
];

$opsi_ok = ['Ok' => 'Ok', 'Tidak Ok' => 'Tidak Ok'];

$kondisi_kerja_fields = [
    'kondisi'            => 'Kondisi',
    'problem'            => 'Problem',
    'tindakan_koreksi'   => 'Tindakan Koreksi',
    'verifikasi_koreksi' => 'Verifikasi Koreksi',
];

foreach ($kondisi_kerja_fields as $f => $l) {
    $field_label[$f] = 'Kondisi Kerja - ' . $l;
}

$field_label['hasil_tera'] = 'Peneraan Termo - Hasil Tera';

$pengayakan_fields = [
    'screen_mess'           => 'Screen Mess',
    'kerikil'               => 'Kerikil',
    'benang'                => 'Benang',
    'kondisi_screen_ayakan' => 'Kondisi Screen Ayakan',
];
foreach ($pengayakan_fields as $f => $l) {
    $field_label[$f] = 'Pengayakan - ' . $l;
}

$opsi_deteksi = ['terdeteksi' => 'Terdeteksi', 'tidak terdeteksi' => 'Tidak Terdeteksi'];

$metal_fields = [];
foreach (['fe' => 'Fe', 'nonfe' => 'Non Fe', 'sus' => 'SUS 304'] as $k => $n) {
    foreach (['d' => 'Depan', 't' => 'Tengah', 'b' => 'Belakang'] as $p => $pn) {
        $metal_fields[$k . '_' . $p] = $n . ' - ' . $pn;
    }
}
foreach ($metal_fields as $f => $l) {
    $field_label[$f] = 'Metal - ' . $l;
}

$total_nonaktif = max(0, (int) $total_aturan - (int) $total_aktif);

function format_standard($value) {
    if ($value === null || $value === '') return $value;
    return preg_replace('/\.0+$/', '', (string) $value);
}

// Switch "Aktif" (tidak bergantung versi Bootstrap)
function ma_switch($name, $class = '', $id = '') {
    return '<label class="ma-switch">'
    . '<input type="checkbox" ' . ($id !== '' ? 'id="' . $id . '" ' : '') . 'class="' . $class . '" name="' . $name . '" value="1">'
    . '<span class="ma-switch__track"></span><span class="ma-switch__text">Aktif</span></label>';
}

// Kartu parameter berbentuk switch + dropdown (form tambah)
function ma_select_card($key, $field, $label, $options, $prefix, $hint = '') {
    ?>
    <div class="ma-param">
        <div class="ma-param__head">
            <div>
                <div class="ma-param__title"><?= html_escape($label) ?></div>
                <code class="ma-code"><?= html_escape($field) ?></code>
            </div>
            <?= ma_switch('items[' . $key . '][enabled]', $prefix . '-enabled', 'aktif_' . $key) ?>
        </div>
        <input type="hidden" name="items[<?= $key ?>][field_name]" value="<?= html_escape($field) ?>">
        <div class="app-form-group">
            <label for="std_<?= $key ?>">Standar</label>
            <select id="std_<?= $key ?>" name="items[<?= $key ?>][standard_value]" class="form-control <?= $prefix ?>-value" disabled>
                <option value="">Pilih standar</option>
                <?php foreach ($options as $value => $text): ?>
                    <option value="<?= html_escape($value) ?>"><?= html_escape($text) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php if ($hint !== ''): ?>
            <p class="app-hint ma-hint"><i class="bx bx-info-circle"></i> <?= html_escape($hint) ?></p>
        <?php endif; ?>
    </div>
    <?php
}

// Modal edit berbentuk uuid + field_name + enabled + standard_value
function ma_edit_modal($id, $title, $action, $prefix, $options, $number = false) {
    ?>
    <div class="modal fade app-modal" id="modalEdit<?= $id ?>" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <?= form_open($action, ['id' => 'formEdit' . $id, 'class' => 'app-form', 'novalidate' => 'novalidate']) ?>
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bx bx-edit"></i> <?= html_escape($title) ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="uuid" id="edit_<?= $prefix ?>_uuid">
                    <input type="hidden" name="field_name" id="edit_<?= $prefix ?>_field">
                    <div class="ma-param" id="edit<?= $id ?>Card">
                        <div class="ma-param__head">
                            <div>
                                <div class="ma-param__title" id="edit_<?= $prefix ?>_label">Parameter</div>
                                <code class="ma-code" id="edit_<?= $prefix ?>_code"></code>
                            </div>
                            <?= ma_switch('enabled', '', 'edit_' . $prefix . '_enabled') ?>
                        </div>
                        <div class="app-form-group">
                            <label for="edit_<?= $prefix ?>_value">Standar</label>
                            <?php if ($number): ?>
                                <input type="number" step="0.1" max="0.4" name="standard_value" id="edit_<?= $prefix ?>_value" class="form-control ma-num peneraan-termo-value" disabled placeholder="Contoh: 0.1">
                                <small class="text-danger peneraan-termo-alert" style="display:none;">
                                    Angka maksimal 0.4
                                </small>
                            <?php else: ?>
                                <select name="standard_value" id="edit_<?= $prefix ?>_value" class="form-control" disabled>
                                    <option value="">Pilih standar</option>
                                    <?php foreach ($options as $value => $text): ?>
                                        <option value="<?= html_escape($value) ?>"><?= html_escape($text) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div id="edit<?= $id ?>Error" class="alert alert-danger ma-error"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="bx bx-x"></i> Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Simpan perubahan</button>
                </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
    <?php
}
?>

<div class="content-wrapper page-master-audit">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="msa-hero">
            <div class="ico"><i class="bx bx-slider-alt"></i></div>
            <div>
                <h1>Master Standar Audit</h1>
                <p>Atur standar parameter audit berdasarkan modul QC. Setiap modul dapat memiliki konfigurasi sendiri.</p>
            </div>
        </div>

        <!-- ================= NOTIFIKASI ================= -->
        <?php if ($success): ?>
            <div class="alert alert-success flash-alert">
                <i class="bx bx-check-circle"></i>
                <?= html_escape($success) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger flash-alert">
                <i class="bx bx-error-circle"></i>
                <?= html_escape($error) ?>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- ================= FORM TAMBAH ================= -->
            <div class="col-lg-5 mb-4">
                <div class="card app-card ma-sticky">
                    <div class="app-card-header">
                        <h5 class="app-title">TAMBAH ATURAN MASTER AUDIT</h5>
                    </div>

                    <div class="app-card-body">
                        <?= form_open('master_audit/tambah', ['class' => 'app-form', 'id' => 'formMasterAudit', 'novalidate' => 'novalidate']) ?>

                        <div class="app-form-group mb-3">
                            <label for="form_type">Modul QC <span class="text-danger">*</span></label>
                            <select name="form_type" id="form_type" class="form-control" required>
                                <option value="">Pilih modul QC</option>
                                <?php foreach ($module_list as $table_name => $nama_form): ?>
                                    <option value="<?= html_escape($table_name) ?>" <?= set_select('form_type', $table_name) ?>><?= html_escape($nama_form) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="app-hint">Pilih modul QC yang akan dikonfigurasi.</span>
                        </div>

                        <!-- Konfigurasi modul Sanitasi -->
                        <div id="parameterSanitasi" style="display:none">
                            <?php foreach ($parameter_sanitasi as $field => $parameter): ?>
                                <?php ma_select_card('sanitasi_0', $field, $parameter['label'], array_combine($parameter['options'], $parameter['options']), 'sanitasi', 'Aktifkan parameter untuk memilih standar sanitasi.'); ?>
                            <?php endforeach; ?>
                        </div>

                        <!-- Konfigurasi Kebersihan Ruang Produksi -->
                        <div id="parameterKebProduksi" style="display:none">
                            <?php ma_select_card('keb_produksi_0', 'kondisi', 'Kondisi Kebersihan Ruang', $kondisi_ruang_options, 'keb-produksi', 'Standar ini berlaku untuk seluruh bagian ruangan (Lantai, Dinding, dst).'); ?>
                        </div>

                        <div id="parameterKondisiKerja" style="display:none">
                            <?php $i = 0; foreach ($kondisi_kerja_fields as $field => $label): ?>
                            <?php ma_select_card('kondisi_kerja_' . $i++, $field, $label, $opsi_ok, 'kondisi-kerja'); ?>
                        <?php endforeach; ?>
                    </div> 

                    <div id="parameterPeneraanTermo" style="display:none">
                        <div class="ma-param">
                            <div class="ma-param__head">
                                <div>
                                    <div class="ma-param__title">Hasil Tera</div>
                                    <code class="ma-code">hasil_tera</code>
                                </div>
                                <?= ma_switch('items[peneraan_termo_0][enabled]', 'peneraan-termo-enabled', 'aktif_peneraan_termo_0') ?>
                            </div>
                            <input type="hidden" name="items[peneraan_termo_0][field_name]" value="hasil_tera">
                            <div class="app-form-group">
                                <label for="std_peneraan_termo_0">Standar</label>
                                <input type="number" step="0.1" max="0.4" id="std_peneraan_termo_0" name="items[peneraan_termo_0][standard_value]" class="form-control ma-num peneraan-termo-value" disabled placeholder="Contoh: 0.1">
                                <small class="text-danger peneraan-termo-alert" style="display:none;">
                                    Angka maksimal 0.4
                                </small>
                            </div>
                            <p class="app-hint ma-hint"><i class="bx bx-info-circle"></i> Isi angka dengan 1 angka di belakang koma.</p>
                        </div>
                    </div>

                    <div id="parameterPengayakan" style="display:none">
                        <?php $i = 0; foreach ($pengayakan_fields as $field => $label): ?>
                        <?php if ($field === 'kondisi_screen_ayakan'): ?>
                            <?php ma_select_card('pem_pengayakan_' . $i, $field, $label, ['Oke' => 'Oke', 'Tidak Oke' => 'Tidak Oke'], 'pengayakan'); ?>
                        <?php else: ?>
                            <div class="ma-param">
                                <div class="ma-param__head">
                                    <div>
                                        <div class="ma-param__title"><?= html_escape($label) ?></div>
                                        <code class="ma-code"><?= html_escape($field) ?></code>
                                    </div>
                                    <?= ma_switch('items[pem_pengayakan_' . $i . '][enabled]', 'pengayakan-enabled', 'aktif_pem_pengayakan_' . $i) ?>
                                </div>
                                <input type="hidden" name="items[pem_pengayakan_<?= $i ?>][field_name]" value="<?= html_escape($field) ?>">
                                <div class="app-form-group">
                                    <label for="std_pem_pengayakan_<?= $i ?>">Standar</label>
                                    <input type="number" step="1" min="0" id="std_pem_pengayakan_<?= $i ?>" name="items[pem_pengayakan_<?= $i ?>][standard_value]" class="form-control ma-num pengayakan-value" disabled placeholder="Contoh: 0">
                                </div>
                            </div>
                        <?php endif; ?>
                        <?php $i++; ?>
                    <?php endforeach; ?>
                </div>

                <div id="parameterMetal" style="display:none">
                    <?php $i = 0; foreach ($metal_fields as $field => $label): ?>
                    <?php ma_select_card('metal_' . $i++, $field, $label, $opsi_deteksi, 'metal'); ?>
                <?php endforeach; ?>
            </div>

            <!-- pesan pilih modul -->
            <div id="pesanPilihModul" class="ma-note">
                <i class="bx bx-info-circle"></i>
                Pilih modul QC untuk mengatur standar audit.
            </div>
            <div id="addError" class="alert alert-danger ma-error" role="alert"></div>

            <div class="app-form-actions">
                <button type="submit" id="btnSimpanAudit" class="btn btn-primary" style="display:none">
                    <i class="bx bx-save"></i> Simpan aturan audit
                </button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<!-- ================= DAFTAR ATURAN ================= -->
<div class="col-lg-7 mb-4">
    <div class="card app-card">
        <div class="app-card-header">
            <h5 class="app-title">DAFTAR ATURAN MASTER AUDIT</h5>
        </div>

        <div class="app-card-body">
            <!-- ringkasan -->
            <div class="app-summary">
                <div class="summary-item">Total aturan <b><?= (int) $total_aturan ?></b></div>
                <div class="summary-item">Aturan aktif <b><?= (int) $total_aktif ?></b></div>
                <div class="summary-item">Aturan nonaktif <b><?= $total_nonaktif ?></b></div>
            </div>

            <!-- toolbar -->
            <div class="app-toolbar">
                <div class="app-toolbar-left">
                    <form method="get" action="<?= base_url('master_audit') ?>" class="app-field" id="formFilter">
                        <select name="module" id="filter_module" class="app-input">
                            <option value="">Semua modul</option>
                            <?php foreach ($module_list as $table_name => $nama_form): ?>
                                <option value="<?= html_escape($table_name) ?>" <?= $selected_module === $table_name ? 'selected' : '' ?>>
                                    <?= html_escape($nama_form) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (!empty($selected_module)): ?>
                            <a href="<?= base_url('master_audit') ?>" class="btn btn-secondary btn-sm" title="Reset filter">
                                <i class="bx bx-x"></i> Reset
                            </a>
                        <?php endif; ?>
                    </form>
                </div>

                <div class="app-toolbar-right">
                    <input type="search" id="searchBox" class="app-input app-search" placeholder="Cari modul atau kolom...">
                </div>
            </div>

            <!-- tabel -->
            <div class="app-table-area">
                <table class="table" id="dataTable">
                    <thead>
                        <tr>
                            <th>Modul</th>
                            <th>Kolom</th>
                            <th>Standar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($master_audit as $item): ?>
                            <?php
                            $is_active = (int) $item->is_active === 1;
                            $has_range = $item->standard_min !== null || $item->standard_max !== null;
                            $has_value = $item->standard_value !== null && $item->standard_value !== '';
                            $is_ruang  = $item->form_type === 'keb_produksi';

                            $label_kolom = ($is_ruang && $item->field_name === 'kondisi')
                            ? 'Kondisi Kebersihan Ruang'
                            : ($field_label[$item->field_name] ?? ucwords(str_replace('_', ' ', $item->field_name)));

                            $tampil_nilai = $is_ruang
                            ? ($kondisi_ruang_options[$item->standard_value] ?? $item->standard_value)
                            : ($item->form_type === 'peneraan_termo' ? $item->standard_value : format_standard($item->standard_value));

                                        // data umum untuk tombol edit
                            $edit_attr = 'data-uuid="' . html_escape($item->uuid) . '"'
                            . ' data-field="' . html_escape($item->field_name) . '"'
                            . ' data-label="' . html_escape($label_kolom) . '"'
                            . ' data-value="' . html_escape($item->standard_value) . '"'
                            . ' data-active="' . ($is_active ? '1' : '0') . '"';
                            ?>
                            <tr class="<?= $is_active ? '' : 'is-inactive' ?>">
                                <td><?= html_escape($module_list[$item->form_type] ?? $item->form_type) ?></td>
                                <td><?= html_escape($label_kolom) ?></td>
                                <td class="text-center">
                                    <?php if ($has_range): ?>
                                        <span class="ma-tag">
                                            <?= $item->standard_min !== null ? html_escape(format_standard($item->standard_min)) : '−∞' ?>
                                            s.d.
                                            <?= $item->standard_max !== null ? html_escape(format_standard($item->standard_max)) : '+∞' ?>
                                        </span>
                                    <?php endif; ?>

                                    <?php if ($has_value): ?>
                                        <span class="ma-tag"><?= html_escape($tampil_nilai) ?></span>
                                    <?php endif; ?>

                                    <?php if (!$has_range && !$has_value): ?>
                                        <span class="text-muted">Belum ditentukan</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="status-badge static <?= $is_active ? 'status-1' : 'status-0' ?>"><?= $is_active ? 'Aktif' : 'Nonaktif' ?></span>
                                </td>
                                <td class="text-center">
                                    <div class="action-group">
                                        <?php if ($item->form_type === 'pem_sanitasi'): ?>
                                            <button type="button" class="btn btn-warning btn-sm btn-icon btn-edit-sanitasi" <?= $edit_attr ?> title="Edit">
                                                <i class="bx bx-edit"></i>
                                            </button>
                                        <?php elseif ($is_ruang): ?>
                                            <button type="button" class="btn btn-warning btn-sm btn-icon btn-edit-keb-produksi" <?= $edit_attr ?> title="Edit">
                                                <i class="bx bx-edit"></i>
                                            </button>
                                        <?php elseif ($item->form_type === 'kondisi_kerja'): ?>
                                            <button type="button" class="btn btn-warning btn-sm btn-icon btn-edit-kondisi-kerja" <?= $edit_attr ?> title="Edit">
                                                <i class="bx bx-edit"></i>
                                            </button>
                                        <?php elseif ($item->form_type === 'peneraan_termo'): ?>
                                            <button type="button" class="btn btn-warning btn-sm btn-icon btn-edit-peneraan-termo" <?= $edit_attr ?> title="Edit">
                                                <i class="bx bx-edit"></i>
                                            </button>
                                        <?php elseif ($item->form_type === 'pem_pengayakan'): ?>
                                            <button type="button" class="btn btn-warning btn-sm btn-icon btn-edit-pengayakan" <?= $edit_attr ?> title="Edit">
                                                <i class="bx bx-edit"></i>
                                            </button>
                                        <?php elseif ($item->form_type === 'metal'): ?>
                                            <button type="button" class="btn btn-warning btn-sm btn-icon btn-edit-metal" <?= $edit_attr ?> title="Edit">
                                                <i class="bx bx-edit"></i>
                                            </button>
                                        <?php else: ?>
                                            <a href="<?= base_url('master_audit/edit/' . rawurlencode($item->uuid)) ?>" class="btn btn-warning btn-sm btn-icon" title="Edit">
                                                <i class="bx bx-edit"></i>
                                            </a>
                                        <?php endif; ?>

                                        <?php if ($is_active): ?>
                                            <?= form_open('master_audit/nonaktifkan/' . rawurlencode($item->uuid), ['class' => 'ma-inline', 'onsubmit' => "return confirm('Nonaktifkan aturan ini?')"]) ?>
                                            <button type="submit" class="btn btn-secondary btn-sm btn-icon" title="Nonaktifkan">
                                                <i class="bx bx-block"></i>
                                            </button>
                                            <?= form_close() ?>
                                        <?php endif; ?>

                                        <?= form_open('master_audit/hapus/' . rawurlencode($item->uuid), ['class' => 'ma-inline', 'onsubmit' => "return confirm('Yakin ingin menghapus aturan audit ini secara permanen?')"]) ?>
                                        <button type="submit" class="btn btn-danger btn-sm btn-icon" title="Hapus">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                        <?= form_close() ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Informasi penerapan -->
    <div class="card app-card mt-3">
        <div class="app-card-header">
            <h5 class="app-title">INFORMASI PENERAPAN ATURAN</h5>
        </div>
        <div class="app-card-body">
            <div class="ma-info">
                <i class="bx bx-slider-alt"></i>
                <div><b>Standar pilihan</b><p>Menentukan nilai yang dianggap sesuai standar, misalnya Sesuai / Tidak Sesuai pada Sanitasi atau kondisi 0–6 pada Kebersihan Ruang Produksi.</p></div>
            </div>
            <div class="ma-info">
                <i class="bx bx-check-circle"></i>
                <div><b>Parameter aktif</b><p>Hanya parameter yang dicentang dan tersimpan sebagai aturan aktif yang digunakan dalam penerapan audit.</p></div>
            </div>
            <div class="ma-info">
                <i class="bx bx-shield-quarter"></i>
                <div><b>Data asli tetap aman</b><p>Penerapan audit harus dibatasi pada salinan audit, bukan data produksi asli.</p></div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>

<!-- ================= MODAL EDIT SANITASI ================= -->
<div class="modal fade app-modal" id="modalEditSanitasi" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <?= form_open('master_audit/edit_sanitasi', ['id' => 'formEditSanitasi', 'class' => 'app-form', 'novalidate' => 'novalidate']) ?>
            <div class="modal-header">
                <h5 class="modal-title"><i class="bx bx-edit"></i> Edit konfigurasi Sanitasi</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <?php foreach ($parameter_sanitasi as $field => $parameter): ?>
                    <div class="ma-param" id="editSanitasiCard">
                        <div class="ma-param__head">
                            <div>
                                <div class="ma-param__title"><?= html_escape($parameter['label']) ?></div>
                                <code class="ma-code"><?= html_escape($field) ?></code>
                            </div>
                            <?= ma_switch('items[sanitasi_0][enabled]', '', 'edit_aktif_sanitasi') ?>
                        </div>
                        <input type="hidden" name="items[sanitasi_0][field_name]" value="<?= html_escape($field) ?>">
                        <div class="app-form-group">
                            <label for="edit_std_handbasin">Standar</label>
                            <select id="edit_std_handbasin" name="items[sanitasi_0][standard_value]" class="form-control" disabled>
                                <option value="">Pilih standar</option>
                                <?php foreach ($parameter['options'] as $option): ?>
                                    <option value="<?= html_escape($option) ?>"><?= html_escape($option) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div id="editSanitasiError" class="alert alert-danger ma-error"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="bx bx-x"></i> Batal</button>
                <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Simpan perubahan</button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<div class="modal fade app-modal" id="modalEditPengayakan" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <?= form_open('master_audit/edit_pengayakan', ['id' => 'formEditPengayakan', 'class' => 'app-form', 'novalidate' => 'novalidate']) ?>
            <div class="modal-header">
                <h5 class="modal-title"><i class="bx bx-edit"></i> Edit Pemeriksaan Pengayakan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="uuid" id="edit_pengayakan_uuid">
                <input type="hidden" name="field_name" id="edit_pengayakan_field">
                <div class="ma-param" id="editPengayakanCard">
                    <div class="ma-param__head">
                        <div>
                            <div class="ma-param__title" id="edit_pengayakan_label">Parameter</div>
                            <code class="ma-code" id="edit_pengayakan_code"></code>
                        </div>
                        <?= ma_switch('enabled', '', 'edit_pengayakan_enabled') ?>
                    </div>
                    <div class="app-form-group">
                        <label>Standar</label>
                        <select name="standard_value" id="edit_pengayakan_select" class="form-control" disabled style="display:none">
                            <option value="">Pilih standar</option>
                            <option value="Oke">Oke</option>
                            <option value="Tidak Oke">Tidak Oke</option>
                        </select>
                        <input type="number" step="1" min="0" name="standard_value" id="edit_pengayakan_number" class="form-control" disabled placeholder="Contoh: 0">
                    </div>
                </div>
                <div id="editPengayakanError" class="alert alert-danger ma-error"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="bx bx-x"></i> Batal</button>
                <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Simpan perubahan</button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<!-- ================= MODAL EDIT KEBERSIHAN RUANG PRODUKSI ================= -->
<?php ma_edit_modal('KebProduksi', 'Edit Kebersihan Ruang Produksi', 'master_audit/edit_kebproduksi', 'keb_produksi', $kondisi_ruang_options); ?>
<?php ma_edit_modal('KondisiKerja', 'Edit Kondisi Kerja', 'master_audit/edit_kondisikerja', 'kondisi_kerja', $opsi_ok); ?>
<?php ma_edit_modal('PeneraanTermo', 'Edit Peneraan Termo', 'master_audit/edit_peneraantermo', 'peneraan_termo', [], true); ?>
<?php ma_edit_modal('Metal', 'Edit Metal Detector', 'master_audit/edit_metal', 'metal', $opsi_deteksi); ?>

<script>
    $(document).ready(function () {
        'use strict';

        var SAVING_HTML = '<i class="bx bx-loader-alt bx-spin"></i> Menyimpan...';

        // ================= DATATABLE =================
        var table = $('#dataTable').DataTable({
            dom: 'r<"table-box"t><"dt-footer"<"dt-footer-left"li><"dt-footer-right"p>>',
            pageLength: 5,
            lengthMenu: [5, 10, 20, 50, 100],
            ordering: true,
            order: [],
            searching: true,
            language: {
                processing: "Memuat data...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                emptyTable: "Belum ada aturan audit",
                zeroRecords: "Data tidak ditemukan",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "→",
                    previous: "←"
                }
            },
            columnDefs: [
                { orderable: false, targets: [4] },
                { className: 'text-center', targets: [2, 3, 4] }
            ]
        });

        $('#searchBox').on('input', function () {
            table.search(this.value).draw();
        });

        $('#filter_module').on('change', function () {
            $('#formFilter').trigger('submit');
        });

        // ================= HELPER =================
        function showError($box, message) { $box.text(message).stop(true, true).slideDown(120); }
        function clearError($box) { $box.hide().text(''); }

        // Set nilai select lalu beri tahu dropdown kustom (cb-select) lewat event change
        function setSelect($el, value, disabled) {
            $el.val(value);
            if (disabled !== undefined) { $el.prop('disabled', disabled); }
            $el.trigger('change');
        }

        // Pasangan switch + select untuk form tambah
// bindToggle
        function bindToggle(enabledSel) {
            $(document).on('change', enabledSel, function () {
                var aktif = $(this).is(':checked');
                var $card = $(this).closest('.ma-param');
                $card.toggleClass('active', aktif);
                var $v = $card.find('select, .ma-num');
                if (aktif) { setSelect($v, $v.val(), false); $v.trigger('focus'); }
                else { setSelect($v, '', true); $v.removeClass('is-invalid'); }
            });
        }
        bindToggle('.sanitasi-enabled');
        bindToggle('.keb-produksi-enabled');
        bindToggle('.kondisi-kerja-enabled');
        bindToggle('.peneraan-termo-enabled');
        bindToggle('.pengayakan-enabled');
        bindToggle('.metal-enabled');

        // ================= FORM TAMBAH =================
        var $formAdd   = $('#formMasterAudit');
        var $formType  = $('#form_type');
        var $addError  = $('#addError');
        var $btnSimpan = $('#btnSimpanAudit');

        function syncSelectCards(containerSel, enabledSel, valueSel, show) {
            $(containerSel).toggle(show);
            $(containerSel + ' .ma-param').each(function () {
                var $card = $(this);
                var aktif = $card.find(enabledSel).is(':checked') && show;
                $card.toggleClass('active', aktif);
                $card.find(valueSel).prop('disabled', !aktif).trigger('change');
            });
        }

        function toggleModul() {
            var modul = $formType.val();
            var tersedia = ['pem_sanitasi', 'keb_produksi', 'kondisi_kerja', 'peneraan_termo', 'pem_pengayakan', 'metal'].indexOf(modul) !== -1;

            if (!modul) {
                $('#pesanPilihModul').html('<i class="bx bx-info-circle"></i> Pilih modul QC yang ingin dikonfigurasi untuk mengatur standar nilai audit sesuai parameter masing-masing modul.');
            } else if (!tersedia) {
                $('#pesanPilihModul').html('<i class="bx bx-error-circle"></i> Modul yang kamu pilih belum tersedia, mohon menghubungi developer untuk penambahan modul yang diinginkan.');
            }

            $('#pesanPilihModul').toggle(!tersedia);
            $btnSimpan.toggle(tersedia);
            clearError($addError);

            syncSelectCards('#parameterSanitasi', '.sanitasi-enabled', '.sanitasi-value', modul === 'pem_sanitasi');
            syncSelectCards('#parameterKebProduksi', '.keb-produksi-enabled', '.keb-produksi-value', modul === 'keb_produksi');
            syncSelectCards('#parameterKondisiKerja', '.kondisi-kerja-enabled', '.kondisi-kerja-value', modul === 'kondisi_kerja');
            syncSelectCards('#parameterPeneraanTermo', '.peneraan-termo-enabled', '.peneraan-termo-value', modul === 'peneraan_termo');
            syncSelectCards('#parameterPengayakan', '.pengayakan-enabled', '.pengayakan-value', modul === 'pem_pengayakan');
            syncSelectCards('#parameterMetal', '.metal-enabled', '.metal-value', modul === 'metal');
        }

        $formType.on('change', toggleModul);

        // Validasi: kembalikan true bila valid
        function validateSelectModule(containerSel, enabledSel, valueSel, allowed, msgNone, msgInvalid) {
            var $checked = $(containerSel + ' ' + enabledSel + ':checked');
            if (!$checked.length) { showError($addError, msgNone); return false; }

            var invalid = false;
// validateSelectModule
            $checked.each(function () {
                var $nilai = $(this).closest('.ma-param').find('select');
                if (allowed.indexOf($nilai.val()) === -1) { invalid = true; $nilai.addClass('is-invalid'); }
                else { $nilai.removeClass('is-invalid'); }
            });
            if (invalid) { showError($addError, msgInvalid); return false; }
            return true;
        }

        $formAdd.on('submit', function (e) {
            clearError($addError);
            var modul = $formType.val();
            var ok = true;

            if (modul === 'pem_sanitasi') {
                ok = validateSelectModule('#parameterSanitasi', '.sanitasi-enabled', '.sanitasi-value',
                    ['Sesuai', 'Tidak Sesuai'],
                    'Aktifkan parameter Sanitasi terlebih dahulu.',
                    'Pilih standar Sanitasi: Sesuai atau Tidak Sesuai.');
            } else if (modul === 'keb_produksi') {
                ok = validateSelectModule('#parameterKebProduksi', '.keb-produksi-enabled', '.keb-produksi-value',
                    ['0', '1', '2', '3', '4', '5', '6'],
                    'Aktifkan parameter Kondisi Kebersihan Ruang terlebih dahulu.',
                    'Pilih standar kondisi kebersihan ruang.');
            } else if (modul === 'kondisi_kerja') {
                ok = validateSelectModule('#parameterKondisiKerja', '.kondisi-kerja-enabled', '.kondisi-kerja-value',
                    ['Ok', 'Tidak Ok'],
                    'Aktifkan minimal satu parameter Kondisi Kerja.',
                    'Pilih standar: Ok atau Tidak Ok.');
            } else if (modul === 'peneraan_termo') {
                var $n = $('#parameterPeneraanTermo .peneraan-termo-value');
                if (!$('#parameterPeneraanTermo .peneraan-termo-enabled:checked').length) {
                    showError($addError, 'Aktifkan parameter Hasil Tera terlebih dahulu.');
                    ok = false;
                } else if (!/^-?\d+(\.\d)?$/.test($.trim($n.val()))) {
                    showError($addError, 'Isi standar Hasil Tera dengan angka 1 angka di belakang koma, misalnya 0.5');
                    $n.addClass('is-invalid');
                    ok = false;
                } else {
                    $n.removeClass('is-invalid');
                }
            } else if (modul === 'pem_pengayakan') {
                var $ppChecked = $('#parameterPengayakan .pengayakan-enabled:checked');
                if (!$ppChecked.length) {
                    showError($addError, 'Aktifkan minimal satu parameter Pemeriksaan Pengayakan.');
                    ok = false;
                } else {
                    var salah = [];
                    $ppChecked.each(function () {
                        var $card = $(this).closest('.ma-param');
                        var f     = $card.find('input[name$="[field_name]"]').val();
                        var $v    = $card.find('.pengayakan-value');
                        var v     = $.trim($v.val());

                        // fallback untuk dropdown kustom: ambil teks pilihan yang tampil
                        if (v === '' && f === 'kondisi_screen_ayakan') {
                            var tampil = $.trim($card.find('.app-form-group').text());
                            if (/Tidak Oke/.test(tampil))      { v = 'Tidak Oke'; }
                            else if (/\bOke\b/.test(tampil))   { v = 'Oke'; }
                            if (v !== '') { $v.val(v); }
                        }

                        var valid = f === 'kondisi_screen_ayakan'
                        ? ['Oke', 'Tidak Oke'].indexOf(v) !== -1
                        : /^\d+$/.test(v);
                        $v.toggleClass('is-invalid', !valid);
                        if (!valid) { salah.push(f + ' = "' + v + '"'); }
                    });
                    if (salah.length) {
                        ok = false;
                        showError($addError, 'Standar tidak valid: ' + salah.join(', '));
                    }
                }
            } else if (modul === 'metal') {
                ok = validateSelectModule('#parameterMetal', '.metal-enabled', '.metal-value',
                    ['terdeteksi', 'tidak terdeteksi'],
                    'Aktifkan minimal satu parameter Metal Detector.',
                    'Pilih standar: Terdeteksi atau Tidak Terdeteksi.');
            } else {
                ok = false;
            }

            if (!ok) { e.preventDefault(); return; }
            $btnSimpan.prop('disabled', true).html(SAVING_HTML);
        });

            // ================= MODAL EDIT SANITASI =================
$(document).on('click', '.btn-edit-sanitasi', function () {
    var $btn  = $(this);
    var aktif = String($btn.data('active')) === '1';

    $('#editSanitasiError').hide().text('');
    $('#edit_aktif_sanitasi').prop('checked', aktif);
    setSelect($('#edit_std_handbasin'), String($btn.data('value')), !aktif);
    $('#editSanitasiCard').toggleClass('active', aktif);
    $('#modalEditSanitasi').modal('show');
});

$('#edit_aktif_sanitasi').on('change', function () {
    var aktif = $(this).is(':checked');
    var $v = $('#edit_std_handbasin');

    $('#editSanitasiCard').toggleClass('active', aktif);
    if (aktif) { setSelect($v, $v.val(), false); $v.trigger('focus'); }
    else { setSelect($v, '', true); }
});

$('#formEditSanitasi').on('submit', function (e) {
    var aktif  = $('#edit_aktif_sanitasi').is(':checked');
    var nilai  = $('#edit_std_handbasin').val();
    var $error = $('#editSanitasiError');

    $error.hide().text('');

    if (aktif && ['Sesuai', 'Tidak Sesuai'].indexOf(nilai) === -1) {
        e.preventDefault();
        showError($error, 'Pilih standar Sanitasi terlebih dahulu.');
        $('#edit_std_handbasin').trigger('focus');
        return;
    }
    if (!aktif && !confirm('Nonaktifkan aturan Sanitasi ini?')) {
        e.preventDefault();
        return;
    }
    $(this).find('button[type="submit"]').prop('disabled', true).html(SAVING_HTML);
});

        // ================= MODAL EDIT KEBERSIHAN RUANG PRODUKSI =================
var $kpEnabled = $('#edit_keb_produksi_enabled');
var $kpValue   = $('#edit_keb_produksi_value');
var $kpCard    = $('#editKebProduksiCard');
var $kpError   = $('#editKebProduksiError');

$(document).on('click', '.btn-edit-keb-produksi', function () {
    var $btn  = $(this);
    var aktif = String($btn.data('active')) === '1';

    $('#edit_keb_produksi_uuid').val($btn.data('uuid'));
    $('#edit_keb_produksi_field').val($btn.data('field'));
    $('#edit_keb_produksi_label').text($btn.data('label'));
    $('#edit_keb_produksi_code').text($btn.data('field'));

    $kpEnabled.prop('checked', aktif);
    setSelect($kpValue, String($btn.data('value')), !aktif);
    $kpCard.toggleClass('active', aktif);
    $kpError.hide().text('');
    $('#modalEditKebProduksi').modal('show');
});

$kpEnabled.on('change', function () {
    var aktif = $(this).is(':checked');
    $kpCard.toggleClass('active', aktif);
    if (aktif) { setSelect($kpValue, $kpValue.val(), false); $kpValue.trigger('focus'); }
    else { setSelect($kpValue, '', true); }
});

$('#formEditKebProduksi').on('submit', function (e) {
    var aktif = $kpEnabled.is(':checked');
    $kpError.hide().text('');

    if (aktif && ['0', '1', '2', '3', '4', '5', '6'].indexOf($kpValue.val()) === -1) {
        e.preventDefault();
        showError($kpError, 'Pilih standar kondisi kebersihan ruang.');
        $kpValue.trigger('focus');
        return;
    }
    if (!aktif && !confirm('Nonaktifkan aturan Kebersihan Ruang ini?')) {
        e.preventDefault();
        return;
    }
    $(this).find('button[type="submit"]').prop('disabled', true).html(SAVING_HTML);
});

        // ================= MODAL EDIT KONDISI KERJA =================
var $kkEnabled = $('#edit_kondisi_kerja_enabled');
var $kkValue   = $('#edit_kondisi_kerja_value');
var $kkCard    = $('#editKondisiKerjaCard');
var $kkError   = $('#editKondisiKerjaError');

$(document).on('click', '.btn-edit-kondisi-kerja', function () {
    var $btn  = $(this);
    var aktif = String($btn.data('active')) === '1';

    $('#edit_kondisi_kerja_uuid').val($btn.data('uuid'));
    $('#edit_kondisi_kerja_field').val($btn.data('field'));
    $('#edit_kondisi_kerja_label').text($btn.data('label'));
    $('#edit_kondisi_kerja_code').text($btn.data('field'));

    $kkEnabled.prop('checked', aktif);
    setSelect($kkValue, String($btn.data('value')), !aktif);
    $kkCard.toggleClass('active', aktif);
    $kkError.hide().text('');
    $('#modalEditKondisiKerja').modal('show');
});

$kkEnabled.on('change', function () {
    var aktif = $(this).is(':checked');
    $kkCard.toggleClass('active', aktif);
    if (aktif) { setSelect($kkValue, $kkValue.val(), false); $kkValue.trigger('focus'); }
    else { setSelect($kkValue, '', true); }
});

$('#formEditKondisiKerja').on('submit', function (e) {
    var aktif = $kkEnabled.is(':checked');
    $kkError.hide().text('');

    if (aktif && ['Ok', 'Tidak Ok'].indexOf($kkValue.val()) === -1) {
        e.preventDefault();
        showError($kkError, 'Pilih standar Ok atau Tidak Ok.');
        $kkValue.trigger('focus');
        return;
    }
    if (!aktif && !confirm('Nonaktifkan aturan Kondisi Kerja ini?')) {
        e.preventDefault();
        return;
    }
    $(this).find('button[type="submit"]').prop('disabled', true).html(SAVING_HTML);
});

        // ================= MODAL EDIT PENERAAN THERMOMETER =================
var $ptEnabled = $('#edit_peneraan_termo_enabled');
var $ptValue   = $('#edit_peneraan_termo_value');
var $ptCard    = $('#editPeneraanTermoCard');
var $ptError   = $('#editPeneraanTermoError');

$(document).on('click', '.btn-edit-peneraan-termo', function () {
    var $btn  = $(this);
    var aktif = String($btn.data('active')) === '1';

    $('#edit_peneraan_termo_uuid').val($btn.data('uuid'));
    $('#edit_peneraan_termo_field').val($btn.data('field'));
    $('#edit_peneraan_termo_label').text($btn.data('label'));
    $('#edit_peneraan_termo_code').text($btn.data('field'));

    $ptEnabled.prop('checked', aktif);
    setSelect($ptValue, String($btn.attr('data-value')), !aktif);
    $ptCard.toggleClass('active', aktif);
    $ptError.hide().text('');
    $('#modalEditPeneraanTermo').modal('show');
});

$ptEnabled.on('change', function () {
    var aktif = $(this).is(':checked');
    $ptCard.toggleClass('active', aktif);
    if (aktif) { setSelect($ptValue, $ptValue.val(), false); $ptValue.trigger('focus'); }
    else { setSelect($ptValue, '', true); }
});

$('#formEditPeneraanTermo').on('submit', function (e) {
    var aktif = $ptEnabled.is(':checked');
    $ptError.hide().text('');

    if (aktif && !/^-?\d+(\.\d)?$/.test($.trim($ptValue.val()))) {
        e.preventDefault();
        showError($ptError, 'Isi standar dengan angka 1 angka di belakang koma, misalnya 0.5');
        $ptValue.trigger('focus');
        return;
    }
    if (!aktif && !confirm('Nonaktifkan aturan Peneraan Termo ini?')) {
        e.preventDefault();
        return;
    }
    $(this).find('button[type="submit"]').prop('disabled', true).html(SAVING_HTML);
});

document.querySelectorAll('.peneraan-termo-value').forEach(function(input) {
    input.addEventListener('input', function() {
        const alertMsg = this.parentElement.querySelector('.peneraan-termo-alert');

        if (parseFloat(this.value) > 0.4) {
            alertMsg.style.display = 'block';
            this.classList.add('is-invalid');
        } else {
            alertMsg.style.display = 'none';
            this.classList.remove('is-invalid');
        }
    });
});

        // ================= MODAL EDIT PENGAYAKAN =================
var $ppEnabled = $('#edit_pengayakan_enabled');
var $ppSelect  = $('#edit_pengayakan_select');
var $ppNumber  = $('#edit_pengayakan_number');
var $ppCard    = $('#editPengayakanCard');
var $ppError   = $('#editPengayakanError');

function ppCurrent() {
    return $('#edit_pengayakan_field').val() === 'kondisi_screen_ayakan' ? $ppSelect : $ppNumber;
}

$(document).on('click', '.btn-edit-pengayakan', function () {
    var $btn  = $(this);
    var aktif = String($btn.data('active')) === '1';
    var isSel = $btn.data('field') === 'kondisi_screen_ayakan';

    $('#edit_pengayakan_uuid').val($btn.data('uuid'));
    $('#edit_pengayakan_field').val($btn.data('field'));
    $('#edit_pengayakan_label').text($btn.data('label'));
    $('#edit_pengayakan_code').text($btn.data('field'));

    $ppSelect.toggle(isSel).prop('disabled', true);
    $ppNumber.toggle(!isSel).prop('disabled', true);
    ppCurrent().val(String($btn.attr('data-value'))).prop('disabled', !aktif).trigger('change');

    $ppEnabled.prop('checked', aktif);
    $ppCard.toggleClass('active', aktif);
    $ppError.hide().text('');
    $('#modalEditPengayakan').modal('show');
});

$ppEnabled.on('change', function () {
    var aktif = $(this).is(':checked');
    var $v = ppCurrent();
    $ppCard.toggleClass('active', aktif);
    if (aktif) { $v.prop('disabled', false).trigger('focus'); }
    else { $v.val('').prop('disabled', true); }
    $v.trigger('change');
});

$('#formEditPengayakan').on('submit', function (e) {
    var aktif = $ppEnabled.is(':checked');
    var v     = $.trim(ppCurrent().val());
    var isSel = $('#edit_pengayakan_field').val() === 'kondisi_screen_ayakan';
    $ppError.hide().text('');

    if (aktif && (isSel ? ['Oke', 'Tidak Oke'].indexOf(v) === -1 : !/^\d+$/.test(v))) {
        e.preventDefault();
        showError($ppError, isSel ? 'Pilih standar Oke atau Tidak Oke.' : 'Isi standar dengan angka bulat.');
        return;
    }
    if (!aktif && !confirm('Nonaktifkan aturan Pengayakan ini?')) {
        e.preventDefault();
        return;
    }
    $(this).find('button[type="submit"]').prop('disabled', true).html(SAVING_HTML);
});

// ================= MODAL EDIT METAL =================
var $mtEnabled = $('#edit_metal_enabled');
var $mtValue   = $('#edit_metal_value');
var $mtCard    = $('#editMetalCard');
var $mtError   = $('#editMetalError');

$(document).on('click', '.btn-edit-metal', function () {
    var $btn  = $(this);
    var aktif = String($btn.data('active')) === '1';

    $('#edit_metal_uuid').val($btn.data('uuid'));
    $('#edit_metal_field').val($btn.data('field'));
    $('#edit_metal_label').text($btn.data('label'));
    $('#edit_metal_code').text($btn.data('field'));

    $mtEnabled.prop('checked', aktif);
    setSelect($mtValue, String($btn.attr('data-value')), !aktif);
    $mtCard.toggleClass('active', aktif);
    $mtError.hide().text('');
    $('#modalEditMetal').modal('show');
});

$mtEnabled.on('change', function () {
    var aktif = $(this).is(':checked');
    $mtCard.toggleClass('active', aktif);
    if (aktif) { setSelect($mtValue, $mtValue.val(), false); $mtValue.trigger('focus'); }
    else { setSelect($mtValue, '', true); }
});

$('#formEditMetal').on('submit', function (e) {
    var aktif = $mtEnabled.is(':checked');
    $mtError.hide().text('');

    if (aktif && ['terdeteksi', 'tidak terdeteksi'].indexOf($mtValue.val()) === -1) {
        e.preventDefault();
        showError($mtError, 'Pilih standar Terdeteksi atau Tidak Terdeteksi.');
        return;
    }
    if (!aktif && !confirm('Nonaktifkan aturan Metal Detector ini?')) {
        e.preventDefault();
        return;
    }
    $(this).find('button[type="submit"]').prop('disabled', true).html(SAVING_HTML);
});
        // ================= NOTIFIKASI =================
setTimeout(function () {
    $('.flash-alert').fadeOut();
}, 3000);

        // Inisialisasi
toggleModul();
});
</script>