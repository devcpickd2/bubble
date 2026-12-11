<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>window.Chart || document.write('<script src="<?= base_url('assets/js/chart.umd.min.js'); ?>"><\/script>');</script>

    <?php
    $statDef = [
        ['key' => 'diameter',     'label' => 'Diameter Finish Good',  'dec' => 2, 'unit' => '',  'icon' => 'bx-circle',  'color' => '#E8943A'],
        ['key' => 'bulk_density', 'label' => 'Bulk Density',          'dec' => 3, 'unit' => '',  'icon' => 'bx-cube',    'color' => '#3B82C4'],
        ['key' => 'kadar_air',    'label' => 'Kadar Air Finish Good', 'dec' => 2, 'unit' => '%', 'icon' => 'bx-droplet', 'color' => '#7C6FD0'],
    ];

    // ---------- Tonase: satu slide per tahun pada periode ----------
    $bulanNama = ['JANUARI','FEBRUARI','MARET','APRIL','MEI','JUNI','JULI','AGUSTUS','SEPTEMBER','OKTOBER','NOVEMBER','DESEMBER'];
    $tonaseTahun = [];
    for ($y = (int) substr($start, 0, 4); $y <= (int) substr($end, 0, 4); $y++) {
        $tonaseTahun[$y] = [];
    }
    foreach ((array) $tonase as $t) {
        if (isset($t['tahun'])) {                      
            $y = (int) $t['tahun'];
            $m = (int) $t['bulan']; 
            $v = (float) ($t['total'] ?? 0);
        } else {                                       
            $y = (int) substr((string) $t['bulan'], 0, 4);
            $m = (int) substr((string) $t['bulan'], 5, 2);
            $v = (float) ($t['jumlah_tonase'] ?? 0);
        }
        if ($y < 2000 || $m < 1 || $m > 12) continue;
        $tonaseTahun[$y][$m] = ['nama' => $bulanNama[$m - 1], 'hk' => (int) $t['hk'], 'total' => $v];
    }
    ksort($tonaseTahun);
    $tonaseSlides = [];
    foreach ($tonaseTahun as $y => $rows) {
        ksort($rows);
        $rows   = array_values($rows);
        $totals = array_map(function ($r) { return $r['total']; }, $rows);
        $tonaseSlides[] = [
            'key'    => (string) $y,
            'judul'  => 'TAHUN ' . $y,
            'rows'   => $rows,
            'bulan'  => array_map(function ($r) use ($y) { return $r['nama'] . ' ' . $y; }, $rows),
            'labels' => array_map(function ($r) { return $r['hk'] . ' HK'; }, $rows),
            'data'   => $totals,
            'total'  => array_sum($totals),
        ];
    } 

    $canTonase = function_exists('can_access') && can_access('can access tonnage');

    $slider = function ($id) {
        echo '<div class="db-slider" id="' . $id . 'Slider">'
        . '<button type="button" class="db-nav" id="' . $id . 'Prev" title="Sebelumnya"><i class="bx bx-chevron-left"></i></button>'
        . '<span class="db-counter" id="' . $id . 'Counter"></span>'
        . '<button type="button" class="db-nav" id="' . $id . 'Next" title="Berikutnya"><i class="bx bx-chevron-right"></i></button>'
        . '<button type="button" class="db-nav" id="' . $id . 'Play" title="Putar otomatis"><i class="bx bx-play"></i></button>'
        . '</div>';
    };
    ?>

    <div class="db-wrap">
        <div id="dbErr" style="display:none;margin:8px 0;padding:8px 12px;font-size:12px;color:#fff;background:#dc3545;border-radius:10px"></div>
        <!-- Periode -->
        <form method="get" action="<?= site_url('home'); ?>" class="db-toolbar">
            <div class="db-chip"><i class="bx bx-star"></i> BUBBLE CRUMBS</div>
            <div class="db-period">
                <i class="bx bx-calendar"></i>
                <span>Periode:</span>
                <input type="date" name="start" value="<?= htmlspecialchars($start); ?>" class="app-input">
                <b>-</b>
                <input type="date" name="end" value="<?= htmlspecialchars($end); ?>" class="app-input">
            </div>
        </form>

        <div class="db-layout">
            <!-- Suhu & RH -->
            <section class="app-card db-card db-suhu">
             <div class="app-card-header">
                <div class="db-head">
                    <div class="db-icon"><i class="bx bx-line-chart"></i></div>
                    <div>
                        <h5 class="app-title">Suhu Ruang Produksi Bubble</h5>
                        <p class="db-sub" id="suhuSub">-</p>
                    </div>
                </div>
                <?php $slider('suhu'); ?>
            </div>
            <div class="app-card-body">
                <div class="db-chart" style="position:relative;overflow:hidden;border-radius:14px;isolation:isolate">
                    <iframe id="suhuFrame" loading="lazy"
                    style="position:absolute;top:0;left:0;width:133.34%;height:133.34%;border:0;border-radius:14px;transform:scale(.75);transform-origin:0 0"></iframe>
                </div>
            </div>
            <div class="db-foot">
                <span class="db-total muted">Data suhu & RH per jam</span>
                <button type="button" class="btn btn-primary btn-sm" data-detail="suhu">View Details</button>
            </div>
        </section>

<!-- Tonase -->
<section class="app-card db-card db-tonase">
    <div class="app-card-header">
        <div class="db-head">
            <div class="db-icon"><i class="bx bx-package"></i></div>
            <div>
                <h5 class="app-title">Tonase Produksi</h5>
                <p class="db-sub" id="tonaseSub">-</p>
            </div>
        </div>
        <?php if ($canTonase): ?>
            <a href="<?= site_url('tonase/tambah'); ?>" class="btn btn-primary btn-sm">+ Tambah</a>
        <?php endif; ?>
    </div>
    <?php $slider('tonase'); ?>
    <div class="app-card-body">
        <div class="db-chart">
            <canvas id="chartTonase"></canvas>
            <div class="db-empty" id="tonaseEmpty"><i class="bx bx-bar-chart-alt-2"></i><span>Tidak ada data pada tahun ini</span></div>
        </div>
    </div>
    <div class="db-foot">
        <span class="db-total">Total: <b id="tonaseTotal">0 Ton</b></span>
        <button type="button" class="btn btn-primary btn-sm" data-detail="tonase">View Details</button>
    </div>
</section>

<!-- Ketidaksesuaian Produk -->
<section class="app-card db-card db-ket">
    <div class="app-card-header">
        <div class="db-head">
            <div class="db-icon"><i class="bx bx-pie-chart-alt-2"></i></div>
            <div>
                <h5 class="app-title">Ketidaksesuaian Produk</h5>
                <p class="db-sub" id="ketSub">-</p>
            </div>
        </div>
    </div>
    <?php $slider('ket'); ?>
    <div class="app-card-body">
        <div class="db-pie is-empty" id="ketPie">
            <div class="db-pie-canvas">
                <canvas id="chartKet"></canvas>
                <div class="db-empty"><i class="bx bx-pie-chart-alt-2"></i><span>Tidak ada data pada periode ini</span></div>
            </div>
            <div class="db-legend-wrap" id="legendKet"></div>
        </div>
    </div>
    <div class="db-foot">
        <span class="db-total">Total: <b id="ketTotal">0 Kasus</b></span>
        <button type="button" class="btn btn-primary btn-sm" data-detail="ket">View Details</button>
    </div>
</section>

<!-- Kontaminasi Benda Asing -->
<section class="app-card db-card db-kontam">
    <div class="app-card-header">
        <div class="db-head">
            <div class="db-icon"><i class="bx bx-shield-quarter"></i></div>
            <div>
                <h5 class="app-title">Kontaminasi Benda Asing</h5>
                <p class="db-sub" id="kontamSub">-</p>
            </div>
        </div>
        <span class="db-badge" id="kontamBadge">0 Temuan</span>
    </div>
    <?php $slider('kontam'); ?>
    <div class="app-card-body">
        <div class="db-pie is-empty" id="kontamPie">
            <div class="db-pie-canvas">
                <canvas id="chartKontam"></canvas>
                <div class="db-empty"><i class="bx bx-shield-quarter"></i><span>Tidak ada data pada periode ini</span></div>
            </div>
            <div class="db-legend-wrap" id="legendKontam"></div>
        </div>
    </div>
    <div class="db-foot">
        <span class="db-total muted">Target zero contamination</span>
        <button type="button" class="btn btn-primary btn-sm" data-detail="kontam">View Details</button>
    </div>
</section>

<div class="db-side">

    <!-- Suhu Pusat Produk -->
    <?php
    $sp  = $suhu_pusat;
    $bad = function ($v) { return $v < 50 || $v > 60; };
    ?>
    <!-- Suhu Pusat Produk -->
    <section class="app-card db-card db-core">
        <div class="app-card-header">
            <div class="db-head">
                <div class="db-icon"><i class="bx bx-tachometer"></i></div>
                <div>
                    <h5 class="app-title">Suhu Pusat Produk</h5>
                    <p class="db-sub" id="coreSub">-</p>
                </div>
            </div>
            <button type="button" class="btn btn-primary btn-sm db-btn-icon" data-detail="core" title="Detail" aria-label="Detail"><i class="bx bx-detail"></i></button>
        </div>
        <?php $slider('core'); ?>
        <div class="app-card-body" id="coreBody"></div>
    </section>
    <!-- Parameter Finish Good -->
    <aside class="app-card db-card db-params">
        <div class="app-card-header">
            <div class="db-head">
                <div class="db-icon"><i class="bx bx-slider-alt"></i></div>
                <div>
                    <h5 class="app-title">Parameter Finish Good</h5>
                    <p class="db-sub" id="statSub">-</p>
                </div>
            </div>
        </div>
        <?php $slider('stat'); ?>
        <div class="app-card-body" id="statBody"></div>
        <div class="db-foot db-foot-center">
            <button type="button" class="btn btn-primary btn-sm" data-detail="stat">View Details</button>
        </div>
    </aside>

</div>
</div>
</div>

<!-- Modal detail -->
<div class="db-modal" id="dbModal" aria-hidden="true">
    <div class="db-modal__box" role="dialog" aria-modal="true" aria-labelledby="dbModalTitle">
        <div class="db-modal__head">
            <h5 id="dbModalTitle"></h5>
            <button type="button" class="db-modal__close" aria-label="Tutup">&times;</button>
        </div>
        <div class="db-modal__body" id="dbModalBody"></div>
    </div>
</div>

<script>
    (function () {
        'use strict';
    // ---------- Penjaga error: satu bagian gagal, bagian lain tetap jalan ----------
        const errBox = document.getElementById('dbErr');
        function safe(name, fn) {
            try { return fn(); }
            catch (err) {
                console.error(name + ':', err);
                const where = (err && err.stack ? String(err.stack).split('\n').slice(0, 3).join(' | ') : '');
                errBox.style.display = 'block';
                errBox.textContent += '[' + name + '] ' + (err && err.message ? err.message : err) + ' ' + where + '   ';
            }
        }

        const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
        const fmt = n => new Intl.NumberFormat('id-ID', { maximumFractionDigits: 1 }).format(n);
        const rgba = (hex, a) => {
            const n = parseInt(String(hex || '#999999').slice(1), 16);
            return `rgba(${n >> 16 & 255},${n >> 8 & 255},${n & 255},${a})`;
        };

        if (typeof Chart === 'undefined') {
            errBox.style.display = 'block';
            errBox.textContent = 'Chart.js gagal dimuat (CDN diblokir / offline). Simpan chart.umd.min.js ke assets/js/.';
            return;
        }

    // ---------- Periode: kirim hanya setelah selesai memilih ----------
        safe('periode', function () {
            const form = document.querySelector('.db-toolbar');
            const group = form && form.querySelector('.db-period');
            if (!form) return;
            const [s, e] = form.querySelectorAll('input[type="date"]');
            let timer = null;

            const submit = () => { if (s.value && e.value && s.value <= e.value) form.submit(); };
            const later  = () => { clearTimeout(timer); timer = setTimeout(submit, 1500); };

            s.addEventListener('change', () => { if (e.value && e.value < s.value) e.value = s.value; });
            e.addEventListener('change', () => { if (s.value && s.value > e.value) s.value = e.value; });
            [s, e].forEach(i => i.addEventListener('input', later));
            group.addEventListener('focusin', () => clearTimeout(timer));
            group.addEventListener('focusout', ev => {
                if (group.contains(ev.relatedTarget)) return;
                clearTimeout(timer);
                submit();
            });
        });

    // ---------- Data dari server ----------
        const START = <?= json_encode($start); ?>, END = <?= json_encode($end); ?>;
        const ketDaily     = <?= json_encode($ket_harian); ?> || {};
        const kontamDaily  = <?= json_encode($kontam_harian); ?> || {};
        const ketRows      = <?= json_encode($ket_detail); ?> || [];
        const kontamRows   = <?= json_encode($kontam_detail); ?> || [];
        const statDaily    = <?= json_encode($stat_harian); ?> || {};
        const STAT_DEF     = <?= json_encode($statDef); ?>;
        const tonaseSlides = <?= json_encode($tonaseSlides); ?> || [];
        const suhuSlides   = <?= json_encode($suhu_slides); ?> || [];
        // Standar [min, max] untuk [suhu, rh], contoh: [[20, 30], [40, 70]]. null = tanpa penanda merah
        const SUHU_STD = [null, null];
        const isOut = (d, v) => SUHU_STD[d] && v != null && (v < SUHU_STD[d][0] || v > SUHU_STD[d][1]);

        const COLORS = ['#EF5B78', '#F28C38', '#EFBE30', '#5DBB6E', '#2FA8C2', '#4F86E0', '#9468D8', '#E066AE', '#2FB89A', '#7F8FA6'];
        Chart.defaults.color = '#12304A';
        Chart.defaults.borderColor = 'rgba(18,48,74,.10)';
        Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
        Chart.defaults.font.size = 10;

        const tooltipStyle = {
            backgroundColor: 'rgba(11,34,54,.96)', borderColor: 'rgba(255,255,255,.25)', borderWidth: 1,
            padding: 12, cornerRadius: 10, displayColors: false,
            titleFont: { size: 13, weight: '700' }, bodyFont: { size: 12 }
        };

    // ---------- Modal detail ----------
        const modal = document.getElementById('dbModal');
        document.body.appendChild(modal);
        function openModal(title, html) {
            document.getElementById('dbModalTitle').textContent = title;
            document.getElementById('dbModalBody').innerHTML = html;
            modal.classList.add('show');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }
        function closeModal() {
            modal.classList.remove('show');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }
        modal.addEventListener('click', e => { if (e.target === modal || e.target.closest('.db-modal__close')) closeModal(); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

    // ---------- Tooltip HTML ----------
        const tip = document.createElement('div');
        tip.className = 'db-tip';
        document.body.appendChild(tip);
        function showTip(html, x, y, rect) {
            tip.innerHTML = html;
            tip.classList.add('show');
            const r = tip.getBoundingClientRect();
            let L, T;
            if (rect) {
                L = rect.left - r.width - 10; T = rect.top + rect.height / 2 - r.height / 2;
                if (L < 8) { L = rect.left; T = rect.bottom + 8; }
            } else {
                L = x + 16; T = y + 16;
                if (L + r.width > innerWidth - 8) L = x - r.width - 16;
                if (T + r.height > innerHeight - 8) T = y - r.height - 16;
            }
            tip.style.left = Math.max(8, L) + 'px';
            tip.style.top = Math.max(8, T) + 'px';
        }
        const hideTip = () => tip.classList.remove('show');

    // ---------- Slide per bulan (ket, kontam, stat) ----------
        const BLN = ['JANUARI','FEBRUARI','MARET','APRIL','MEI','JUNI','JULI','AGUSTUS','SEPTEMBER','OKTOBER','NOVEMBER','DESEMBER'];
        const monthTitle = k => BLN[+k.slice(5, 7) - 1] + ' ' + k.slice(0, 4);
        const END_KEY = String(END).slice(0, 7);

        const periodMonths = (() => {
            const out = [];
            let y = +String(START).slice(0, 4), m = +String(START).slice(5, 7);
            const ey = +String(END).slice(0, 4), em = +String(END).slice(5, 7);
            while (y < ey || (y === ey && m <= em)) {
                out.push(y + '-' + String(m).padStart(2, '0'));
                if (++m > 12) { m = 1; y++; }
            }
            return out;
        })();

        function buildCatSlides(daily) {
            const map = {};
            periodMonths.forEach(k => { map[k] = {}; });
            Object.keys(daily).sort().forEach(d => {
                const k = d.slice(0, 7);
                if (!map[k]) return;                
                daily[d].forEach(r => { map[k][r.nama] = (map[k][r.nama] || 0) + (+r.jumlah); });
            });
            return Object.keys(map).sort().map(k => {
                const rows = Object.entries(map[k]).map(([nama, jumlah]) => ({ nama, jumlah })).sort((a, b) => b.jumlah - a.jumlah);
                return { key: k, judul: monthTitle(k), rows, total: rows.reduce((a, r) => a + r.jumlah, 0) };
            });
        }

        function buildStatSlides() {
            const map = {};
            periodMonths.forEach(k => { map[k] = {}; });
            Object.keys(statDaily).sort().forEach(d => {
                const k = d.slice(0, 7);
                const m = map[k] = map[k] || {};
                STAT_DEF.forEach(p => {
                    const s = statDaily[d][p.key];
                    if (!s || !s.n) return;
                    const a = m[p.key] = m[p.key] || { min: Infinity, max: -Infinity, sum: 0, n: 0 };
                    a.min = Math.min(a.min, s.min); a.max = Math.max(a.max, s.max); a.sum += s.sum; a.n += s.n;
                });
            });
            return Object.keys(map).sort().map(k => ({ key: k, judul: monthTitle(k), data: map[k] }));
        }

        let ketSlides = [], kontamSlides = [], statSlides = [];
        safe('slides', () => {
            ketSlides    = buildCatSlides(ketDaily);
            kontamSlides = buildCatSlides(kontamDaily);
            statSlides   = buildStatSlides();
        });

        const cur = { suhu: 0, ket: 0, kontam: 0, stat: 0, tonase: 0 };
        const startAt = slides => Math.max(0, slides.findIndex(s => s.key === END_KEY));
        const DAYS = (() => {
            const o = [];
            for (let t = Date.parse(START); t <= Date.parse(END); t += 864e5) o.push(new Date(t).toISOString().slice(0, 10));
                return o;
        })();
        const tgl = d => d.slice(8, 10) + '/' + d.slice(5, 7) + '/' + d.slice(0, 4);

        function makeSlider(id, total, render, first = 0) {
            const el = s => document.getElementById(id + s);
            if (!total) { el('Slider').style.display = 'none'; return; }
            let i = 0, timer = null;
            function go(n) {
                i = (n + total) % total;
                render(i);
                el('Counter').textContent = (i + 1) + ' / ' + total;
            }
            function setPlay(on) {
                if (on && !timer) timer = setInterval(() => go(i + 1), 5000);
                if (!on && timer) { clearInterval(timer); timer = null; }
                el('Play').innerHTML = '<i class="bx bx-' + (on ? 'pause' : 'play') + '"></i>';
            }
            el('Prev').onclick = () => { setPlay(false); go(i - 1); };
            el('Next').onclick = () => { setPlay(false); go(i + 1); };
            el('Play').onclick = () => setPlay(!timer);
            if (total < 2) el('Slider').style.display = 'none';
            go(first);
        }

// ---------- Suhu & RH Bubble (satu slide per tanggal) ----------
        const suhuDays = <?= json_encode($suhu_days); ?> || [];
        safe('suhu', () => {
            makeSlider('suhu', suhuDays.length, i => {
                cur.suhu = i;
                document.getElementById('suhuFrame').src = suhuDays[i].url;
                document.getElementById('suhuSub').textContent = 'Per jam · ' + suhuDays[i].judul;
            }, Math.max(0, suhuDays.length - 1));
        });

    // legenda: hover = sorot, klik = sembunyikan/tampilkan
    //     document.querySelectorAll('#suhuKeys > span').forEach((el, i) => {
    //         el.addEventListener('mouseenter', () => { hover = i; chart.update('none'); });
    //         el.addEventListener('mouseleave', () => { hover = -1; chart.update('none'); });
    //         el.addEventListener('click', () => {
    //             const vis = chart.isDatasetVisible(i);
    //             chart.setDatasetVisibility(i, !vis);
    //             el.style.opacity = vis ? .35 : 1;
    //             chart.update();
    //         });
    //     });

    //     makeSlider('suhu', suhuSlides.length, i => {
    //         cur.suhu = i;
    //         const s = suhuSlides[i];
    //         const has = s.labels.length > 0;
    //         chart.data.labels = s.labels;
    //         KEYS.forEach((k, d) => chart.data.datasets[d].data = s[k]);
    //         chart.update();
    //         document.getElementById('suhuEmpty').style.display = has ? 'none' : 'flex';
    //         document.getElementById('suhuSub').textContent = 'Per jam · ' + s.judul + (has ? '' : ' · Belum ada data');
    //     }, Math.max(0, suhuSlides.findIndex(s => s.key === END)));
    // });

    // ---------- Tonase (satu slide per tahun) ----------
        safe('tonase', () => {
            const el = document.getElementById('chartTonase');
            let slide = { labels: [], bulan: [], data: [], total: 0 }, avg = 0, hoverT = -1;

            const tonasePlugin = {
                id: 'tonasePlugin',
                afterDatasetsDraw(chart) {
                    if (!slide.data.length) return;
                    const { ctx, chartArea: area, scales: { y } } = chart;
                    const bars = chart.getDatasetMeta(0).data;
                    ctx.save();
                    const ay = y.getPixelForValue(avg);
                    ctx.setLineDash([6, 5]);
                    ctx.strokeStyle = 'rgba(18,48,74,.45)'; ctx.lineWidth = 1.2;
                    ctx.beginPath(); ctx.moveTo(area.left, ay); ctx.lineTo(area.right, ay); ctx.stroke();
                    ctx.setLineDash([]);

                    const txt = 'Rata-rata ' + fmt(avg);
                    ctx.font = '600 10px "Plus Jakarta Sans", sans-serif';
                    const w = ctx.measureText(txt).width + 14;
                    ctx.fillStyle = '#0B7F7C';
                    ctx.beginPath();
                    if (ctx.roundRect) ctx.roundRect(area.right - w, ay - 20, w, 17, 8); else ctx.rect(area.right - w, ay - 20, w, 17);
                    ctx.fill();
                    ctx.fillStyle = '#fff'; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
                    ctx.fillText(txt, area.right - w / 2, ay - 11.5);

                    bars.forEach((bar, i) => {
                        const active = i === hoverT, dim = hoverT !== -1 && !active;
                        ctx.font = (active ? '800 13px' : '700 11px') + ' "Plus Jakarta Sans", sans-serif';
                        ctx.fillStyle = dim ? 'rgba(18,48,74,.35)' : '#12304A';
                        ctx.textAlign = 'center'; ctx.textBaseline = 'bottom';
                        ctx.fillText(fmt(slide.data[i]), bar.x, bar.y - (active ? 8 : 5));
                    });
                    ctx.restore();
                }
            };

            const gradient = (chart, i, dim) => {
                const c = COLORS[(i || 0) % COLORS.length], a = chart.chartArea;
                if (!a) return c;
                const g = chart.ctx.createLinearGradient(0, a.top, 0, a.bottom);
                g.addColorStop(0, rgba(c, dim ? .30 : 1));
                g.addColorStop(1, rgba(c, dim ? .15 : .68));
                return g;
            };

            const chart = new Chart(el, {
                type: 'bar',
                plugins: [tonasePlugin],
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Tonase (Ton)', data: [],
                        backgroundColor: c => gradient(c.chart, c.dataIndex, hoverT !== -1 && hoverT !== c.dataIndex),
                        borderColor: c => hoverT === c.dataIndex ? '#ffffff' : 'rgba(255,255,255,0)',
                        borderWidth: c => hoverT === c.dataIndex ? 2 : 0,
                        borderRadius: 10, borderSkipped: false, maxBarThickness: 52
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    layout: { padding: { top: 28, right: 6 } },
                    animation: { duration: 600, easing: 'easeOutQuart' },
                    interaction: { mode: 'index', intersect: false },
                    onHover(e, els, c) {
                        const idx = els.length ? els[0].index : -1;
                        e.native.target.style.cursor = idx >= 0 ? 'pointer' : 'default';
                        if (idx !== hoverT) { hoverT = idx; c.update('none'); }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            ...tooltipStyle,
                            callbacks: {
                                title: c => (slide.bulan[c[0].dataIndex] || '') + ' · ' + (slide.labels[c[0].dataIndex] || ''),
                                label: c => ' ' + fmt(c.parsed.y) + ' Ton',
                                afterLabel: c => {
                                    if (!avg) return '';
                                    const d = (c.parsed.y - avg) / avg * 100;
                                    return ' ' + (d >= 0 ? '▲ +' : '▼ ') + d.toFixed(1) + '% dari rata-rata';
                                }
                            }
                        }
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: { font: { size: 10, weight: '600' } } },
                        y: { beginAtZero: true, grid: { color: 'rgba(18,48,74,.10)' }, border: { display: false }, ticks: { callback: v => fmt(v) } }
                    }
                }
            });
            el.addEventListener('mouseleave', () => { hoverT = -1; chart.update('none'); });

            makeSlider('tonase', tonaseSlides.length, i => {
                cur.tonase = i;
                const s = tonaseSlides[i];
                slide = s; hoverT = -1;
                avg = s.data.length ? s.total / s.data.length : 0;
                chart.data.labels = s.bulan.map(b => String(b).slice(0, 3));
                chart.data.datasets[0].data = s.data;
                chart.update();
                document.getElementById('tonaseEmpty').style.display = s.data.length ? 'none' : 'flex';
                document.getElementById('tonaseSub').textContent = 'Total output per bulan · ' + s.judul;
                document.getElementById('tonaseTotal').textContent = fmt(s.total) + ' Ton';
            }, Math.max(0, tonaseSlides.findIndex(s => s.key === String(END).slice(0, 4))));
        });

        // ---------- Pie 3D (diisi ulang tiap slide) ----------
function makePie(canvasId, legendId, wrapId, unit) {
    const pieCanvas = document.getElementById(canvasId);
    const legendBox = document.getElementById(legendId);
    const wrap = document.getElementById(wrapId);

    const TILT = 0.82, DEPTH = 14, EXPLODE = 16, SHIFT = 8;
    let rows = [], total = 0, hoverIdx = -1;

    const pie3d = {
        id: 'pie3d',
        beforeDatasetDraw(chart, args) {
            const ctx = chart.ctx, arcs = args.meta.data;
            if (!arcs.length) return;
            const cx = arcs[0].x, cy = arcs[0].y;
            ctx.save();
            ctx.translate(cx, cy);
            ctx.scale(1, TILT);
            ctx.translate(-cx, -cy + SHIFT);
            for (let d = DEPTH; d >= 1; d--) {
                arcs.forEach(a => {
                    const mid = (a.startAngle + a.endAngle) / 2;
                    const off = a.options.offset || 0;
                    const x = a.x + Math.cos(mid) * off, y = a.y + Math.sin(mid) * off + d;
                    ctx.beginPath();
                    ctx.moveTo(x, y);
                    ctx.arc(x, y, a.outerRadius, a.startAngle, a.endAngle);
                    ctx.closePath();
                    ctx.fillStyle = a.options.backgroundColor; ctx.fill();
                    ctx.fillStyle = 'rgba(0,0,0,0.4)'; ctx.fill();
                });
            }
        },
        afterDatasetDraw(chart) { chart.ctx.restore(); }
    };

    const pieChart = new Chart(pieCanvas, {
        type: 'pie',
        plugins: [pie3d],
        data: { labels: [], datasets: [{ data: [], backgroundColor: [], borderColor: 'rgba(255,255,255,0.7)', borderWidth: 1, offset: [] }] },
        options: {
            responsive: true, maintainAspectRatio: false,
            layout: { padding: { top: 16, bottom: 26, left: 30, right: 30 } },
            animation: { duration: 300 },
            events: [],
            plugins: { legend: { display: false }, tooltip: { enabled: false } }
        }
    });

    const tipHtml = i => {
        const c = COLORS[i % COLORS.length];
        return `<b><i class="db-dot" style="background:${c}"></i>${esc(rows[i].nama)}</b>`
        + `<span>${rows[i].jumlah} ${unit} · ${(rows[i].jumlah / total * 100).toFixed(1)}%</span>`;
    };

    function pieIndexAt(mx, my) {
        const arcs = pieChart.getDatasetMeta(0).data;
        if (!arcs.length) return -1;
        const cx = arcs[0].x, cy = arcs[0].y;
        const py = cy - SHIFT + (my - cy) / TILT;
        for (let i = 0; i < arcs.length; i++) {
            const a = arcs[i];
            const mid = (a.startAngle + a.endAngle) / 2;
            const off = pieChart.data.datasets[0].offset[i] || 0;
            const dx = mx - (cx + Math.cos(mid) * off), dy = py - (cy + Math.sin(mid) * off);
            let ang = Math.atan2(dy, dx);
            if (ang < a.startAngle - 1e-6) ang += Math.PI * 2;
            if (Math.hypot(dx, dy) <= a.outerRadius && ang >= a.startAngle && ang <= a.endAngle) return i;
        }
        return -1;
    }

    function setActive(idx) {
        hoverIdx = idx;
        pieChart.data.datasets[0].offset = rows.map((_, i) => i === idx ? EXPLODE : 0);
        pieChart.update();
        legendBox.querySelectorAll('.db-legend').forEach(l => l.classList.toggle('is-active', +l.dataset.idx === idx));
    }

    legendBox.addEventListener('mouseover', e => {
        const l = e.target.closest('.db-legend');
        if (!l) return;
        const idx = +l.dataset.idx;
        if (idx !== hoverIdx) setActive(idx);
        showTip(tipHtml(idx), 0, 0, l.getBoundingClientRect());
    });
    legendBox.addEventListener('mouseleave', () => { setActive(-1); hideTip(); });

    pieCanvas.addEventListener('mousemove', e => {
        const r = pieCanvas.getBoundingClientRect();
        const idx = pieIndexAt(e.clientX - r.left, e.clientY - r.top);
        if (idx !== hoverIdx) setActive(idx);
        if (idx >= 0) showTip(tipHtml(idx), e.clientX, e.clientY); else hideTip();
    });
    pieCanvas.addEventListener('mouseleave', () => { setActive(-1); hideTip(); });

    return {
        render(newRows) {
            rows = newRows; hoverIdx = -1; hideTip();
            total = rows.reduce((a, r) => a + (+r.jumlah), 0);
            const ds = pieChart.data.datasets[0];
            pieChart.data.labels = rows.map(r => r.nama);
            ds.data = rows.map(r => +r.jumlah);
            ds.backgroundColor = rows.map((_, i) => COLORS[i % COLORS.length]);
            ds.offset = rows.map(() => 0);
            wrap.classList.toggle('is-empty', !rows.length);
            legendBox.innerHTML = rows.map((r, i) => {
                const c = COLORS[i % COLORS.length];
                return `<div class="db-legend" data-idx="${i}" style="--c:${c}">
                        <i class="db-dot" style="background:${c}"></i>
                        <span class="db-legend-name">${esc(r.nama)}</span>
                <span class="db-legend-val"><b>${r.jumlah}</b><em>${(r.jumlah / total * 100).toFixed(1)}%</em></span></div>`;
            }).join('');
            pieChart.update();
        }
    };
}

    // ---------- Ketidaksesuaian ----------
safe('ketidaksesuaian', () => {
    const pie = makePie('chartKet', 'legendKet', 'ketPie', 'kasus');
    makeSlider('ket', ketSlides.length, i => {
        cur.ket = i;
        const s = ketSlides[i];
        pie.render(s.rows);
        document.getElementById('ketSub').textContent = 'Distribusi rasio kategori reject · ' + s.judul;
        document.getElementById('ketTotal').textContent = s.total + ' Kasus';
    }, startAt(ketSlides));
});

    // ---------- Kontaminasi ----------
safe('kontaminasi', () => {
    const pie = makePie('chartKontam', 'legendKontam', 'kontamPie', 'temuan');
    makeSlider('kontam', kontamSlides.length, i => {
        cur.kontam = i;
        const s = kontamSlides[i];
        pie.render(s.rows);
        document.getElementById('kontamSub').textContent = 'Distribusi jenis kontaminan · ' + s.judul;
        document.getElementById('kontamBadge').textContent = s.total + ' Temuan';
    }, startAt(kontamSlides));
});

    // ---------- Parameter Finish Good ----------
safe('parameter', () => {
    makeSlider('stat', DAYS.length, i => {
        cur.stat = i;
        const d = DAYS[i], day = statDaily[d] || {};
        document.getElementById('statSub').textContent = 'Min, max, rata-rata · ' + tgl(d);
        document.getElementById('statBody').innerHTML = STAT_DEF.map(p => {
            const a = day[p.key];
            const f = v => (+v).toFixed(p.dec) + p.unit;
            const avg = a ? a.sum / a.n : 0;
            const pos = a && a.max > a.min ? (avg - a.min) / (a.max - a.min) * 100 : 50;
            return `<div class="db-par" style="--c:${p.color}">
        <div class="db-par-head"><i class="bx ${p.icon}"></i><span>${esc(p.label)}</span><small>${a ? a.n + ' data' : 'Belum ada data'}</small></div>
        <div class="db-par-row">
            <span>MIN<b>${a ? f(a.min) : '-'}</b></span>
            <span class="is-avg">RATA-RATA<b>${a ? f(avg) : '-'}</b></span>
            <span class="is-max">MAX<b>${a ? f(a.max) : '-'}</b></span>
        </div>
            <div class="db-par-bar">${a ? `<i style="left:${pos.toFixed(1)}%"></i>` : ''}</div>
        </div>`;
    }).join('');
    }, DAYS.length - 1);
});

// ---------- Suhu Pusat Produk (satu slide per hari) ----------
safe('suhupusat', () => {
    const data = <?= json_encode($suhu_pusat); ?> || {};
    const bad = v => v < 50 || v > 60;
    const days = [];
    for (let t = Date.parse(START); t <= Date.parse(END); t += 864e5) days.push(new Date(t).toISOString().slice(0, 10));
        const tgl = d => d.slice(8, 10) + '/' + d.slice(5, 7) + '/' + d.slice(0, 4);
    const num = (v, o) => `<b class="${bad(v) ? 'is-out' : ''}"${bad(v) ? ' style="color:#dc3545"' : ''}>${v.toFixed(1)}</b>`;

    makeSlider('core', days.length, i => {
        const d = days[i], a = data[d];
        document.getElementById('coreSub').textContent = 'Standar 50–60°C · ' + tgl(d) + (a ? ' · ' + a.n + ' data' : '');
        const cell = (l, v) => `<span>${l}<b class="${bad(v) ? 'is-out' : ''}">${v.toFixed(1)}</b></span>`;
        document.getElementById('coreBody').innerHTML = !a
        ? '<div class="db-core-foot">Belum ada data pada tanggal ini</div>'
        : `<div class="db-core-row">${cell('MIN', a.min)}${cell('RATA-RATA', a.sum / a.n)}${cell('MAX', a.max)}</div>`
        + (a.out ? `<div class="db-core-foot is-out">⚠ Di luar standar: ${a.out} dari ${a.n} data</div>`
         : '<div class="db-core-foot">Sesuai standar</div>');
    }, Math.max(0, days.length - 1));

    // Detail: rekap per hari pada periode
    document.querySelector('[data-detail="core"]').addEventListener('click', () => {
        const rows = days.map(d => {
            const a = data[d];
            if (!a) return `<tr><td class="t-name">${tgl(d)}</td><td class="t-c">-</td><td class="t-c">-</td><td class="t-c">-</td><td class="t-c">0</td><td class="t-c">-</td></tr>`;
            return `<tr><td class="t-name">${tgl(d)}</td><td class="t-c">${num(a.min)}</td><td class="t-c">${num(a.sum / a.n)}</td><td class="t-c">${num(a.max)}</td><td class="t-c">${a.n}</td>`
            + `<td class="t-c">${a.out ? '<b style="color:#dc3545">' + a.out + ' di luar standar</b>' : 'Sesuai'}</td></tr>`;
        }).join('');
        openModal('Suhu Pusat Produk (standar 50–60°C)',
    `<div class="db-table-wrap"><table class="db-table"><thead><tr><th>Tanggal</th><th class="t-c">Min</th><th class="t-c">Rata-rata</th><th class="t-c">Max</th><th class="t-c">Jumlah Data</th><th class="t-c">Keterangan</th></tr></thead><tbody>${rows}</tbody></table></div>`);
    });
});

    // ---------- View Details ----------
const barCell = (pct, color) => `<div class="db-pct"><div class="db-bar"><i style="width:${pct.toFixed(1)}%;background:${color}"></i></div><span>${pct.toFixed(1)}%</span></div>`;

function detailSuhu() {
    const s = suhuSlides[cur.suhu];
    if (!s) return;
    const title = 'Rekap Suhu & RH Ruang Produksi Bubble · ' + s.judul;
    if (!s.labels.length) return openModal(title, '<div class="db-modal-empty">Tidak ada data suhu pada tanggal ini</div>');
    const cell = (d, v) => v == null ? '-' : (isOut(d, +v) ? `<b style="color:#dc3545">${esc(v)}</b>` : esc(v));
    const rows = s.labels.map((t, r) =>
`<tr><td class="t-name">${esc(t)}</td><td class="t-c">${cell(0, s.suhu[r])}</td><td class="t-c">${cell(1, s.rh[r])}</td></tr>`
).join('');
    openModal(title,
`<div class="db-table-wrap"><table class="db-table"><thead><tr><th>Pukul</th><th class="t-c">Suhu (°C)</th><th class="t-c">RH (%)</th></tr></thead><tbody>${rows}</tbody></table></div>`);
}

function detailTonase() {
    const s = tonaseSlides[cur.tonase];
    if (!s) return;
    const title = 'Tonase Produksi · ' + s.judul;
    if (!s.data.length) return openModal(title, '<div class="db-modal-empty">Tidak ada data pada tahun ini</div>');
    const avg = s.total / s.data.length, max = Math.max(...s.data);
    const rows = s.data.map((v, i) => `<tr>
            <td class="t-name"><i class="db-dot" style="background:${COLORS[i % COLORS.length]}"></i>${esc(s.bulan[i])}</td>
            <td class="t-c">${s.rows[i].hk}</td>
            <td class="t-r"><b>${fmt(v)} Ton</b></td>
        <td>${barCell(max ? v / max * 100 : 0, COLORS[i % COLORS.length]).replace(/<span>.*?<\/span>/, '')}</td></tr>`).join('');
    openModal(title,
        `<div class="db-modal-sum"><span>Total<b>${fmt(s.total)} Ton</b></span><span>Rata-rata<b>${fmt(avg)} Ton</b></span><span>Jumlah bulan<b>${s.data.length}</b></span></div>
        <div class="db-table-wrap"><table class="db-table"><thead><tr><th>Bulan</th><th class="t-c">Hari Kerja</th><th class="t-r">Tonase</th><th>Perbandingan</th></tr></thead><tbody>${rows}</tbody></table></div>`);
}

function detailList(title, s, unit, recs, withKode) {
    if (!s.rows.length) return openModal(title + ' · ' + s.judul, '<div class="db-modal-empty">Tidak ada data pada periode ini</div>');
    const rows = s.rows.map((r, i) => {
        const c = COLORS[i % COLORS.length];
        return `<tr><td class="t-c t-no">${i + 1}</td>
                <td class="t-name"><i class="db-dot" style="background:${c}"></i>${esc(r.nama)}</td>
                <td class="t-c"><b>${r.jumlah}</b></td>
        <td>${barCell(r.jumlah / s.total * 100, c)}</td></tr>`;
    }).join('');

    const list = recs.filter(r => String(r.tanggal).slice(0, 7) === s.key);
    const recRows = list.map((r, i) => `<tr><td class="t-c t-no">${i + 1}</td>
            <td class="t-name">${tgl(String(r.tanggal))}</td>
            <td>${esc(r.produk) || '-'}</td>
        ${withKode ? `<td>${esc(r.kode_produksi) || '-'}</td>` : ''}
        <td>${esc(r.nama)}</td></tr>`).join('');

    openModal(title + ' · ' + s.judul,
        `<div class="db-modal-sum"><span>Total<b>${s.total} ${unit}</b></span><span>Kategori<b>${s.rows.length}</b></span></div>
        <div class="db-table-wrap"><table class="db-table"><thead><tr><th class="t-c">No</th><th>Kategori</th><th class="t-c">Jumlah</th><th>Persentase</th></tr></thead><tbody>${rows}</tbody></table></div>
        <h6 style="margin:16px 0 8px;font-size:13px;font-weight:800;color:var(--cb-ink)">Rincian Kejadian</h6>
        <div class="db-table-wrap"><table class="db-table"><thead><tr><th class="t-c">No</th><th>Tanggal</th><th>Nama Produk</th>${withKode ? '<th>Kode Produksi</th>' : ''}<th>Kategori</th></tr></thead><tbody>${recRows}</tbody></table></div>`);
}

function detailStat() {
    const f = (p, v) => (+v).toFixed(p.dec) + p.unit;
    const rows = DAYS.map(d => {
        const day = statDaily[d] || {};
        const cells = STAT_DEF.map(p => {
            const a = day[p.key];
            return a ? `<td class="t-c">${f(p, a.min)} / <b>${f(p, a.sum / a.n)}</b> / ${f(p, a.max)}</td>` : '<td class="t-c">-</td>';
        }).join('');
        return `<tr><td class="t-name">${tgl(d)}</td>${cells}</tr>`;
    }).join('');
    const heads = STAT_DEF.map(p => `<th class="t-c">${esc(p.label)}<br><small>min / rata-rata / max</small></th>`).join('');
    openModal('Parameter Finish Good',
`<div class="db-table-wrap"><table class="db-table"><thead><tr><th>Tanggal</th>${heads}</tr></thead><tbody>${rows}</tbody></table></div>`);
}

const DETAIL = {
   suhu:   detailSuhu,
   tonase: detailTonase,
   ket:    () => detailList('Ketidaksesuaian Produk', ketSlides[cur.ket], 'Kasus', ketRows, false),
   kontam: () => detailList('Kontaminasi Benda Asing', kontamSlides[cur.kontam], 'Temuan', kontamRows, true),
   stat:   detailStat
};
document.addEventListener('click', e => {
    const b = e.target.closest('[data-detail]');
    if (b && DETAIL[b.dataset.detail]) safe('detail', DETAIL[b.dataset.detail]);
});
})();
</script>