<?php
defined('BASEPATH') or exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');
use Ramsey\Uuid\Uuid;

class Retain_sample_report_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('login_model');
    }

    /* ===== BAGIAN 1 : AMBIL DATA ===== */

    public function get_by_uuid($uuid)
    {
        $this->db->where('uuid', $uuid);
        return $this->db->get('retain_sample_report_active')->row();
    }

    /* ===== BAGIAN 2 : TAMBAH & EDIT ===== */

    private function _form_data()
    {
        $storage = (string) $this->input->post('storage'); // 'dry' atau 'other'

        return array(
            'sample_type'          => (string) $this->input->post('sample_type'),
            'collection_date'      => (string) $this->input->post('collection_date'),
            'sample_storage_dry'   => $storage === 'dry' ? '✔' : '✘',
            'sample_storage_other' => $storage === 'other' ? '✔' : '✘',
            'description'          => (string) $this->input->post('description'),
            'production_code'      => (string) $this->input->post('production_code'),
            'best_before'          => (string) $this->input->post('best_before'),
            'quantity_g'           => (int) $this->input->post('quantity_g'),
            'remarks'              => (string) $this->input->post('remarks'),
            'note'                 => (string) $this->input->post('note'),
        );
    }

    public function insert($username)
    {
        $data = $this->_form_data();
        $data['uuid']        = Uuid::uuid4()->toString();
        $data['nama']        = $username;
        $data['modified_at'] = date('Y-m-d H:i:s');

        $this->db->insert('retain_sample_report', $data);
        return $this->db->affected_rows() > 0;
    }

    public function update($uuid, $username)
    {
        $data = $this->_form_data();
        $data['nama']        = $username;
        $data['modified_at'] = date('Y-m-d H:i:s');

        // Bila sebelumnya "Tidak Disetujui" SPV, kembalikan ke belum
        $this->db->set('tgl_spv', "IF(status_spv = 2, NULL, tgl_spv)", false);
        $this->db->set('supervisor', "IF(status_spv = 2, NULL, supervisor)", false);
        $this->db->set('status_spv', "IF(status_spv = 2, 0, status_spv)", false);

        $this->db->where('uuid', $uuid);
        $this->db->update('retain_sample_report', $data);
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
    ->update('retain_sample_report', array('deleted_at' => date('Y-m-d H:i:s')));
    return $this->db->affected_rows() > 0;
}

public function restore($uuid)
{
    $this->db->group_start()
    ->where('uuid', $uuid)
    ->or_where('source_uuid', $uuid)
    ->group_end()
    ->where('deleted_at IS NOT NULL', null, false)
    ->update('retain_sample_report', array('deleted_at' => null));
    return $this->db->affected_rows() > 0;
}

/* ===== BAGIAN 4 : VERIFIKASI SPV ===== */

public function update_spv($uuid, $status, $nama)
{
    $now = date('Y-m-d H:i:s');

    $this->db->where('uuid', $uuid);
    $this->db->update('retain_sample_report', array(
        'status_spv'  => $status,
        'tgl_spv'     => $now,
        'supervisor'  => $nama,
        'modified_at' => $now,
    ));
    return $this->db->affected_rows() > 0;
}

    // Semua data pada satu tanggal koleksi yang statusnya masih 0
public function update_spv_by_tanggal($tanggal, $status, $nama)
{
    $now = date('Y-m-d H:i:s');

    $this->db->where('collection_date', $tanggal);
    $this->db->where('is_audit', 0);
    $this->db->where('status_spv', 0);
    $this->db->where('deleted_at IS NULL', null, false);
    $this->db->update('retain_sample_report', array(
        'status_spv'  => $status,
        'tgl_spv'     => $now,
        'supervisor'  => $nama,
        'modified_at' => $now,
    ));
    return $this->db->affected_rows();
}

/* ===== BAGIAN 5 : SERVER-SIDE DATATABLES ===== */

private $trash_mode = false;

public function set_trash_mode($status = false)
{
    $this->trash_mode = $status;
}

    // Index: 0 cek | 1 no | 2 tanggal | 3 sample type | 4 penyimpanan | 5 description | 6 kode produksi
    //        7 best before | 8 qty | 9 remarks | 10 dibuat QC | 11 status | 12 aksi
private $column_order = [null, null, 'collection_date', 'sample_type', 'sample_storage_dry', 'description', 'production_code', 'best_before', 'quantity_g', 'remarks', 'nama', 'status_spv', null];

    // Trash: 0 no | 1 tanggal | 2 description | 3 dibuat oleh | 4 dihapus | 5 aksi
private $column_order_trash = [null, 'collection_date', 'description', 'nama', 'deleted_at', null];

private $column_search = ['sample_type', 'collection_date', 'description', 'production_code', 'best_before', 'remarks', 'note', 'nama', 'supervisor'];

private function _datatables_query($tanggal = null, $search = null)
{
    if ($this->trash_mode) {
        $this->db->from('retain_sample_report');
        $this->db->where('deleted_at IS NOT NULL', null, false);
        $this->db->where('is_audit', 0);
    } else {
        $this->db->from('retain_sample_report_active');
        $this->_filter_mode();
    }

    if (!empty($tanggal)) {
        $this->db->where('collection_date', $tanggal);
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

public function count_all()
{
    if ($this->trash_mode) {
        $this->db->where('deleted_at IS NOT NULL', null, false);
        $this->db->where('is_audit', 0);
        return $this->db->count_all_results('retain_sample_report');
    }
    $this->_filter_mode();
    return $this->db->count_all_results('retain_sample_report_active');
}

public function count_filtered($tanggal = null, $search = null)
{
    $this->_datatables_query($tanggal, $search);
    return $this->db->count_all_results();
}

public function get_datatables($tanggal = null, $search = null, $order_idx = null, $order_dir = 'desc', $start = 0, $length = 10)
{
    $this->_datatables_query($tanggal, $search);

    $map = $this->trash_mode ? $this->column_order_trash : $this->column_order;

    if ($order_idx !== null && isset($map[$order_idx]) && $map[$order_idx] !== null) {
        $dir = strtolower($order_dir) === 'asc' ? 'ASC' : 'DESC';
        $this->db->order_by($map[$order_idx], $dir);
    }

    if ($this->trash_mode) {
        $this->db->order_by('deleted_at', 'DESC');
    } else {
        $this->db->order_by('collection_date', 'DESC');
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

public function get_summary($tanggal = null)
{
    $this->db->select('COUNT(*) AS total, COALESCE(SUM(status_spv = 1),0) AS spv', false);
    $this->db->where('is_audit', 0);
    if (!empty($tanggal)) {
        $this->db->where('collection_date', $tanggal);
    }
    $r = $this->db->get('retain_sample_report_active')->row();

    return [
        'total' => (int) $r->total,
        'spv'   => (int) $r->spv,
    ];
}

public function count_belum($tanggal)
{
    $this->db->where('collection_date', $tanggal);
    $this->db->where('is_audit', 0);
    $this->db->where('status_spv', 0);
    return $this->db->count_all_results('retain_sample_report_active');
}

/* ===== FORMAT BARIS ===== */

public function format_datatable_row($val, $no, $options = [])
{
    $lblSpv = [0 => 'Belum Disetujui', 1 => 'Disetujui', 2 => 'Tidak Disetujui'];
    $fmt    = function ($d) { return $d ? date('d-m-Y H:i', strtotime($d)) : ''; };

    $s_spv = (int) $val->status_spv;
    $uuid  = html_escape($val->uuid);

    $cek = '<input type="checkbox" class="row-check" value="' . $uuid . '">';

    $simpan = array();
    if ($val->sample_storage_dry === '✔') {
        $simpan[] = 'Dry';
    }
    if ($val->sample_storage_other === '✔') {
        $simpan[] = 'Other';
    }

    $status = '<div class="status-stack">'
    . '<button type="button" class="status-badge status-' . $s_spv . ' btn-status" data-status="' . $s_spv . '"'
    . ' data-nama="' . html_escape((string) $val->supervisor) . '" data-tgl="' . $fmt($val->tgl_spv) . '">SPV: ' . $lblSpv[$s_spv] . '</button>'
    . '</div>';

    $aksi = '<div class="action-group">';

    if (can_access('can access detail')) {
        $aksi .= '<button type="button" class="btn btn-info btn-icon btn-detail" title="Detail" data-row="' . htmlspecialchars(json_encode($val), ENT_QUOTES) . '"><i class="bx bx-show"></i></button>';
    }

    if ($s_spv !== 1) {
        if (can_access('can access edit button')) {
            $aksi .= '<a href="' . base_url('retain_sample_report/edit/' . $val->uuid) . '" class="btn btn-warning btn-icon" title="Edit"><i class="bx bx-edit"></i></a>';
        }
        if (can_access('can access verify button')) {
            $aksi .= '<button type="button" class="btn btn-spv btn-icon btn-verif" title="Disetujui SPV" data-uuid="' . $uuid . '" data-toggle="modal" data-target="#modalSpv"><i class="bx bx-badge-check"></i></button>';
        }
    }

    if (can_access('can access delete button')) {
        $aksi .= '<a href="' . base_url('retain_sample_report/hapus/' . $val->uuid) . '" class="btn btn-danger btn-icon" title="Hapus" onclick="return confirm(\'Pindahkan data ke sampah?\');"><i class="bx bx-trash"></i></a>';
    }

    $aksi .= '</div>';

    $sample = '<div>' . html_escape($val->sample_type) . '</div><div class="cell-sub">Sample Storage: ' . html_escape(implode(', ', $simpan)) . '</div>';

    return [
        $cek,
        $no,
        html_escape(date('d-m-Y', strtotime($val->collection_date))),
        $sample,
        html_escape($val->description),
        html_escape($val->production_code),
        html_escape($val->nama),
        $status,
        $aksi,
    ];
}

public function format_trash_row($val, $no, $options = [])
{
    $aksi = '<div class="action-group">'
    . '<a href="' . base_url('retain_sample_report/restore/' . $val->uuid) . '" class="btn btn-success btn-icon" title="Pulihkan" onclick="return confirm(\'Pulihkan data ini?\');"><i class="bx bx-undo"></i></a>'
    . '</div>';

    return [
        $no,
        '<div>' . html_escape(date('d-m-Y', strtotime($val->collection_date))) . '</div><div class="cell-sub">' . html_escape($val->sample_type) . '</div>',
        html_escape($val->description),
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
            (SELECT 1 FROM retain_sample_report_active a WHERE a.is_audit = 1 AND a.source_uuid = retain_sample_report_active.uuid)))", null, false);
    } else {
        $this->db->where('is_audit', 0);
    }
}

public function get_audit_version($source_uuid)
{
    return $this->db->where('source_uuid', $source_uuid)
    ->where('is_audit', 1)
    ->get('retain_sample_report_active')->row();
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

    $this->db->insert('retain_sample_report', $data);
    return $this->db->affected_rows() > 0 ? $this->get_by_uuid($data['uuid']) : false;
}

// Hanya field isi form. Status SPV/Produksi dan nama pembuat tidak disentuh.
public function update_audit($uuid)
{
   $data = $this->_form_data();
   $data['modified_at'] = date('Y-m-d H:i:s');
   $this->db->where('uuid', $uuid)->where('is_audit', 1)->update('retain_sample_report', $data);
   return $this->db->affected_rows() > 0;
}

    // Baris tabel audit: pakai baris index, hanya kolom Aksi (index 5) yang diganti
public function format_audit_datatable_row($val, $no, $options = [])
{
    $row = $this->format_datatable_row($val, $no, $options);

    $url = ((int) $val->is_audit === 1)
    ? base_url('retain_sample_report/edit/' . $val->uuid)
    : base_url('retain_sample_report/copy-to-audit/' . $val->uuid);

    if ((int) $val->is_audit === 1) {
        $row[8] = '<div class="action-group"><a href="' . base_url('retain_sample_report/edit/' . $val->uuid) . '" class="btn btn-primary btn-icon" title="Edit Data Audit"><i class="bx bx-edit"></i></a></div>';
    } else {
        $row[8] = '<div class="action-group"><a href="' . base_url('retain_sample_report/copy-to-audit/' . $val->uuid) . '" class="btn btn-primary btn-icon" title="Edit Data Audit (auto-copy jika belum ada)"><i class="bx bx-edit"></i></a></div>';
    }
    return $row;
}
}