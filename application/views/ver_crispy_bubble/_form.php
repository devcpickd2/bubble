<?php
/**
 * Form Verifikasi Crispy Bubble (dipakai Tambah dan Edit).
 * $row = null (tambah) atau baris ver_crispy_bubble (edit).
 * Format data yang dikirim sama dengan kolom tabel lama.
 */
$this->load->library('cb_form_schema');
$edit   = !empty($row);
$audit  = $edit && (int) $row->is_audit === 1;
$steps  = $this->cb_form_schema->steps();
$val    = function ($f, $default = '') use ($row, $edit) {
    return $edit ? (string) $row->$f : $default;
};
$shifts = array('1' => 'Shift 1', '2' => 'Shift 2', '3' => 'Shift 3', '1, 2' => 'Shift 1 dan 2', '1, 3' => 'Shift 1 dan 3', '2, 3' => 'Shift 2 dan 3');
if ($val('shift') !== '' && !isset($shifts[$val('shift')])) {
    $shifts[$val('shift')] = 'Shift ' . $val('shift');
}
$params = $this->cb_form_schema->params();
$kolom  = array('raw_material');
foreach ($params as $key => $def) {
    $kolom = array_merge($kolom, $def['columns'] ?: array($key));
}
$nilai = array();
foreach ($kolom as $k) {
    $nilai[$k] = $val($k);
}
$json = function ($v) {
    return json_encode($v, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
};
$jenis  = array_map('trim', explode(',', $val('jenis_produk')));
$judul  = $edit ? ($audit ? 'EDIT DATA AUDIT' : 'EDIT') : 'TAMBAH';
$kembali = base_url($audit ? 'ver_crispy_bubble/audit' : 'ver_crispy_bubble');
?>
<style>
    .cb-steps { display:flex; flex-wrap:wrap; gap:6px; margin-bottom:16px; }
    .cb-steps button { border:1px solid #d0d5dd; background:#fff; color:#344054; border-radius:20px; padding:5px 12px; font-size:13px; }
    .cb-steps button.active { background:#2563eb; border-color:#2563eb; color:#fff; }
    .cb-pane { display:none; } .cb-pane.active { display:block; }
    .cb-scroll { overflow-x:auto; }
    .cb-table th, .cb-table td { vertical-align:middle; min-width:170px; }
    .cb-table th:first-child, .cb-table td:first-child { position:sticky; left:0; background:#fff; color:#344054; min-width:150px; z-index:1; }
    .cb-samples { display:grid; grid-template-columns:repeat(3, minmax(64px, 1fr)); gap:4px; }
    .cb-table input[type=checkbox] { width:22px; height:22px; }
    .cb-bad { border-color:#dc2626 !important; background:#fef2f2 !important; }
    .cb-hint { display:block; font-weight:400; font-size:11px; color:#667085; }
</style>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card app-card">
            <div class="app-card-header">
                <h5 class="app-title"><?= $judul ?> VERIFIKASI PROSES PRODUKSI</h5>
                <div class="app-actions">
                    <?php if (can_access('can access edit button')): ?>
                        <a href="<?= base_url('master_produk_cb') ?>" class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener">Master Produk</a>
                    <?php endif; ?>
                    <a href="<?= $kembali ?>" class="btn btn-secondary btn-sm"><i class="bx bx-arrow-back"></i> Kembali</a>
                </div>
            </div>

            <div class="app-card-body">
                <?php if ($this->session->flashdata('error_msg')): ?>
                    <div class="alert alert-danger"><?= html_escape($this->session->flashdata('error_msg')) ?></div>
                <?php endif; ?>
                <div class="alert alert-warning d-none" id="cbWarning"></div>

                <form id="cbForm" action="<?= base_url($edit ? 'ver_crispy_bubble/update' : 'ver_crispy_bubble/tambah') ?>" method="post" enctype="multipart/form-data" novalidate>
                    <?php if ($edit): ?>
                        <input type="hidden" name="uuid" value="<?= html_escape($row->uuid) ?>">
                        <?php // kolom yang tidak tampil di form tetap dipertahankan nilainya
                        $simpan = array('kadar_air_produk');
                        foreach (array('rasa', 'aroma', 'tekstur', 'warna') as $s) {
                            for ($i = 5; $i <= 12; $i++) { $simpan[] = $s . '_' . $i; }
                        }
                    foreach ($simpan as $k): ?>
                        <input type="hidden" name="<?= $k ?>" value="<?= html_escape($val($k)) ?>">
                    <?php endforeach; ?>
                <?php endif; ?>
                <div id="cbHidden"></div>

                <div class="cb-steps">
                    <?php $n = 0; foreach ($steps as $key => $label): $n++; ?>
                    <button type="button" data-step="<?= $key ?>"><?= $n ?>. <?= $label ?></button>
                <?php endforeach; ?>
            </div>

            <?php foreach ($steps as $key => $label): ?>
                <div class="cb-pane" data-pane="<?= $key ?>">
                    <h6><?= $label ?></h6>
                    <?php if ($key === 'info'): ?>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Produksi *</label>
                                <input type="date" name="date" id="cbDate" class="form-control" value="<?= html_escape($val('date', date('Y-m-d'))) ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Shift *</label>
                                <select name="shift" id="cbShift" class="form-control">
                                    <option value="">-- Pilih shift --</option>
                                    <?php foreach ($shifts as $v => $t): ?>
                                        <option value="<?= html_escape($v) ?>" <?= $val('shift') === (string) $v ? 'selected' : '' ?>><?= html_escape($t) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Produk *</label>
                                <select name="nama_produk" id="cbProduk" class="form-control"></select>
                                <small class="text-muted">Isian di tahap berikutnya mengikuti master produk.</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jumlah Batch</label>
                                <select id="cbBatch" class="form-control"></select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenis Produk (Batch 1-2)</label>
                                <input type="text" id="cbJenisA" class="form-control" placeholder="mis. Bubble" value="<?= html_escape(isset($jenis[0]) ? $jenis[0] : '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenis Produk (Batch 3-4)</label>
                                <input type="text" id="cbJenisB" class="form-control" placeholder="Isi bila ada batch 3 atau 4" value="<?= html_escape(isset($jenis[1]) ? $jenis[1] : '') ?>">
                            </div>
                        </div>
                        <input type="hidden" name="jenis_produk" id="cbJenis">
                    <?php elseif ($key === 'catatan'): ?>
                        <label class="form-label" for="catatan">Catatan</label>
                        <textarea id="catatan" name="catatan" class="form-control" rows="4"
                        placeholder="mis. Batch 2 di-hold karena bentuk tidak sesuai"><?= html_escape($val('catatan')) ?></textarea>
                    <?php else: ?>
                        <div class="cb-scroll" data-grid="<?= $key ?>"></div>
                        <?php if ($key === 'packing'): ?>
                            <div class="row mt-3">
                                <?php for ($i = 1; $i <= 4; $i++): $g = $val('gambar_' . $i); ?>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Foto <?= $i ?></label>
                                        <input type="file" name="gambar_<?= $i ?>" class="form-control" accept=".jpg,.jpeg,.png">
                                        <small class="text-muted">JPG/PNG, maksimal 3 MB.</small>
                                        <?php if ($g !== ''): ?>
                                            <div><a href="<?= base_url(html_escape($g)) ?>" target="_blank" rel="noopener"><img src="<?= base_url(html_escape($g)) ?>" alt="Foto <?= $i ?>" style="height:80px"></a></div>
                                        <?php endif; ?>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <div class="app-form-actions mt-3">
                <button type="button" class="btn btn-outline-secondary" id="cbPrev">Sebelumnya</button>
                <button type="button" class="btn btn-outline-primary" id="cbNext">Berikutnya</button>
                <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Simpan</button>
                <a href="<?= $kembali ?>" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const PARAMS   = <?= $json($params) ?>;
        const PRODUCTS = <?= $json($produk_list) ?>;
        const DEFAULTS = <?= $json($this->cb_form_schema->config('')) ?>;
        const SAVED    = <?= $json($nilai) ?>;
        const EDIT     = <?= $edit ? 'true' : 'false' ?>;
        const CURRENT  = <?= $json($val('nama_produk')) ?>;
        const STEPS    = <?= $json(array_keys($steps)) ?>;
        const BATCH    = <?= Cb_form_schema::MAKS_BATCH ?>;

        const $ = id => document.getElementById(id);
        const make = (tag, props = {}, kids = []) => {
            const el = Object.assign(document.createElement(tag), props);
            kids.forEach(k => el.appendChild(k));
            return el;
        };
        const clean = v => String(v).trim().replace(/[\r\n]+/g, ' ');
        const noComma = v => clean(v).replace(/,/g, ';');
        const warnings = [];

    /* ---------- 1. Baca data tersimpan ---------- */
        const state = {};
        Object.entries(PARAMS).forEach(([key, def]) => {
            if (def.columns) {
                state[key] = def.columns.map(c => SAVED[c] || '');
                return;
            }
            const size = BATCH * def.slots;
            const raw = (SAVED[key] || '').split(',').map(s => s.trim());
            if (raw.slice(size).some(s => s && s !== '-')) warnings.push(def.label);
            state[key] = Array.from({ length: size }, (_, i) => (raw[i] === '-' ? '' : raw[i] || ''));
        });

    // raw_material: "Nama,kode,kg,sens (x4 batch)" satu baris per material
        let materials = (SAVED.raw_material || '').split(/\r?\n/).filter(l => l.trim()).map(line => {
            const p = line.split(',').map(s => s.trim());
            if (p.slice(13).some(Boolean)) warnings.push('Raw Material ' + p[0]);
            return { nama: p[0], vals: Array.from({ length: 12 }, (_, i) => p[i + 1] || '') };
        });

    /* ---------- 2. Produk ---------- */
        const sel = $('cbProduk');
        const same = (a, b) => a.trim().toLowerCase() === b.trim().toLowerCase();
        const found = PRODUCTS.find(p => same(p.nama, CURRENT));
        sel.add(new Option('-- Pilih produk --', ''));
        PRODUCTS.filter(p => p.aktif || p === found).forEach(p => {
        // data lama tetap memakai ejaan nama yang tersimpan
            const value = p === found ? CURRENT : p.nama;
            sel.add(new Option(p.nama, value));
        });
        if (CURRENT && !found) sel.add(new Option(CURRENT + ' (belum ada di master)', CURRENT));
        sel.value = CURRENT;

        const config = () => {
            const p = PRODUCTS.find(x => sel.value && same(x.nama, sel.value));
            return p ? p.config : DEFAULTS;
        };

    // batch tertinggi yang sudah berisi data
        function usedBatch() {
            let max = 0;
            Object.entries(PARAMS).forEach(([key, def]) => state[key].forEach((v, i) => {
                if (v && v !== '-') max = Math.max(max, Math.floor(i / def.slots) + 1);
            }));
            materials.forEach(m => m.vals.forEach((v, i) => {
                if (v && v !== '-') max = Math.max(max, Math.floor(i / 3) + 1);
            }));
            return max;
        }

        let batches = BATCH;
        function setBatchOptions(wanted) {
            const min = Math.max(1, usedBatch());
            batches = Math.min(BATCH, Math.max(min, wanted));
            $('cbBatch').replaceChildren();
            for (let i = min; i <= BATCH; i++) $('cbBatch').add(new Option(i + ' batch', i));
                $('cbBatch').value = batches;
        }

    // material mengikuti master; baris yang sudah berisi data tidak pernah dibuang
        function syncMaterials() {
            const filled = m => m.vals.some(v => v);
            const next = config().materials.map(c => {
                const old = materials.find(m => same(m.nama, c.nama));
                return old || { nama: c.nama, vals: Array(12).fill('') };
            });
            materials.filter(m => filled(m) && !next.includes(m)).forEach(m => next.push(m));
            materials = next.length ? next : materials;
        }

    /* ---------- 3. Tampilan ---------- */
        function outOfRange(input, cfg) {
            const n = parseFloat(input.value.replace(',', '.'));
            const bad = !isNaN(n) && ((cfg.min !== '' && n < +cfg.min) || (cfg.max !== '' && n > +cfg.max));
            input.classList.toggle('cb-bad', bad);
        }

        function control(def, cfg, value, onChange, hint) {
            if (def.type === 'check') {
                const box = make('input', { type: 'checkbox', checked: value === '✔' });
                box.setAttribute('aria-label', hint);
                box.addEventListener('change', () => onChange(box.checked ? '✔' : ''));
                return box;
            }
        // jam lama yang formatnya bukan HH:MM tetap ditampilkan sebagai teks
            const isTime = def.type === 'time' && /^$|^\d{2}:\d{2}(:\d{2})?$/.test(value);
            const input = make('input', {
                type: isTime ? 'time' : 'text', className: 'form-control form-control-sm',
                value: value, placeholder: cfg.placeholder || ''
            });
            input.setAttribute('aria-label', hint);
            if (def.type === 'decimal') input.inputMode = 'decimal';
            input.addEventListener('input', () => { onChange(input.value); outOfRange(input, cfg); });
            input.addEventListener('change', () => {
                if (def.type === 'decimal') input.value = input.value.replace(/(\d)\s*,\s*(\d)/g, '$1.$2');
                onChange(input.value);
                outOfRange(input, cfg);
            });
            outOfRange(input, cfg);
            return input;
        }

        function table(rows) {
            const head = make('tr', {}, [make('th', { textContent: 'Parameter' })]);
            for (let b = 0; b < batches; b++) head.appendChild(make('th', { textContent: 'Batch ' + (b + 1) }));
                return make('table', { className: 'table table-bordered table-sm cb-table' }, [
                    make('thead', {}, [head]), make('tbody', {}, rows)
                ]);
        }

        function labelCell(title, hint) {
            const td = make('td', {}, [make('strong', { textContent: title })]);
            if (hint) td.appendChild(make('span', { className: 'cb-hint', textContent: hint }));
            return td;
        }

        function render() {
            const cfgAll = config();

            STEPS.forEach(step => {
                const grid = document.querySelector(`[data-grid="${step}"]`);
                if (!grid) return;
                const rows = [];

                if (step === 'material') {
                    materials.forEach(m => {
                        const std = (cfgAll.materials.find(c => same(c.nama, m.nama)) || {}).std_kg || '';
                        const tr = make('tr', {}, [labelCell(m.nama, std ? 'Standar: ' + std + ' kg' : '')]);
                        for (let b = 0; b < batches; b++) {
                            const td = make('td');
                            [['Kode material', 'text'], [std ? 'Berat (kg), mis. ' + std : 'Berat (kg)', 'text'], ['Sensori, mis. OK', 'text']].forEach(([ph], j) => {
                                const i = b * 3 + j;
                                td.appendChild(control({ type: 'text' }, { placeholder: ph, min: '', max: '' }, m.vals[i],
                                    v => m.vals[i] = v, `${m.nama} batch ${b + 1} ${ph}`));
                            });
                            tr.appendChild(td);
                        }
                        rows.push(tr);
                    });
                    grid.replaceChildren(materials.length ? table(rows)
                        : make('p', { className: 'text-muted', textContent: 'Pilih produk dulu, atau tambahkan raw material di Master Produk.' }));
                    return;
                }

                Object.entries(PARAMS).filter(([, d]) => d.step === step).forEach(([key, def]) => {
                    const cfg = cfgAll.params[key];
                    const hasData = state[key].some(v => v);
                    if (!+cfg.aktif && !hasData) return;

                // jumlah sampel dari master, diperlebar bila data lama lebih banyak
                    let slots = +cfg.aktif ? Math.min(def.slots, +cfg.sampel) : 1;
                    state[key].forEach((v, i) => { if (v) slots = Math.max(slots, (i % def.slots) + 1); });

                    const range = [cfg.min !== '' ? 'min ' + cfg.min : '', cfg.max !== '' ? 'maks ' + cfg.max : ''].filter(Boolean).join(', ');
                    const title = cfg.label + (cfg.unit ? ` (${cfg.unit})` : '');
                    const hint = [range && 'Standar: ' + range, slots > 1 ? slots + ' sampel per batch' : ''].filter(Boolean).join(' · ');
                    const tr = make('tr', {}, [labelCell(title, hint)]);

                    for (let b = 0; b < batches; b++) {
                        const wrap = make('div', { className: slots > 1 ? 'cb-samples' : '' });
                        for (let s = 0; s < slots; s++) {
                            const i = b * def.slots + s;
                            const c = slots > 1 && def.type !== 'check' ? Object.assign({}, cfg, { placeholder: 'S' + (s + 1) }) : cfg;
                            wrap.appendChild(control(def, c, state[key][i], v => state[key][i] = v,
                        `${cfg.label} batch ${b + 1} sampel ${s + 1}`));
                        }
                        tr.appendChild(make('td', {}, [wrap]));
                    }
                    rows.push(tr);
                });

                const parts = [table(rows)];
                if (step === 'persiapan' && +cfgAll.umur_simpan_bulan > 0) {
                    const btn = make('button', { type: 'button', className: 'btn btn-outline-primary btn-sm mb-2',
                        textContent: `Isi Best Before otomatis (+${cfgAll.umur_simpan_bulan} bulan)` });
                    btn.addEventListener('click', () => fillBestBefore(+cfgAll.umur_simpan_bulan));
                    parts.unshift(btn);
                }
                grid.replaceChildren(...(rows.length ? parts
                    : [make('p', { className: 'text-muted', textContent: 'Tahap ini tidak dipakai untuk produk ini.' })]));
            });
        }

        function fillBestBefore(months) {
            const [y, m, d] = $('cbDate').value.split('-').map(Number);
            if (!y) return alert('Isi tanggal produksi dulu');
        const last = new Date(y, m - 1 + months + 1, 0);          // akhir bulan tujuan
        const day = Math.min(d, last.getDate());
        const text = [day, last.getMonth() + 1].map(n => String(n).padStart(2, '0')).join(' ') + ' ' + last.getFullYear();
        // hanya batch yang kode produksinya sudah diisi
        if (!state.kode_produksi.slice(0, batches).some(v => v)) return alert('Isi Kode Produksi dulu');
        for (let b = 0; b < batches; b++) {
            if (state.kode_produksi[b] && !state.best_before[b]) state.best_before[b] = text;
        }
        render();
    }

    /* ---------- 4. Susun nilai sesuai format kolom lama ---------- */
    function serialize() {
        const out = {};
        Object.entries(PARAMS).forEach(([key, def]) => {
            if (def.columns) {
                def.columns.forEach((c, i) => out[c] = clean(state[key][i]));
                return;
            }
            out[key] = state[key].map(v => noComma(v) || def.empty).join(def.sep);
        });
        out.raw_material = materials.map(m => [m.nama, ...m.vals.map(noComma)].join(',')).join('\n');

        $('cbHidden').replaceChildren(...Object.entries(out).map(([name, value]) => {
            // textarea tersembunyi: baris baru pada raw_material tidak hilang
            return make('textarea', { name: name, value: value, hidden: true });
        }));
        $('cbJenis').value = [$('cbJenisA').value, $('cbJenisB').value].map(noComma).join(', ');
    }

    /* ---------- 5. Navigasi & event ---------- */
    let current = 0;
    function go(i) {
        current = Math.max(0, Math.min(STEPS.length - 1, i));
        document.querySelectorAll('.cb-pane').forEach(p => p.classList.toggle('active', p.dataset.pane === STEPS[current]));
        document.querySelectorAll('.cb-steps button').forEach(b => b.classList.toggle('active', b.dataset.step === STEPS[current]));
        $('cbPrev').disabled = current === 0;
        $('cbNext').disabled = current === STEPS.length - 1;
    }
    document.querySelectorAll('.cb-steps button').forEach(b => b.addEventListener('click', () => go(STEPS.indexOf(b.dataset.step))));
    $('cbPrev').addEventListener('click', () => go(current - 1));
    $('cbNext').addEventListener('click', () => go(current + 1));
    $('cbBatch').addEventListener('change', () => { batches = +$('cbBatch').value; render(); });

    sel.addEventListener('change', () => {
        const c = config();
        if (!EDIT) {
            $('cbJenisA').value = c.jenis_default;
            $('cbJenisB').value = c.jenis_default;
        }
        syncMaterials();
        setBatchOptions(+c.jumlah_batch);
        render();
    });

    $('cbForm').addEventListener('keydown', e => {
        if (e.key === 'Enter' && e.target.tagName === 'INPUT') e.preventDefault();
    });
    $('cbForm').addEventListener('submit', e => {
        const missing = [['cbDate', 'Tanggal'], ['cbShift', 'Shift'], ['cbProduk', 'Nama Produk']].filter(([id]) => !$(id).value);
        if (missing.length) {
            e.preventDefault();
            go(0);
            alert('Wajib diisi: ' + missing.map(m => m[1]).join(', '));
            return;
        }
        serialize();
    });

    if (warnings.length) {
        $('cbWarning').textContent = 'Perhatian: data tersimpan pada ' + warnings.join(', ')
        + ' memiliki nilai lebih banyak dari kolom isian (kemungkinan salah ketik koma). Periksa sebelum menyimpan, nilai kelebihan akan hilang.';
        $('cbWarning').classList.remove('d-none');
    }

    if (!EDIT && PRODUCTS.filter(p => p.aktif).length === 1) {
        sel.selectedIndex = 1;
        sel.dispatchEvent(new Event('change'));
    } else {
        if (!EDIT) syncMaterials();
        else if (!materials.length) syncMaterials();
        setBatchOptions(+config().jumlah_batch);
        render();
    }
    go(0);
});
</script>
