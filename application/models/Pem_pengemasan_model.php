<?php
date_default_timezone_set('Asia/Jakarta');
use Ramsey\Uuid\Uuid;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;
use Endroid\QrCode\Writer\PngWriter;

class Pem_pengemasan_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('login_model');
    }
    public function count_all()
    {
        return $this->db->count_all('pem_pengemasan'); // Assuming 'suhu_ruang' is your table name
    }
    public function insert($username)
    {
        // Generate a UUID for the entry
        $uuid = Uuid::uuid4()->toString();
        $modified_at = date('Y-m-d H:i:s');
        $nama_qc = $username;
        $qrContentQc = "Diperiksa secara digital oleh QC Inspector $nama_qc di tanggal $modified_at";
        $qrcode_qc_path = $this->generate_qrcode($uuid, $qrContentQc, 'qrcode_qc');
        $modified_at_produksi = date('Y-m-d H:i:s', strtotime($modified_at . ' +1 hour'));
        $nama_produksi = "Fikri Bakti"; 
        $qrContentProduksi = "Diketahui secara digital oleh Foreman/Forelady Produksi $nama_produksi di tanggal $modified_at_produksi";
        $qrcode_produksi_path = $this->generate_qrcode($uuid, $qrContentProduksi, 'qrcode_produksi');

        // Memastikan bahwa semua nilai yang dimasukkan adalah string
        $data = array(
            'uuid' => (string) $uuid,
            'tanggal' => (string) $this->input->post('tanggal'),
            'shift' => (string) $this->input->post('shift'),
            'pukul' => (string) $this->input->post('pukul'),
            'nama_produk' => (string) $this->input->post('nama_produk'),
            'kode_produksi_exp_date' => (string) $this->input->post('kode_produksi_exp_date'),
            'exp_date' => (string) $this->input->post('exp_date'),
            'kadar_air' => (string) $this->input->post('kadar_air'),
            'kondisi_produk' => (string) $this->input->post('kondisi_produk'),
            'kondisi_seal_kemasan' => (string) $this->input->post('kondisi_seal_kemasan'),
            'berat_kotor_per_pack' => (string) $this->input->post('berat_kotor_per_pack'),
            'berat_kotor_per_carton' => (string) $this->input->post('berat_kotor_per_carton'),
            'labelisasi_karton_box' => (string) $this->input->post('labelisasi_karton_box'),
            'kondisi_seal_karton_box' => (string) $this->input->post('kondisi_seal_karton_box'),
            'keterangan' => (string) $this->input->post('keterangan'),
       
            'supervisor' => (string) $this->input->post('supervisor'),
            'paraf_qc' => '✔',
            'paraf_produksi' => '✔',
            'paraf_supervisor' => (string) $this->input->post('paraf_supervisor'),
            'qrcode' => (string) $this->input->post('qrcode'),
            'qrcode_qc' => $qrcode_qc_path,
            'qrcode_produksi' => $qrcode_produksi_path,
            'nama' => $nama_qc,
            'produksi' => $nama_produksi,
        );

        // Insert the data into the database table
        $this->db->insert('pem_pengemasan', $data);

        // Return true if rows were affected, meaning the insert was successful
        return ($this->db->affected_rows() > 0) ? true : false;
    }
    
    	private function generate_qrcode($uuid, $content, $folder)
	{
		try {
			$qrCode = QrCode::create($content)
			->setEncoding(new Encoding('UTF-8'))
			->setErrorCorrectionLevel(new ErrorCorrectionLevelHigh())
			->setSize(300)
			->setMargin(10);

			$qrDirectory = FCPATH . "uploads/{$folder}/";
			if (!is_dir($qrDirectory)) {
				mkdir($qrDirectory, 0755, true);
			}

			$qrPath = $qrDirectory . $uuid . '.png';
			$writer = new PngWriter();
			$result = $writer->write($qrCode);
			$result->saveToFile($qrPath);

			return "uploads/{$folder}/" . $uuid . '.png';
		} catch (Exception $e) {
			log_message('error', "Gagal membuat QR Code di folder {$folder}: " . $e->getMessage());
			return null;
		}
	}

    public function get_all()
    {

        $this->db->order_by('pem_pengemasan.created_at', 'DESC');
        $query = $this->db->get('pem_pengemasan');
        return $query->result();
    }

    public function update($uuid, $data)
    {
        // Pastikan setiap nilai dalam data tidak berupa array, jika ada array ubah menjadi string
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                // Jika data adalah array, ubah menjadi string dengan implode
                $data[$key] = implode(',', $value);
            }
        }

        // Update database dengan data yang sudah diproses
        $this->db->where('uuid', $uuid);
        $this->db->update('pem_pengemasan', $data);

        // Kembalikan true jika update berhasil, false jika gagal
        return ($this->db->affected_rows() > 0) ? true : false;
    }

    public function get_by_uuid($uuid)
    {
        $this->db->where('uuid', $uuid);
        $query = $this->db->get('pem_pengemasan');
        return $query->row();
    }

    public function delete($uuid)
    {
        $this->db->where('uuid', $uuid);
        $this->db->delete('pem_pengemasan');
        return ($this->db->affected_rows() > 0) ? true : false;
    }
    public function get_by_date($date)
    {
        $this->db->where('date', $date);
        $query = $this->db->get('pem_pengemasan');
        return $query->result();
    }

    public function update_by_date($date, $data)
    {
        // Update all records for the given date
        $this->db->where('date', $date);
        $this->db->update('pem_pengemasan', $data);
    }

    public function delete_by_date($date)
    {
        // Delete all records for the given date
        $this->db->where('date', $date);
        $this->db->delete('pem_pengemasan');
    }


}