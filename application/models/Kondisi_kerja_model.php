<?php
defined('BASEPATH') or exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');
use Ramsey\Uuid\Uuid;

class Kondisi_kerja_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('login_model');
    }

    /* =====================================================
     * BAGIAN 1 : AMBIL DATA
     * ===================================================== */

    // Semua data aktif (belum dihapus), terbaru di atas
    public function get_all()
    {
       $this->db->where('is_audit', 0);
       $this->db->order_by('created_at', 'DESC');
       return $this->db->get('kondisi_kerja_active')->result(); 
   }

    // Satu data berdasarkan uuid
   public function get_by_uuid($uuid)
   {
    $this->db->where('uuid', $uuid);
    return $this->db->get('kondisi_kerja_active')->row();
}

    /* =====================================================
     * BAGIAN 2 : TAMBAH & EDIT DATA
     * ===================================================== */

    // Ambil input form; jika berupa array, gabung dengan koma
    private function _post($key)
    {
        $v = $this->input->post($key);
        return is_array($v) ? implode(',', $v) : (string) $v;
    }

    private function _form_data($username)
    {
        $fields = [
            'kondisi',
            'problem',
            'tindakan_koreksi',
            'verifikasi_koreksi'
        ];

        $data = [
            'date'        => $this->_post('date'),
            'shift'       => $this->_post('shift'),
            'area'        => $this->_post('area'),
            'pukul'       => $this->_post('pukul'),
            'nama'        => $username,
            'modified_at' => date('Y-m-d H:i:s'),
        ];

        foreach ($fields as $field) {
            $value = $this->input->post($field);

            $data[$field] = json_encode(
                is_array($value) ? $value : [],
                JSON_UNESCAPED_UNICODE
            );
        }

        return $data;
    }

    public function insert($username)
    {
        $data = $this->_form_data($username);
        $data['uuid'] = Uuid::uuid4()->toString();

        $this->db->insert('kondisi_kerja', $data);

        return $this->db->affected_rows() > 0;
    }

    public function update($uuid, $username)
    {
        $this->db->set('tgl_spv', "IF(status_spv = 2, NULL, tgl_spv)", false);
        $this->db->set('supervisor', "IF(status_spv = 2, NULL, supervisor)", false);
        $this->db->set('status_spv', "IF(status_spv = 2, 0, status_spv)", false);
        $this->db->where('uuid', $uuid);
        $this->db->update('kondisi_kerja', $this->_form_data($username));

        return $this->db->affected_rows() > 0;
    }

    /* =====================================================
     * BAGIAN 3 : HAPUS (SOFT DELETE) & PULIHKAN
     * ===================================================== */

    public function delete($uuid)
    {
        $this->db->group_start()
        ->where('uuid', $uuid)
        ->or_where('source_uuid', $uuid)
        ->group_end()
        ->where('deleted_at IS NULL', null, false)
        ->update('kondisi_kerja', array('deleted_at' => date('Y-m-d H:i:s')));
        return $this->db->affected_rows() > 0;
    }

    public function restore($uuid)
    {
        $this->db->group_start()
        ->where('uuid', $uuid)
        ->or_where('source_uuid', $uuid)
        ->group_end()
        ->where('deleted_at IS NOT NULL', null, false)
        ->update('kondisi_kerja', array('deleted_at' => null));
        return $this->db->affected_rows() > 0;
    }

    /* =====================================================
     * BAGIAN 4 : VERIFIKASI SATU DATA
     * Status: 0 = belum, 1 = ya (disetujui / diketahui), 2 = tidak
     * ===================================================== */

    // Persetujuan Supervisor untuk SATU data
    public function update_spv($uuid, $status, $nama)
    {
        $now = date('Y-m-d H:i:s');

        $this->db->where('uuid', $uuid);
        $this->db->update('kondisi_kerja', array(
            'status_spv'  => $status,
            'tgl_spv'     => $now,
            'supervisor'  => $nama,
            'modified_at' => $now,
        ));
        return $this->db->affected_rows() > 0;
    }

    // Diketahui Produksi untuk SATU data
    public function update_produksi($uuid, $status, $nama)
    {
        $now = date('Y-m-d H:i:s');

        $this->db->where('uuid', $uuid);
        $this->db->update('kondisi_kerja', array(
            'status_produksi' => $status,
            'tgl_produksi'    => $now,
            'produksi'        => $nama,
            'modified_at'     => $now,
        ));
        return $this->db->affected_rows() > 0;
    }

    /* =====================================================
     * BAGIAN 5 : VERIFIKASI BANYAK DATA (MULTI) PER TANGGAL
     * Hanya data pada tanggal tsb yang statusnya masih 0.
     * Return: jumlah data yang berhasil diubah.
     * ===================================================== */

    // Persetujuan Supervisor untuk SEMUA data pada satu tanggal
    public function update_spv_by_tanggal($tanggal, $status, $nama)
    {
        $now = date('Y-m-d H:i:s');

        $this->db->where('date', $tanggal);
        $this->db->where('is_audit', 0);
        $this->db->where('status_spv', 0);
        $this->db->where('status_produksi', 1); 
        $this->db->where('deleted_at IS NULL', null, false);
        $this->db->update('kondisi_kerja', array(
            'status_spv'  => $status,
            'tgl_spv'     => $now,
            'supervisor'  => $nama,
            'modified_at' => $now,
        ));
        return $this->db->affected_rows();
    }

    // Diketahui Produksi untuk SEMUA data pada satu tanggal
    public function update_produksi_by_tanggal($tanggal, $status, $nama)
    {
        $now = date('Y-m-d H:i:s');

        $this->db->where('date', $tanggal);
        $this->db->where('is_audit', 0);
        $this->db->where('status_produksi', 0);
        $this->db->where('deleted_at IS NULL', null, false);
        $this->db->update('kondisi_kerja', array(
            'status_produksi' => $status,
            'tgl_produksi'    => $now,
            'produksi'        => $nama,
            'modified_at'     => $now,
        ));
        return $this->db->affected_rows();
    }

    /* =====================================================
     * BAGIAN 6 : SERVER-SIDE DATATABLES
     * ===================================================== */

    private $trash_mode = false;

    public function set_trash_mode($status = false)
    {
        $this->trash_mode = $status;
    }

    // Index kolom DataTables -> kolom database (null = tidak bisa diurutkan)
    // Index: 0 cek | 1 no | 2 tanggal | 3 pukul | 4 area | 5 kondisi | 6 dibuat oleh | 7 status | 8 aksi
    private $column_order = [null, null, 'date', 'pukul', 'area', 'kondisi', 'nama', 'status_spv', null];

    // Trash: 0 no | 1 tanggal | 2 pukul | 3 area | 4 kondisi | 5 dibuat oleh | 6 dihapus | 7 aksi
    private $column_order_trash = [null, 'date', 'pukul', 'area', 'kondisi', 'nama', 'deleted_at', null];

    // Kolom yang ikut dicari
    private $column_search = ['date', 'shift', 'pukul', 'area', 'kondisi', 'problem', 'tindakan_koreksi', 'verifikasi_koreksi', 'nama', 'supervisor', 'produksi'];

    // Query dasar, dipakai bersama oleh count_filtered() dan get_datatables()
    private function _datatables_query($tanggal = null, $search = null)
    {
        if ($this->trash_mode) {
            $this->db->from('kondisi_kerja');
            $this->db->where('deleted_at IS NOT NULL', null, false);
            $this->db->where('is_audit', 0);
        } else {
            $this->db->from('kondisi_kerja_active');
            $this->_filter_mode();
        }

        if (!empty($tanggal)) {
            $this->db->where('date', $tanggal);
        }

        if (!empty($search)) {
            $this->db->group_start();
            foreach ($this->column_search as $i => $col) {
                if ($i === 0) {
                    $this->db->like($col, $search);
                } else {
                    $this->db->or_like($col, $search);
                }
            }
            $this->db->group_end();
        }
    }

    // recordsTotal
    public function count_all()
    {
        if ($this->trash_mode) {
            $this->db->where('deleted_at IS NOT NULL', null, false);
            $this->db->where('is_audit', 0);
            return $this->db->count_all_results('kondisi_kerja');
        }
        $this->_filter_mode();
        return $this->db->count_all_results('kondisi_kerja_active');
    }

    // recordsFiltered
    public function count_filtered($tanggal = null, $search = null)
    {
        $this->_datatables_query($tanggal, $search);
        return $this->db->count_all_results();
    }

    // Data untuk satu halaman
    public function get_datatables($tanggal = null, $search = null, $order_idx = null, $order_dir = 'desc', $start = 0, $length = 10)
    {
        $this->_datatables_query($tanggal, $search);

        $map = $this->trash_mode ? $this->column_order_trash : $this->column_order;

        if ($order_idx !== null && isset($map[$order_idx]) && $map[$order_idx] !== null) {
            $dir = strtolower($order_dir) === 'asc' ? 'ASC' : 'DESC';
            $this->db->order_by($map[$order_idx], $dir);
        }

        // urutan pasti bila nilai kolom sama
        if ($this->trash_mode) {
            $this->db->order_by('deleted_at', 'DESC');
        } else {
            $this->db->order_by('date', 'DESC');
            $this->db->order_by('pukul', 'DESC');
            $this->db->order_by('created_at', 'DESC');
        }

        if ((int) $length === 0) {
            $length = 10;
        }
        if ((int) $length !== -1) {
            $this->db->limit((int) $length, (int) $start);
        }

        return $this->db->get()->result();
    }

    // Ringkasan (total, diketahui produksi, disetujui SPV), mengikuti filter tanggal
    public function get_summary($tanggal = null)
    {
        $this->db->select('COUNT(*) AS total,
           COALESCE(SUM(status_produksi = 1),0) AS produksi,
           COALESCE(SUM(status_spv = 1),0) AS spv', false);
        $this->db->where('is_audit', 0);
        if (!empty($tanggal)) {
            $this->db->where('date', $tanggal);
        }
        $r = $this->db->get('kondisi_kerja_active')->row();

        return [
            'total'    => (int) $r->total,
            'produksi' => (int) $r->produksi,
            'spv'      => (int) $r->spv,
        ];
    }

    // Jumlah data pada satu tanggal yang statusnya masih 0 ($jenis: 'SPV' / 'Produksi')
    public function count_belum($jenis, $tanggal)
    {
        $kolom = ($jenis === 'SPV') ? 'status_spv' : 'status_produksi';
        $this->db->where('is_audit', 0);
        $this->db->where('date', $tanggal);
        $this->db->where($kolom, 0);
        if ($jenis === 'SPV') {
            $this->db->where('status_produksi', 1);   // ← tambah
        }
        return $this->db->count_all_results('kondisi_kerja_active');
    }

    /* ---------- FORMAT BARIS ---------- */

    private function _fmt_pukul($pukul)
    {
        return !empty($pukul) ? date('H:i', strtotime($pukul)) : '';
    }

    private function _fmt_kondisi_kerja($value, $field)
    {
        $items = [
            'higiene_karyawan' => 'Higiene Karyawan',
            'kebersihan_area'  => 'Kebersihan Area dan Mesin'
        ];

        if ($value === null || trim($value) === '') {
            return '';
        }

        $data = json_decode($value, true);

    // Format baru: JSON
        if (
            is_array($data) &&
            array_key_exists('higiene_karyawan', $data)
        ) {
            $html = '';

            foreach ($items as $key => $label) {
                $isi = isset($data[$key]) ? trim($data[$key]) : '';

                $html .= '<div><strong>' . $label . ':</strong> '
                . html_escape($isi) . '</div>';
            }

            return $html;
        }

    // Format lama: teks dipisahkan koma
        return html_escape($value);
    }
    
    public function format_datatable_row($val, $no, $options = [])
    {
        $lblSpv  = [0 => 'Belum Disetujui', 1 => 'Disetujui', 2 => 'Tidak Disetujui'];
        $lblProd = [0 => 'Belum Diketahui', 1 => 'Diketahui', 2 => 'Tidak Diketahui'];
        $fmt     = function ($d) { return $d ? date('d-m-Y H:i', strtotime($d)) : ''; };

        $s_spv  = (int) $val->status_spv;
        $s_prod = (int) $val->status_produksi;
        $uuid   = html_escape($val->uuid);

        $cek = '<input type="checkbox" class="row-check" value="' . $uuid . '">';
        $tgl = '<div>' . date('d-m-Y', strtotime($val->date)) . '</div><div class="cell-sub">Shift ' . html_escape($val->shift) . '</div>';

        $status = '<div class="status-stack">'
        . '<button type="button" class="status-badge status-' . $s_prod . ' btn-status" data-jenis="Produksi" data-status="' . $s_prod . '"'
        . ' data-nama="' . html_escape((string) $val->produksi) . '" data-tgl="' . $fmt($val->tgl_produksi) . '">Produksi: ' . $lblProd[$s_prod] . '</button>'
        . '<button type="button" class="status-badge status-' . $s_spv . ' btn-status" data-jenis="SPV" data-status="' . $s_spv . '"'
        . ' data-nama="' . html_escape((string) $val->supervisor) . '" data-tgl="' . $fmt($val->tgl_spv) . '">SPV: ' . $lblSpv[$s_spv] . '</button>'
        . '</div>';

        $aksi = '<div class="action-group">';

        if (can_access('can access detail')) {
            $aksi .= '<button type="button" class="btn btn-info btn-icon btn-detail" title="Detail" data-row="' . htmlspecialchars(json_encode($val), ENT_QUOTES) . '"><i class="bx bx-show"></i></button>';
        }

        if ($s_spv !== 1 && can_access('can access edit button')) {
            $aksi .= '<a href="' . base_url('kondisi_kerja/edit/' . $val->uuid) . '" class="btn btn-warning btn-icon" title="Edit"><i class="bx bx-edit"></i></a>';
        }

        if ($s_prod !== 1 && can_access('can access approve button')) {
            $aksi .= '<button type="button" class="btn btn-produksi btn-icon btn-verif" title="Diketahui Produksi" data-uuid="' . $uuid . '" data-toggle="modal" data-target="#modalProduksi"><i class="bx bx-task"></i></button>';
        }

        if ($s_prod === 1 && $s_spv !== 1 && can_access('can access verify button')) {
            $aksi .= '<button type="button" class="btn btn-spv btn-icon btn-verif" title="Persetujuan SPV" data-uuid="' . $uuid . '" data-toggle="modal" data-target="#modalSpv"><i class="bx bx-badge-check"></i></button>';
        }

        if (can_access('can access delete button')) {
            $aksi .= '<a href="' . base_url('kondisi_kerja/hapus/' . $val->uuid) . '" class="btn btn-danger btn-icon" title="Hapus" onclick="return confirm(\'Pindahkan data ke sampah?\');"><i class="bx bx-trash"></i></a>';
        }

        $aksi .= '</div>';

        // Notifikasi hanya untuk user yang memiliki akses verifikasi SPV
        if ($s_prod !== 1 && can_access('can access verify button')) {
            $aksi .= '<div style="margin-top:6px;display:block;text-align:center;">'
            . '<span style="display:inline-block;padding:3px 8px;border-radius:6px;'
            . 'background:#fff3cd;color:#856404;border:1px solid #ffe08a;font-size:11px;font-weight:600;line-height:1.3;">'
            . '<i class="bx bx-time-five"></i> Menunggu diketahui Produksi</span></div>';
        }

        return [
            $cek,
            $no,
            $tgl,
            html_escape($this->_fmt_pukul($val->pukul)),
            html_escape($val->area),
            '<div style="white-space:nowrap;">' . $this->_fmt_kondisi_kerja($val->kondisi, 'kondisi') . '</div>',
            html_escape($val->nama),
            $status,
            $aksi,
        ];
    }

    public function format_trash_row($val, $no, $options = [])
    {
        $aksi = '<div class="action-group">'
        . '<a href="' . base_url('kondisi_kerja/restore/' . $val->uuid) . '" class="btn btn-success btn-icon" title="Pulihkan" onclick="return confirm(\'Pulihkan data ini?\');"><i class="bx bx-undo"></i></a>'
        . '</div>';

        return [
            $no,
            '<div>' . date('d-m-Y', strtotime($val->date)) . '</div><div class="cell-sub">Shift ' . html_escape($val->shift) . '</div>',
            html_escape($this->_fmt_pukul($val->pukul)),
            html_escape($val->area),
            '<div style="white-space:nowrap;">' . $this->_fmt_kondisi_kerja($val->kondisi, 'kondisi') . '</div>',
            html_escape($val->nama),
            date('d-m-Y H:i', strtotime($val->deleted_at)),
            $aksi,
        ];
    }

    /* ===== BAGIAN 7 : AUDIT ===== */
    private $audit_mode = false;

    public function set_audit_mode($status = false)
    {
        $this->audit_mode = $status;
    }

    // Halaman audit = semua salinan audit + data real yang belum punya salinan
    private function _filter_mode()
    {
        if ($this->audit_mode) {
            $this->db->where("(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS
                (SELECT 1 FROM kondisi_kerja_active a WHERE a.is_audit = 1 AND a.source_uuid = kondisi_kerja_active.uuid)))", null, false);
        } else {
            $this->db->where('is_audit', 0);
        }
    }

    public function get_audit_version($source_uuid)
    {
        return $this->db->where('source_uuid', $source_uuid)
        ->where('is_audit', 1)
        ->get('kondisi_kerja_active')->row();
    }

// Salin data real jadi data audit. Kalau salinan sudah ada, pakai yang lama.
    public function copy_to_audit($uuid)
    {
        $item = $this->get_by_uuid($uuid);
        if (!$item) return false;
        if ((int) $item->is_audit === 1) return $item;

        $existing = $this->get_audit_version($item->uuid);
        if ($existing) return $existing;

        $data = (array) $item;
        unset($data['id']);                    
        $data['uuid']        = Uuid::uuid4()->toString();
        $data['is_audit']    = 1;
        $data['source_uuid'] = $item->uuid;

        $this->db->insert('kondisi_kerja', $data);
        return $this->db->affected_rows() > 0 ? $this->get_by_uuid($data['uuid']) : false;
    }

// Hanya field isi form. Status SPV/Produksi dan nama pembuat tidak disentuh.
    public function update_audit($uuid)
    {
        $fields = [
            'kondisi',
            'problem',
            'tindakan_koreksi',
            'verifikasi_koreksi'
        ];

        $data = [
            'date'        => $this->_post('date'),
            'shift'       => $this->_post('shift'),
            'area'        => $this->_post('area'),
            'pukul'       => $this->_post('pukul'),
            'modified_at' => date('Y-m-d H:i:s'),
        ];

        foreach ($fields as $field) {
            $value = $this->input->post($field);

            $data[$field] = json_encode(
                is_array($value) ? $value : [],
                JSON_UNESCAPED_UNICODE
            );
        }

        $this->db->where('uuid', $uuid)->where('is_audit', 1)->update('kondisi_kerja', $data);
        return $this->db->affected_rows() > 0;
    }

    // Baris tabel audit: pakai baris index, hanya kolom Aksi (index 5) yang diganti
    public function format_audit_datatable_row($val, $no, $options = [])
    {
        $row = $this->format_datatable_row($val, $no, $options);

        $url = ((int) $val->is_audit === 1)
        ? base_url('kondisi_kerja/edit/' . $val->uuid)
        : base_url('kondisi_kerja/copy-to-audit/' . $val->uuid);

        if ((int) $val->is_audit === 1) {
            $row[8] = '<div class="action-group"><a href="' . base_url('kondisi_kerja/edit/' . $val->uuid) . '" class="btn btn-primary btn-icon" title="Edit Data Audit"><i class="bx bx-edit"></i></a></div>';
        } else {
            $row[8] = '<div class="action-group"><a href="' . base_url('kondisi_kerja/copy-to-audit/' . $val->uuid) . '" class="btn btn-primary btn-icon" title="Edit Data Audit (auto-copy jika belum ada)"><i class="bx bx-edit"></i></a></div>';
        }
        return $row;
    }
}