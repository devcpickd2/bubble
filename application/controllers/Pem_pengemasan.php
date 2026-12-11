<?php
defined('BASEPATH') or exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;
use Mpdf\Mpdf;
class Pem_pengemasan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('pem_pengemasan_model');
        $this->load->library('form_validation');
        $this->load->model('login_model');
        if (!$this->login_model->current_user()) {
            redirect('login');
        }
    }

    public function index()
    {
        $data = array(
            'pem_pengemasan' => $this->pem_pengemasan_model->get_all(),
            'active_nav' => 'pem_pengemasan',
        );

        $this->load->view('partials/head', $data);
        $this->load->view('pem_pengemasan/pem_pengemasan');
        $this->load->view('partials/footer');
    }

    public function tambah()
    {
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $username = $this->session->userdata('nama');  
            $insert = $this->pem_pengemasan_model->insert($username);

            if ($insert) {
                $this->session->set_flashdata('success_msg', "Data Pemeriksaan Pengemasan berhasil disimpan");
            } else {
                $this->session->set_flashdata('error_msg', "Gagal menyimpan data Pemeriksaan Pengemasan");
            }
            redirect('pem_pengemasan');
        }
        $data = array(
            'pem_pengemasan' => $this->pem_pengemasan_model->get_all(),
            'active_nav' => 'pem_pengemasan',
        );

        // Load view dengan data yang sudah dipersiapkan
        $this->load->view('partials/head', $data);
        $this->load->view('pem_pengemasan/create', $data);
        $this->load->view('partials/footer');
    }

    public function paraf_qc($uuid)
    {
        $data['data'] = $this->pem_pengemasan_model->get_by_uuid($uuid);

        $this->load->view('partials/head', $data);
        $this->load->view('pem_pengemasan/paraf_qc', $data);
        $this->load->view('partials/footer');
    }

    public function update_paraf_qc()
    {
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $uuid = $this->input->post('uuid');

            if (!$uuid) {
                $this->session->set_flashdata('error_msg', 'UUID tidak ditemukan.');
                redirect('pem_pengemasan');
                return;
            }

            $existing_data = $this->pem_pengemasan_model->get_by_uuid($uuid);

            // Ambil nama dari session
            $nama = $this->session->userdata('nama');

            // Siapkan data untuk diupdate
            $data = array(
                'nama' => $nama,
                'paraf_qc' => $this->input->post('paraf_qc'),
                'modified_at' => date('Y-m-d H:i:s')
            );

            // Isi QR Code dengan supervisor dan modified_at
            $modified_at = $data['modified_at'];
            $qrContent = "Disahkan secara digital oleh $nama di tanggal $modified_at";

            // Generate QR Code menggunakan Endroid
            try {
                $qrCode = QrCode::create($qrContent)
                    ->setEncoding(new Encoding('UTF-8'))
                    ->setErrorCorrectionLevel(new ErrorCorrectionLevelHigh())
                    ->setSize(300)
                    ->setMargin(10);

                // Tentukan path untuk menyimpan QR Code
                $qrDirectory = FCPATH . 'uploads/qrcode_qc/';
                if (!is_dir($qrDirectory)) {
                    mkdir($qrDirectory, 0755, true);
                }

                $qrPath = $qrDirectory . $uuid . '.png';

                // Gunakan PngWriter untuk menulis QR Code ke file
                $writer = new PngWriter();
                $result = $writer->write($qrCode);
                $result->saveToFile($qrPath);

                // Tambahkan path QR Code ke data yang akan diupdate
                $data['qrcode_qc'] = 'uploads/qrcode_qc/' . $uuid . '.png';
            } catch (Exception $e) {
                log_message('error', 'Gagal membuat QR Code QC: ' . $e->getMessage());
                $this->session->set_flashdata('error_msg', 'Gagal membuat QR Code.');
                redirect('pem_pengemasan/paraf_qc/' . $uuid);
                return;
            }

            // Proses update ke model
            $update = $this->pem_pengemasan_model->update($uuid, $data);

            if ($update) {
                $this->session->set_flashdata('success_msg', 'Data Pemeriksaan Pengemasan berhasil diupdate dan QR Code dibuat');
                redirect('pem_pengemasan');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal mengupdate data Pemeriksaan Pengemasan');
                redirect('pem_pengemasan/paraf_qc/' . $uuid);
            }
        }
    }



    public function edit($uuid)
    {
        $data['data'] = $this->pem_pengemasan_model->get_by_uuid($uuid);

        $this->load->view('partials/head', $data);
        $this->load->view('pem_pengemasan/edit', $data);
        $this->load->view('partials/footer');
    }

    public function update()
    {
        // Cek apakah form sudah disubmit dengan metode POST
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            // Ambil data dari form yang disubmit
            $uuid = $this->input->post('uuid');
            $modified_at = date('Y-m-d H:i:s');
            $nama_qc = $this->session->userdata('nama');
            $qrContentQc = "Diperiksa secara digital oleh QC Inspector $nama_qc di tanggal $modified_at";
            $qrcode_qc_path = $this->generate_qrcode($uuid, $qrContentQc, 'qrcode_qc');
            $modified_at_produksi = date('Y-m-d H:i:s', strtotime($modified_at . ' +1 hour'));
            $nama_produksi = "Fikri Bakti"; 
            $qrContentProduksi = "Diketahui secara digital oleh Foreman/Forelady Produksi $nama_produksi di tanggal $modified_at_produksi";
            $qrcode_produksi_path = $this->generate_qrcode($uuid, $qrContentProduksi, 'qrcode_produksi');
            
            $data = array(
                'tanggal' => $this->input->post('tanggal'),
                'shift' => $this->input->post('shift'),
                'pukul' => $this->input->post('pukul'),
                'nama_produk' => $this->input->post('nama_produk'),
                'kode_produksi_exp_date' => $this->input->post('kode_produksi_exp_date'),
                'exp_date' => (string) $this->input->post('exp_date'),
                'kadar_air' => $this->input->post('kadar_air'),
                'kondisi_produk' => $this->input->post('kondisi_produk'),
                'kondisi_seal_kemasan' => $this->input->post('kondisi_seal_kemasan'),
                'berat_kotor_per_pack' => $this->input->post('berat_kotor_per_pack'),
                'berat_kotor_per_carton' => $this->input->post('berat_kotor_per_carton'),
                'labelisasi_karton_box' => $this->input->post('labelisasi_karton_box'),
                'kondisi_seal_karton_box' => $this->input->post('kondisi_seal_karton_box'),
                'keterangan' => $this->input->post('keterangan'),
                'produksi' => $nama_produksi,
    			'paraf_qc' => '✔',
    			'paraf_produksi' => '✔',
    			'nama' => $nama_qc, 
    			'modified_at' => $modified_at,
    			'qrcode_qc' => $qrcode_qc_path,
    			'qrcode_produksi' => $qrcode_produksi_path,
            );
            // Proses update ke model
            $update = $this->pem_pengemasan_model->update($uuid, $data);

            // Cek apakah update berhasil
            if ($update) {
                $this->session->set_flashdata('success_msg', 'Data Pemeriksaan Pengemasan berhasil diupdate');
                redirect('pem_pengemasan');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal mengupdate data Pemeriksaan Pengemasan');
                redirect('pem_pengemasan/edit/' . $uuid);
            }
        }

        // Siapkan data untuk ditampilkan di form edit
        $data = array(
            'pem_pengemasan' => $this->pem_pengemasan_model->get_all(),
            'active_nav' => 'pem_pengemasan',
        );

        // Load view untuk form edit
        $this->load->view('partials/head', $data);
        $this->load->view('pem_pengemasan/edit', $data);
        $this->load->view('partials/footer');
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

    public function hapus($uuid)
    {
        $delete = $this->pem_pengemasan_model->delete($uuid);
        if ($delete) {
            $this->session->set_flashdata('success_msg', 'Data pem_pengemasan berhasil dihapus');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal menghapus data pem_pengemasan');
        }
        redirect('pem_pengemasan');
    }

    public function print_multiple_excel()
    {
        // Get the selected UUIDs from the query string (GET request)
        $selected_uuids = $this->input->get('uuids');

        // Explode the UUIDs into an array
        $selected_uuids = explode(',', $selected_uuids);

        // Correct the path to point to the local template on your server
        $filePath = FCPATH . 'assets/excel/Pemeriksaan Pengemasan.xlsx'; // Path to your template

        // Load your Excel template
        $spreadsheet = IOFactory::load($filePath);

        // Get active sheet from the loaded template
        $sheet = $spreadsheet->getActiveSheet();

        // Insert the company name "PT Charoen Pokphand Indonesia" into cell A1
        $sheet->setCellValue('A1', 'PT Charoen Pokphand Indonesia');

        // Variables to track if date has already been set

        $catatanString = ''; // Initialize catatan string to hold concatenated values

        // Array to store the data for sorting later
        $allData = [];
        $dateSet = false;

        $shiftArray = [];
        // Starting row for the main data (A11 onwards)
        $startingRow = 11;

        // Check if there are selected UUIDs
        if (!empty($selected_uuids)) {
            // Loop through each selected UUID and collect data
            foreach ($selected_uuids as $uuid) {
                $data = $this->pem_pengemasan_model->get_by_uuid($uuid);
                if (!empty($data)) {
                    $allData[] = $data; // Collect the data in an array
                }
            }
            if (!$dateSet || !empty($data->tanggal)) {
                $sheet->setCellValue('A7', 'Hari / Tanggal : ' . ($data->tanggal ?? ''));
                $dateSet = true;
            }

            // Append unique values to respective arrays
            if (!empty($data->shift) && !in_array($data->shift, $shiftArray)) {
                $shiftArray[] = $data->shift;
            }
            // Sort the collected data by 'created_at'
            usort($allData, function ($a, $b) {
                return strtotime($a->created_at) - strtotime($b->created_at);
            });

            // Now loop through the sorted data and process it
            foreach ($allData as $data) {
                // Set date once, or replace if new data is provided

                // Fill the sheet with the main data starting at the current row

                $sheet->setCellValue('A' . $startingRow, $data->pukul ?? '');
                $sheet->setCellValue('B' . $startingRow, $data->nama_produk ?? '');
                $sheet->setCellValue('C' . $startingRow, $data->kode_produksi_exp_date ?? '');
                $sheet->setCellValue('D' . $startingRow, $data->kadar_air ?? '');
                $sheet->setCellValue('E' . $startingRow, $data->kondisi_produk ?? '');
                $sheet->setCellValue('F' . $startingRow, $data->kondisi_seal_kemasan ?? '');
                $sheet->setCellValue('G' . $startingRow, $data->berat_kotor_per_pack ?? '');
                $sheet->setCellValue('H' . $startingRow, $data->berat_kotor_per_carton ?? '');
                $sheet->setCellValue('I' . $startingRow, $data->labelisasi_karton_box ?? '');
                $sheet->setCellValue('J' . $startingRow, $data->kondisi_seal_karton_box ?? '');
                $sheet->setCellValue('K' . $startingRow, $data->keterangan ?? '');



                // Move to the next row for the main data
                $startingRow++;

                // Concatenate all catatan values into one string with a comma
                if (!empty($data->catatan)) {
                    if (!empty($catatanString)) {
                        $catatanString .= ', '; // Add comma if catatanString already has content
                    }
                    $catatanString .= $data->catatan; // Append the catatan value
                }
                if (!empty($data->nama)) {
                    $namaString = is_array($data->nama) ? implode(', ', $data->nama) : $data->nama;
                    $sheet->setCellValue('D43', $namaString);
                }
                if (!empty($data->produksi)) {
                    $produksiString = is_array($data->produksi) ? implode(', ', $data->produksi) : $data->produksi;
                    $sheet->setCellValue('G43', $produksiString);
                }
                if (!empty($data->supervisor)) {
                    $supervisorString = is_array($data->supervisor) ? implode(', ', $data->supervisor) : $data->supervisor;
                    $sheet->setCellValue('J43', $supervisorString);
                }
            }

            // After the loop, set the final unique shift values and concatenated catatan strings in the cells
            $sheet->setCellValue('D7', 'Shift : ' . implode(', ', $shiftArray));
            $sheet->setCellValue('B58', $catatanString); // For concatenated catatan in cell B23

            if (!empty($data->paraf_qc) && $data->paraf_qc === '✔') {
                $uuid = $data->uuid ?? null;
                $qrPathQc = realpath(FCPATH . 'uploads/qrcode_qc/' . $uuid . '.png');

                if ($uuid && file_exists($qrPathQc)) {
                    $drawing = new Drawing();
                    $drawing->setName('QRCode QC');
                    $drawing->setDescription('QRCode QC Image');
                    $drawing->setPath($qrPathQc);
                    $drawing->setHeight(50);
                    $drawing->setWidth(50); // Ensure correct aspect ratio
                    $drawing->setCoordinates('D38');
                    $drawing->setWorksheet($sheet);
                } else {
                    $sheet->setCellValue('D38', 'QR code not found');
                    log_message('error', "QR Code QC not found for UUID: " . ($uuid ?? 'Unknown UUID'));
                }
            }

            if (!empty($data->paraf_produksi) && $data->paraf_produksi === '✔') {
                $uuid = $data->uuid ?? null;
                $qrPathProduksi = realpath(FCPATH . 'uploads/qrcode_produksi/' . $uuid . '.png');

                if ($uuid && file_exists($qrPathProduksi)) {
                    $drawing = new Drawing();
                    $drawing->setName('QRCode Produksi');
                    $drawing->setDescription('QRCode Produksi Image');
                    $drawing->setPath($qrPathProduksi);
                    $drawing->setHeight(50);
                    $drawing->setWidth(50); // Maintain aspect ratio
                    $drawing->setCoordinates('G38');
                    $drawing->setWorksheet($sheet);
                } else {
                    $sheet->setCellValue('G38', 'QR code not found');
                    log_message('error', "QR Code Produksi not found for UUID: " . ($uuid ?? 'Unknown UUID'));
                }
            }
            if ($data->paraf_supervisor === '✔') {
                $uuid = $data->uuid;
                $qrPath = FCPATH . 'uploads/qrcode/' . $uuid . '.png';

                if (file_exists($qrPath)) {
                    $drawing = new Drawing();
                    $drawing->setName('QRCode');
                    $drawing->setDescription('QRCode Image');
                    $drawing->setPath($qrPath);
                    $drawing->setHeight(50); // Atur tinggi barcode
                    $drawing->setCoordinates('J38'); // Letakkan di sel J47
                    $drawing->setWorksheet($sheet);
                } else {
                    $sheet->setCellValue('J38', 'QR code not found');
                }
            }
        }

        // Set the writer to Xls and output the file
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');

        // Set headers to trigger download
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Pemeriksaan Pengemasan_Report.xlsx"');
        header('Cache-Control: max-age=0');

        // Write the file to the output
        $writer->save('php://output');
    }


}
?>