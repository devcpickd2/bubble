<?php
/**
 * Form TAMBAH Verifikasi Proses Produksi - Crispy Bubble.
 * Isian mengikuti master produk; format data sama dengan kolom tabel lama.
 */
$row = null;
$edit   = !empty($row);
$audit  = $edit && (int) $row->is_audit === 1;
$this->load->library('cb_form_schema');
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
$kembali = base_url($audit ? 'ver_crispy_bubble/audit' : 'ver_crispy_bubble');
?>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card app-card">
            <div class="app-card-header">
                <h5 class="app-title">TAMBAH VERIFIKASI PROSES PRODUKSI</h5>
                <div class="app-actions">
                    <?php if (can_access('can access master data')): ?>
                        <a href="<?= base_url('master_produk_cb') ?>" class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener">Master Produk</a>
                    <?php endif; ?>
                    <a href="<?= $kembali ?>" class="btn btn-secondary btn-sm"><i class="bx bx-arrow-back"></i> Kembali</a>
                </div>
            </div>

            <div class="app-card-body">
                <?php if ($this->session->flashdata('error_msg')): ?>
                    <div class="alert alert-danger flash-alert">
                        <i class="bx bx-error-circle"></i><?= html_escape($this->session->flashdata('error_msg')) ?>
                    </div>
                <?php endif; ?>
                <div class="alert alert-warning flash-alert d-none" id="cbWarning"></div>

                <form id="cbForm" class="app-form" action="<?= base_url('ver_crispy_bubble/tambah') ?>" method="post" enctype="multipart/form-data" novalidate>
                    <div id="cbHidden"></div>

                    <div class="cb-steps keb-tabs">
                        <?php $n = 0; foreach ($steps as $key => $label): $n++; ?>
                        <button type="button" class="nav-link" data-step="<?= $key ?>"><?= $n ?>. <?= $label ?></button>
                    <?php endforeach; ?>
                </div>

                <div class="keb-tab-content">
                    <?php foreach ($steps as $key => $label): ?>
                        <div class="cb-pane" data-pane="<?= $key ?>">
                            <h6 class="form-section__title"><?= $label ?></h6>

                            <?php if ($key === 'info'): ?>
                                <div class="app-form-grid">
                                    <div class="app-form-group">
                                        <label for="cbDate">Tanggal Produksi *</label>
                                        <input type="date" name="date" id="cbDate" class="form-control" value="<?= html_escape($val('date', date('Y-m-d'))) ?>">
                                    </div>
                                    <div class="app-form-group">
                                        <label for="cbShift">Shift *</label>
                                        <select name="shift" id="cbShift" class="form-select">
                                            <option value="">-- Pilih shift --</option>
                                            <?php foreach ($shifts as $v => $t): ?>
                                                <option value="<?= html_escape($v) ?>" <?= $val('shift') === (string) $v ? 'selected' : '' ?>><?= html_escape($t) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="app-form-group">
                                        <label for="cbProduk">Nama Produk *</label>
                                        <select name="nama_produk" id="cbProduk" class="form-select"></select>
                                        <span class="app-hint">Isian di tahap berikutnya mengikuti master produk.</span>
                                    </div>
                                    <div class="app-form-group">
                                        <label for="cbBatch">Jumlah Batch</label>
                                        <select id="cbBatch" class="form-select"></select>
                                    </div>
                                    <div class="app-form-group">
                                        <label for="cbJenisA">Jenis Produk (Batch 1-2)</label>
                                        <input type="text" id="cbJenisA" class="form-control" placeholder="mis. Bubble" value="<?= html_escape(isset($jenis[0]) ? $jenis[0] : '') ?>">
                                    </div>
                                    <div class="app-form-group">
                                        <label for="cbJenisB">Jenis Produk (Batch 3-4)</label>
                                        <input type="text" id="cbJenisB" class="form-control" placeholder="Isi bila ada batch 3 atau 4" value="<?= html_escape(isset($jenis[1]) ? $jenis[1] : '') ?>">
                                    </div>
                                </div>
                                <input type="hidden" name="jenis_produk" id="cbJenis">

                            <?php elseif ($key === 'catatan'): ?>
                                <div class="app-form-group">
                                    <label for="catatan">Catatan</label>
                                    <textarea id="catatan" name="catatan" class="form-control" rows="4"
                                    placeholder="mis. Batch 2 di-hold karena bentuk tidak sesuai"><?= html_escape($val('catatan')) ?></textarea>
                                </div>

                            <?php else: ?>
                                <div class="cb-scroll" data-grid="<?= $key ?>"></div>
                                <?php if ($key === 'packing'): ?>
                                    <div class="app-form-grid mt-4">
                                        <?php for ($i = 1; $i <= 4; $i++): ?>
                                            <div class="app-form-group cb-foto" data-foto="<?= $i ?>">
                                                <label>Foto <?= $i ?></label>
                                                <input type="file" name="gambar_<?= $i ?>" class="form-control" accept=".jpg,.jpeg,.png">
                                                <span class="app-hint">JPG/PNG, maksimal 3 MB.</span>
                                            </div>
                                        <?php endfor; ?>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="app-form-actions cb-actions">
                    <div class="cb-actions__nav">
                        <button type="button" class="btn btn-secondary" id="cbPrev"><i class="bx bx-chevron-left"></i> Sebelumnya</button>
                        <button type="button" class="btn btn-outline-primary" id="cbNext">Berikutnya <i class="bx bx-chevron-right"></i></button>
                    </div>
                    <div class="cb-actions__save">
                        <a href="<?= $kembali ?>" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Simpan</button>
                    </div>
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
        const SENSORI  = <?= $json($this->cb_form_schema->sensori_options()) ?>;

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
            if (key === 'diameter_crispy_bubble') { state[key] = []; return; }   // diolah di 'dims'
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

        // Dimensi. Format lama (diameter saja): 24 nilai.
        // Format bernama: "Panjang, 24 nilai" satu baris per dimensi.
        const DIM = 'diameter_crispy_bubble';
        const N = PARAMS[DIM].slots, SIZE = BATCH * N;
        let dims = (SAVED[DIM] || '').split(/\r?\n/).filter(l => l.trim()).map(line => {
            const p = line.split(',').map(s => s.trim());
            const named = p.length > SIZE && /[A-Za-z]/.test(p[0]);
            const nama = named ? p.shift() : 'Diameter';
            if (p.slice(SIZE).some(s => s && s !== '-')) warnings.push('Dimensi ' + nama);
            return { nama, vals: Array.from({ length: SIZE }, (_, i) => (p[i] === '-' ? '' : p[i] || '')) };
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
            dims.forEach(d => d.vals.forEach((v, i) => {
                if (v) max = Math.max(max, Math.floor(i / N) + 1);
            }));
            return max;
        }

        // dimensi mengikuti master; dimensi yang sudah berisi data tidak dibuang
        function syncDims() {
            const next = config().dimensi.map(c =>
                dims.find(d => same(d.nama, c.nama)) || { nama: c.nama, vals: Array(SIZE).fill('') });
            dims.filter(d => d.vals.some(v => v) && !next.includes(d)).forEach(d => next.push(d));
            dims = next;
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
            const n = parseFloat(String(input.value).replace(',', '.'));
            const bad = !isNaN(n) && ((cfg.min !== '' && n < +cfg.min) || (cfg.max !== '' && n > +cfg.max));
            input.classList.toggle('cb-bad', bad);
        }

        const NUMERIC = /^-?\d+([.,]\d+)?$/;

        // def.type: check | select | number | combo | time | text
        function control(def, cfg, value, onChange, hint) {
            value = value || '';

            if (def.type === 'check') {
                const box = make('input', { type: 'checkbox', checked: value === '✔' });
                box.setAttribute('aria-label', hint);
                box.addEventListener('change', () => onChange(box.checked ? '✔' : ''));
                return box;
            }

            if (def.type === 'select') {
                const box = make('select', { className: 'form-control form-control-sm' });
                box.setAttribute('aria-label', hint);
                box.add(new Option(cfg.placeholder || '-- Pilih --', ''));
                const opts = def.options.slice();
                if (value && !opts.includes(value)) opts.push(value);   // nilai lama tetap tampil
                opts.forEach(o => box.add(new Option(o, o)));
                box.value = value;
                box.addEventListener('change', () => onChange(box.value));
                return box;
            }

            // jam lama yang formatnya bukan HH:MM tetap ditampilkan sebagai teks
            const isTime = def.type === 'time' && /^$|^\d{2}:\d{2}(:\d{2})?$/.test(value);
            // nilai lama yang bukan angka (mis. "25 Menit") tetap ditampilkan sebagai teks
            const isNum  = def.type === 'number' && (value === '' || NUMERIC.test(value));

            const input = make('input', {
                type: isTime ? 'time' : (isNum ? 'number' : 'text'),
                className: 'form-control form-control-sm',
                value: isNum ? value.replace(',', '.') : value,
                placeholder: cfg.placeholder || ''
            });
            input.setAttribute('aria-label', hint);

            if (isNum) {
                input.step = def.inc || 'any';
                input.inputMode = 'decimal';
                // cegah nilai berubah karena scroll mouse
                input.addEventListener('wheel', () => input.blur(), { passive: true });
            }

            if (def.type === 'combo') {
                const id = 'cbList_' + def.options.join('_').replace(/\W/g, '');
                if (!$(id)) {
                    document.body.appendChild(make('datalist', { id: id }, def.options.map(o => make('option', { value: o }))));
                }
                input.setAttribute('list', id);
            }

            input.addEventListener('input', () => { onChange(input.value); outOfRange(input, cfg); });
            input.addEventListener('change', () => { onChange(input.value); outOfRange(input, cfg); });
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
                        // urutan sel per batch: kode (teks), berat (angka), sensori (dropdown)
                        const fields = [
                            [{ type: 'text' },                                   'Kode material'],
                            [{ type: 'number', inc: '0.1' },                     std ? 'Berat (kg), mis. ' + std : 'Berat (kg)'],
                            [{ type: 'select', options: SENSORI },               '-- Sensori --']
                        ];
                        for (let b = 0; b < batches; b++) {
                            const td = make('td');
                            fields.forEach(([fdef, ph], j) => {
                                const i = b * 3 + j;
                                td.appendChild(control(fdef, { placeholder: ph, min: '', max: '' }, m.vals[i],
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
                    if (key === DIM) { rows.push(...dimRows(def, cfg, cfgAll)); return; }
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
                            const el = control(def, c, state[key][i], v => {
                                state[key][i] = v;
                                if (key === 'kode_produksi') autoBestBefore(b);
                            }, `${cfg.label} batch ${b + 1} sampel ${s + 1}`);
                            el.dataset.cell = key + ':' + i;
                            wrap.appendChild(el);
                        }
                        tr.appendChild(make('td', {}, [wrap]));
                    }
                    rows.push(tr);
                });

                const parts = [table(rows)];
                if (step === 'persiapan' && +cfgAll.umur_simpan_bulan > 0) {
                    const btn = make('button', { type: 'button', className: 'btn btn-outline-primary btn-sm mb-2',
                        textContent: `Hitung ulang Best Before dari Kode Produksi (+${cfgAll.umur_simpan_bulan} bulan)` });
                    btn.addEventListener('click', () => fillBestBefore(+cfgAll.umur_simpan_bulan));
                    parts.unshift(btn);
                }
                grid.replaceChildren(...(rows.length ? parts
                    : [make('p', { className: 'text-muted', textContent: 'Tahap ini tidak dipakai untuk produk ini.' })]));
            });

             // foto mengikuti jumlah batch
document.querySelectorAll('.cb-foto').forEach(el => {
    const off = +el.dataset.foto > batches;
    el.classList.toggle('d-none', off);
    el.querySelector('input[type=file]').disabled = off;
});
}

        // satu baris per dimensi (Diameter, atau Panjang / Lebar / Tebal)
function dimRows(def, cfg, cfgAll) {
    return dims.filter(d => +cfg.aktif || d.vals.some(v => v)).map(d => {
        const std = cfgAll.dimensi.find(c => same(c.nama, d.nama)) || { min: '', max: '' };
        let slots = +cfg.aktif ? Math.min(N, +cfg.sampel) : 1;
        d.vals.forEach((v, i) => { if (v) slots = Math.max(slots, (i % N) + 1); });

        const range = [std.min !== '' ? 'min ' + std.min : '', std.max !== '' ? 'maks ' + std.max : ''].filter(Boolean).join(', ');
        const hint = [range && 'Standar: ' + range, slots + ' sampel per batch'].filter(Boolean).join(' · ');
        const tr = make('tr', {}, [labelCell(d.nama + (cfg.unit ? ` (${cfg.unit})` : ''), hint)]);

        for (let b = 0; b < batches; b++) {
            const wrap = make('div', { className: 'cb-samples' });
            for (let s = 0; s < slots; s++) {
                const i = b * N + s;
                wrap.appendChild(control(def, { placeholder: 'S' + (s + 1), min: std.min, max: std.max }, d.vals[i],
                    v => d.vals[i] = v, `${d.nama} batch ${b + 1} sampel ${s + 1}`));
            }
            tr.appendChild(make('td', {}, [wrap]));
        }
        return tr;
    });
}

        // Best Before dihitung dari Kode Produksi, mis. "PK 04 101 AA0":
        // huruf 1 = tahun (P = 2025, Q = 2026), huruf 2 = bulan (A = Jan ... L = Des), 2 angka = tanggal
function bestBeforeFromCode(code, months) {
    const m = /^\s*([A-Z])([A-L])\s*(\d{2})/i.exec(code || '');
    if (!m || !(months > 0)) return '';
            const year  = 2009 + m[1].toUpperCase().charCodeAt(0) - 64;     // A = 2010
            const month = m[2].toUpperCase().charCodeAt(0) - 65;            // A = 0 (Januari)
            const day   = +m[3];
            if (day < 1 || day > new Date(year, month + 1, 0).getDate()) return '';

            const last = new Date(year, month + months + 1, 0);             // akhir bulan tujuan
            const pad  = n => String(n).padStart(2, '0');
            return `${pad(Math.min(day, last.getDate()))} ${pad(last.getMonth() + 1)} ${last.getFullYear()}`;
        }

        // dipanggil saat Kode Produksi diketik
        function autoBestBefore(b) {
            const text = bestBeforeFromCode(state.kode_produksi[b], +config().umur_simpan_bulan);
            if (!text) return;
            state.best_before[b] = text;
            const input = document.querySelector(`[data-cell="best_before:${b}"]`);
            if (input) input.value = text;
        }

        // tombol: hitung ulang semua batch
        function fillBestBefore(months) {
            const invalid = [];
            let filled = 0;
            for (let b = 0; b < batches; b++) {
                if (!state.kode_produksi[b]) continue;
                const text = bestBeforeFromCode(state.kode_produksi[b], months);
                if (text) { state.best_before[b] = text; filled++; }
                else invalid.push(b + 1);
            }
            render();
            if (invalid.length) alert('Format Kode Produksi tidak dikenali pada batch ' + invalid.join(', '));
            else if (!filled) alert('Isi Kode Produksi dulu');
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
            // diameter saja tetap memakai format lama
            if (!dims.length) dims = [{ nama: 'Diameter', vals: Array(SIZE).fill('') }];
            const legacy = dims.length === 1 && same(dims[0].nama, 'Diameter');
            out[DIM] = dims.map(d => (legacy ? [] : [d.nama]).concat(d.vals.map(noComma)).join(', ')).join('\n');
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
            syncDims();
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
            syncDims();
            setBatchOptions(+config().jumlah_batch);
            render();
        }
        go(0);
    });
</script>