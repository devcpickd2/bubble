<?php
defined('BASEPATH') or exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');
use Ramsey\Uuid\Uuid;

class Ver_crispy_bubble_model extends CI_Model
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
       return $this->db->get('ver_crispy_bubble_active')->result();
   }

    // Satu data berdasarkan uuid
   public function get_by_uuid($uuid)
   {
    $this->db->where('uuid', $uuid);
    return $this->db->get('ver_crispy_bubble_active')->row();
}

    /* =====================================================
     * BAGIAN 2 : TAMBAH & EDIT DATA
     * ===================================================== */

    // Checkbox bisa datang sebagai array (form tambah) atau string "✔,-,✔" (form edit)
    private function _gabung($nilai)
    {
        if (is_array($nilai)) {
            return implode(', ', $nilai);
        }
        return (string) $nilai;
    }

    private function _form_data()
    {
        $data = array(
            'date' => (string) $this->input->post('date'),
            'shift' => (string) $this->input->post('shift'),
            'nama_produk' => (string) $this->input->post('nama_produk'),
            'jenis_produk' => (string) $this->input->post('jenis_produk'),
            'kode_produksi' => (string) $this->input->post('kode_produksi'),
            'best_before' => (string) $this->input->post('best_before'),
            'jam_mulai_proses_mixing' => (string) $this->input->post('jam_mulai_proses_mixing'),
            'jam_mulai_proses_mixing_2' => (string) $this->input->post('jam_mulai_proses_mixing_2'),
            'jam_mulai_proses_mixing_3' => (string) $this->input->post('jam_mulai_proses_mixing_3'),
            'jam_mulai_proses_mixing_4' => (string) $this->input->post('jam_mulai_proses_mixing_4'),
            'raw_material' => (string) $this->input->post('raw_material'),
            'waktu_mixing_3_menit' => (string) $this->input->post('waktu_mixing_3_menit'),
            'suhu_proses_ekstruksi' => (string) $this->input->post('suhu_proses_ekstruksi'),
            'main_transducer' => (string) $this->input->post('main_transducer'),
            'feeder_transducer' => (string) $this->input->post('feeder_transducer'),
            'cutter_transducer' => (string) $this->input->post('cutter_transducer'),
            'visual' => (string) $this->input->post('visual'),
            'diameter_crispy_bubble' => (string) $this->input->post('diameter_crispy_bubble'),
            'speed_rotasi' => (string) $this->input->post('speed_rotasi'),
            'suhu_proses_60_70' => (string) $this->input->post('suhu_proses_60_70'),
            'suhu_produk_50_60' => (string) $this->input->post('suhu_produk_50_60'),
            'rasa_1' => (string) $this->input->post('rasa_1'),
            'rasa_2' => (string) $this->input->post('rasa_2'),
            'rasa_3' => (string) $this->input->post('rasa_3'),
            'rasa_4' => (string) $this->input->post('rasa_4'),
            'rasa_5' => (string) $this->input->post('rasa_5'),
            'rasa_6' => (string) $this->input->post('rasa_6'),
            'rasa_7' => (string) $this->input->post('rasa_7'),
            'rasa_8' => (string) $this->input->post('rasa_8'),
            'rasa_9' => (string) $this->input->post('rasa_9'),
            'rasa_10' => (string) $this->input->post('rasa_10'),
            'rasa_11' => (string) $this->input->post('rasa_11'),
            'rasa_12' => (string) $this->input->post('rasa_12'),
            'aroma_1' => (string) $this->input->post('aroma_1'),
            'aroma_2' => (string) $this->input->post('aroma_2'),
            'aroma_3' => (string) $this->input->post('aroma_3'),
            'aroma_4' => (string) $this->input->post('aroma_4'),
            'aroma_5' => (string) $this->input->post('aroma_5'),
            'aroma_6' => (string) $this->input->post('aroma_6'),
            'aroma_7' => (string) $this->input->post('aroma_7'),
            'aroma_8' => (string) $this->input->post('aroma_8'),
            'aroma_9' => (string) $this->input->post('aroma_9'),
            'aroma_10' => (string) $this->input->post('aroma_10'),
            'aroma_11' => (string) $this->input->post('aroma_11'),
            'aroma_12' => (string) $this->input->post('aroma_12'),
            'tekstur_1' => (string) $this->input->post('tekstur_1'),
            'tekstur_2' => (string) $this->input->post('tekstur_2'),
            'tekstur_3' => (string) $this->input->post('tekstur_3'),
            'tekstur_4' => (string) $this->input->post('tekstur_4'),
            'tekstur_5' => (string) $this->input->post('tekstur_5'),
            'tekstur_6' => (string) $this->input->post('tekstur_6'),
            'tekstur_7' => (string) $this->input->post('tekstur_7'),
            'tekstur_8' => (string) $this->input->post('tekstur_8'),
            'tekstur_9' => (string) $this->input->post('tekstur_9'),
            'tekstur_10' => (string) $this->input->post('tekstur_10'),
            'tekstur_11' => (string) $this->input->post('tekstur_11'),
            'tekstur_12' => (string) $this->input->post('tekstur_12'),
            'warna_1' => (string) $this->input->post('warna_1'),
            'warna_2' => (string) $this->input->post('warna_2'),
            'warna_3' => (string) $this->input->post('warna_3'),
            'warna_4' => (string) $this->input->post('warna_4'),
            'warna_5' => (string) $this->input->post('warna_5'),
            'warna_6' => (string) $this->input->post('warna_6'),
            'warna_7' => (string) $this->input->post('warna_7'),
            'warna_8' => (string) $this->input->post('warna_8'),
            'warna_9' => (string) $this->input->post('warna_9'),
            'warna_10' => (string) $this->input->post('warna_10'),
            'warna_11' => (string) $this->input->post('warna_11'),
            'warna_12' => (string) $this->input->post('warna_12'),
            'suhu_produk' => (string) $this->input->post('suhu_produk'),
            'kadar_air_produk' => (string) $this->input->post('kadar_air_produk'),
            'kadar_air_produk_2' => (string) $this->input->post('kadar_air_produk_2'),
            'ukuran_ayakan' => (string) $this->input->post('ukuran_ayakan'),
            'bulk_density' => (string) $this->input->post('bulk_density'),
            'jam_selesai_proses_pengayakan_1' => (string) $this->input->post('jam_selesai_proses_pengayakan_1'),
            'jam_selesai_proses_pengayakan_2' => (string) $this->input->post('jam_selesai_proses_pengayakan_2'),
            'jam_selesai_proses_pengayakan_3' => (string) $this->input->post('jam_selesai_proses_pengayakan_3'),
            'jam_selesai_proses_pengayakan_4' => (string) $this->input->post('jam_selesai_proses_pengayakan_4'),
            'berat_produk_per_kemasan' => (string) $this->input->post('berat_produk_per_kemasan'),
            'catatan' => (string) $this->input->post('catatan'),
        );

                    // Hasil Mixing
$data['hasil_mixing'] = $this->_gabung($this->input->post('hasil_mixing'));

                    // Kondisi Kemasan: form edit mengirim urutan lengkap lewat kondisi_kemasan_hidden
$kondisi = $this->input->post('kondisi_kemasan_hidden');
if ($kondisi === null || $kondisi === '') {
    $kondisi = $this->input->post('kondisi_kemasan');
}
$data['kondisi_kemasan'] = $this->_gabung($kondisi);

return $data;
}

    // $gambar = array('gambar_1' => 'assets/uploads/x.jpg', ...) hanya untuk file yang diupload
public function insert($username, $gambar = array())
{
    $data = $this->_form_data();
    $data['uuid']        = Uuid::uuid4()->toString();
    $data['nama']        = $username;
    $data['modified_at'] = date('Y-m-d H:i:s');

    foreach ($gambar as $kolom => $path) {
        $data[$kolom] = (string) $path;
    }

    $this->db->insert('ver_crispy_bubble', $data);
    return $this->db->affected_rows() > 0;
}

public function update($uuid, $username, $gambar = array())
{
    $data = $this->_form_data();
    $data['nama']        = $username;
    $data['modified_at'] = date('Y-m-d H:i:s');

        // Gambar hanya diganti bila ada file baru
    foreach ($gambar as $kolom => $path) {
        $data[$kolom] = (string) $path;
    }

        // Jika sebelumnya ditolak (status 2), setelah diedit kembali menjadi 0 (belum) agar bisa diverifikasi ulang.
        // Urutan penting: status diubah paling akhir karena MySQL membaca nilai kolom yang sudah diubah.
    $this->db->set('tgl_produksi', "IF(status_produksi = 2, NULL, tgl_produksi)", false);
    $this->db->set('produksi', "IF(status_produksi = 2, NULL, produksi)", false);
    $this->db->set('status_produksi', "IF(status_produksi = 2, 0, status_produksi)", false);

    $this->db->set('tgl_spv', "IF(status_spv = 2, NULL, tgl_spv)", false);
    $this->db->set('supervisor', "IF(status_spv = 2, NULL, supervisor)", false);
    $this->db->set('status_spv', "IF(status_spv = 2, 0, status_spv)", false);

    $this->db->where('uuid', $uuid);
    $this->db->update('ver_crispy_bubble', $data);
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
        ->update('ver_crispy_bubble', array('deleted_at' => date('Y-m-d H:i:s')));
        return $this->db->affected_rows() > 0;
    }

    public function restore($uuid)
    {
        $this->db->group_start()
        ->where('uuid', $uuid)
        ->or_where('source_uuid', $uuid)
        ->group_end()
        ->where('deleted_at IS NOT NULL', null, false)
        ->update('ver_crispy_bubble', array('deleted_at' => null));
        return $this->db->affected_rows() > 0;
    }

    /* =====================================================
     * BAGIAN 4 : VERIFIKASI PRODUKSI
     * Status: 0 = belum, 1 = diketahui, 2 = tidak diketahui
     * ===================================================== */

    // Diketahui Produksi untuk SATU data
    public function update_produksi($uuid, $status, $nama)
    {
        $now = date('Y-m-d H:i:s');

        $this->db->where('uuid', $uuid);
        $this->db->update('ver_crispy_bubble', array(
            'status_produksi' => $status,
            'tgl_produksi'    => $now,
            'produksi'        => $nama,
            'modified_at'     => $now,
        ));
        return $this->db->affected_rows() > 0;
    }

    // Diketahui Produksi untuk SEMUA data pada satu tanggal (yang statusnya masih 0)
    public function update_produksi_by_tanggal($tanggal, $status, $nama)
    {
        $now = date('Y-m-d H:i:s');

        $this->db->where('date', $tanggal);
        $this->db->where('is_audit', 0);
        $this->db->where('status_produksi', 0);
        $this->db->where('deleted_at IS NULL', null, false);
        $this->db->update('ver_crispy_bubble', array(
            'status_produksi' => $status,
            'tgl_produksi'    => $now,
            'produksi'        => $nama,
            'modified_at'     => $now,
        ));
        return $this->db->affected_rows();
    }

    // Persetujuan SPV untuk SATU data
    public function update_spv($uuid, $status, $nama)
    {
        $now = date('Y-m-d H:i:s');

        $this->db->where('uuid', $uuid);
        $this->db->update('ver_crispy_bubble', array(
            'status_spv'  => $status,
            'tgl_spv'     => $now,
            'supervisor'  => $nama,
            'modified_at' => $now,
        ));
        return $this->db->affected_rows() > 0;
    }

    // Persetujuan SPV untuk SEMUA data pada satu tanggal (status masih 0 dan Produksi sudah Diketahui)
    public function update_spv_by_tanggal($tanggal, $status, $nama)
    {
        $now = date('Y-m-d H:i:s');

        $this->db->where('date', $tanggal);
        $this->db->where('is_audit', 0);
        $this->db->where('status_spv', 0);
        $this->db->where('status_produksi', 1);
        $this->db->where('deleted_at IS NULL', null, false);
        $this->db->update('ver_crispy_bubble', array(
            'status_spv'  => $status,
            'tgl_spv'     => $now,
            'supervisor'  => $nama,
            'modified_at' => $now,
        ));
        return $this->db->affected_rows();
    }

    /* =====================================================
     * BAGIAN 5 : SERVER-SIDE DATATABLES
     * ===================================================== */

    private $trash_mode = false;

    public function set_trash_mode($status = false)
    {
        $this->trash_mode = $status;
    }

    // Index: 0 cek | 1 no | 2 tanggal/shift | 3 nama produk | 4 jenis produk | 5 kode produksi
    //        6 best before | 7 dibuat QC | 8 status | 9 aksi
    private $column_order = [null, null, 'date', 'nama_produk', 'jenis_produk', 'kode_produksi', 'best_before', 'nama', 'status_spv', null];

    // Trash: 0 no | 1 tanggal | 2 nama produk | 3 dibuat oleh | 4 dihapus | 5 aksi
    private $column_order_trash = [null, 'date', 'nama_produk', 'nama', 'deleted_at', null];

    // Kolom yang ikut dicari
    private $column_search = ['date', 'shift', 'nama_produk', 'jenis_produk', 'kode_produksi', 'best_before', 'catatan', 'nama', 'produksi', 'supervisor'];

    private function _datatables_query($tanggal = null, $search = null)
    {
        if ($this->trash_mode) {
            $this->db->from('ver_crispy_bubble');
            $this->db->where('deleted_at IS NOT NULL', null, false);
            $this->db->where('is_audit', 0);
        } else {
            $this->db->from('ver_crispy_bubble_active');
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
            return $this->db->count_all_results('ver_crispy_bubble');
        }
        $this->_filter_mode();
        return $this->db->count_all_results('ver_crispy_bubble_active');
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

    // Ringkasan (total, diketahui Produksi, disetujui SPV), mengikuti filter tanggal
    public function get_summary($tanggal = null)
    {
        $this->db->select('COUNT(*) AS total, COALESCE(SUM(status_produksi = 1),0) AS produksi, COALESCE(SUM(status_spv = 1),0) AS spv', false);
        $this->db->where('is_audit', 0);
        if (!empty($tanggal)) {
            $this->db->where('date', $tanggal);
        }
        $r = $this->db->get('ver_crispy_bubble_active')->row();

        return [
            'total'    => (int) $r->total,
            'produksi' => (int) $r->produksi,
            'spv'      => (int) $r->spv,
        ];
    }

    // Jumlah data pada satu tanggal yang statusnya masih 0 ($jenis: 'produksi' atau 'spv')
    public function count_belum($tanggal, $jenis = 'produksi')
    {
        $kolom = ($jenis === 'SPV') ? 'status_spv' : 'status_produksi';
        $this->db->where('is_audit', 0);
        $this->db->where('date', $tanggal);
        $this->db->where($kolom, 0);
        if ($jenis === 'SPV') {
            $this->db->where('status_produksi', 1);
        }
        return $this->db->count_all_results('ver_crispy_bubble_active');
    }

    /* ---------- FORMAT BARIS ---------- */

    public function format_datatable_row($val, $no, $options = [])
    {
        $lblSpv  = [0 => 'Belum Disetujui', 1 => 'Disetujui', 2 => 'Tidak Disetujui'];
        $lblProd = [0 => 'Belum Diketahui', 1 => 'Diketahui', 2 => 'Tidak Diketahui'];
        $fmt     = function ($d) { return $d ? date('d-m-Y H:i', strtotime($d)) : ''; };

        $s_prod = (int) $val->status_produksi;
        $s_spv  = (int) $val->status_spv;
        $uuid   = html_escape($val->uuid);

        $cek = '<input type="checkbox" class="row-check" value="' . $uuid . '">';

        $tgl = '<div>' . html_escape(date('d-m-Y', strtotime($val->date))) . '</div>'
        . '<div class="cell-sub">Shift ' . html_escape($val->shift) . '</div>';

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
            $aksi .= '<a href="' . base_url('ver_crispy_bubble/edit/' . $val->uuid) . '" class="btn btn-warning btn-icon" title="Edit"><i class="bx bx-edit"></i></a>';
        }

        if ($s_prod !== 1 && can_access('can access approve button')) {
            $aksi .= '<button type="button" class="btn btn-produksi btn-icon btn-verif" title="Diketahui Produksi" data-uuid="' . $uuid . '" data-toggle="modal" data-target="#modalProduksi"><i class="bx bx-task"></i></button>';
        }

        if ($s_prod === 1 && $s_spv !== 1 && can_access('can access verify button')) {
            $aksi .= '<button type="button" class="btn btn-spv btn-icon btn-verif" title="Persetujuan SPV" data-uuid="' . $uuid . '" data-toggle="modal" data-target="#modalSpv"><i class="bx bx-badge-check"></i></button>';
        }

        if (can_access('can access delete button')) {
            $aksi .= '<a href="' . base_url('ver_crispy_bubble/hapus/' . $val->uuid) . '" class="btn btn-danger btn-icon" title="Hapus" onclick="return confirm(\'Pindahkan data ke sampah?\');"><i class="bx bx-trash"></i></a>';
        }

        $aksi .= '</div>';

        // Notifikasi hanya untuk user yang memiliki akses verifikasi SPV
        if ($s_prod !== 1 && can_access('can access verify button')) {
            $aksi .= '<div style="margin-top:6px;display:block;text-align:center;">'
            . '<span style="display:inline-block;padding:3px 8px;border-radius:6px;'
            . 'background:#fff3cd;color:#856404;border:1px solid #ffe08a;font-size:11px;font-weight:600;line-height:1.3;">'
            . '<i class="bx bx-time-five"></i> Menunggu diketahui Produksi</span></div>';
        }

        $perBaris = function ($teks, $unik = false) {
            $list = array_filter(array_map('trim', explode(',', (string) $teks)), 'strlen');
            if ($unik) {
                $list = array_unique($list);
            }
            return implode('', array_map(
                function ($v) { return '<div>' . html_escape($v) . '</div>'; },
                $list
            ));
        };
        
        return [
            $cek,
            $no,
            $tgl,
            html_escape($val->nama_produk),
            $perBaris($val->jenis_produk, true),
            $perBaris($val->kode_produksi),
    // html_escape($val->best_before),
            html_escape($val->nama),
            $status,
            $aksi,
        ];
    }

    public function format_trash_row($val, $no, $options = [])
    {
        $aksi = '<div class="action-group">'
        . '<a href="' . base_url('ver_crispy_bubble/restore/' . $val->uuid) . '" class="btn btn-success btn-icon" title="Pulihkan" onclick="return confirm(\'Pulihkan data ini?\');"><i class="bx bx-undo"></i></a>'
        . '</div>';

        return [
            $no,
            '<div>' . html_escape(date('d-m-Y', strtotime($val->date))) . '</div><div class="cell-sub">Shift ' . html_escape($val->shift) . '</div>',
            html_escape($val->nama_produk),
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
                (SELECT 1 FROM ver_crispy_bubble_active a WHERE a.is_audit = 1 AND a.source_uuid = ver_crispy_bubble_active.uuid)))", null, false);
        } else {
            $this->db->where('is_audit', 0);
        }
    }

    public function get_audit_version($source_uuid)
    {
        return $this->db->where('source_uuid', $source_uuid)
        ->where('is_audit', 1)
        ->get('ver_crispy_bubble_active')->row();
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

        $this->db->insert('ver_crispy_bubble', $data);
        return $this->db->affected_rows() > 0 ? $this->get_by_uuid($data['uuid']) : false;
    }

// Hanya field isi form. Status SPV/Produksi dan nama pembuat tidak disentuh.
// $gambar = array('gambar_1' => 'assets/uploads/x.jpg', ...) hanya untuk file yang diupload
    public function update_audit($uuid, $gambar = array())
    {
        $data = $this->_form_data();
        $data['modified_at'] = date('Y-m-d H:i:s');

        foreach ($gambar as $kolom => $path) {
            $data[$kolom] = (string) $path;
        }

        $this->db->where('uuid', $uuid)->where('is_audit', 1)->update('ver_crispy_bubble', $data);
        return $this->db->affected_rows() > 0;
    }
    
    // Baris tabel audit: pakai baris index, hanya kolom Aksi (index 5) yang diganti
    public function format_audit_datatable_row($val, $no, $options = [])
    {
        $row = $this->format_datatable_row($val, $no, $options);

        $url = ((int) $val->is_audit === 1)
        ? base_url('ver_crispy_bubble/edit/' . $val->uuid)
        : base_url('ver_crispy_bubble/copy-to-audit/' . $val->uuid);

        if ((int) $val->is_audit === 1) {
            $row[8] = '<div class="action-group"><a href="' . base_url('ver_crispy_bubble/edit/' . $val->uuid) . '" class="btn btn-primary btn-icon" title="Edit Data Audit"><i class="bx bx-edit"></i></a></div>';
        } else {
            $row[8] = '<div class="action-group"><a href="' . base_url('ver_crispy_bubble/copy-to-audit/' . $val->uuid) . '" class="btn btn-primary btn-icon" title="Edit Data Audit (auto-copy jika belum ada)"><i class="bx bx-edit"></i></a></div>';
        }
        return $row;
    }
}