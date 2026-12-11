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
class Suhu_ruangan_spv extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('suhu_ruangan_model');
        $this->load->library('form_validation');
        $this->load->model('login_model');
        if (!$this->login_model->current_user()) {
            redirect('login');
        }
    }

    public function index()
    {
        $data = array(
            'suhu_ruangan' => $this->suhu_ruangan_model->get_all(),
            'active_nav' => 'suhu_ruangan',
        );

        $this->load->view('partials/head', $data);
        $this->load->view('supervisor/suhu_ruangan_spv');
        $this->load->view('partials/footer');
    }



    public function edit($date)
    {
        // Fetch data by date from the model
        $suhu_ruangan = $this->suhu_ruangan_model->get_by_date($date);

        // Check if data exists for the given date
        if (empty($suhu_ruangan)) {
            $this->session->set_flashdata('error_msg', 'No records found for the selected date.');
            redirect('suhu_ruangan');
        }

        // Pass data to the view
        $data['suhu_ruangan'] = $suhu_ruangan;
        $data['date'] = $date;

        $this->load->view('partials/head');
        $this->load->view('supervisor/suhu_ruangan_spv-edit', $data);
        $this->load->view('partials/footer');
    }

    public function update($date)
    {
        // Get the updated values from the form
        $supervisor = $this->input->post('supervisor');
        $paraf_spv = $this->input->post('paraf_spv');

        // Update all records with the same date
        $update_data = array(
            'supervisor' => $supervisor,
            'paraf_spv' => $paraf_spv,
        );

        $this->suhu_ruangan_model->update_by_date($date, $update_data);

        // Set a success message and redirect back to the list
        $this->session->set_flashdata('success_msg', 'Data successfully updated.');
        redirect('suhu_ruangan_spv');
    }

    public function delete($date)
    {
        // Hapus semua data untuk tanggal yang diberikan
        $this->suhu_ruangan_model->delete_by_date($date);

        // Set pesan sukses dan redirect kembali ke daftar
        $this->session->set_flashdata('success_msg', 'Data berhasil dihapus.');
        redirect('suhu_ruangan_spv');
    }


    public function hapus($uuid)
    {
        $delete = $this->suhu_ruangan_model->delete($uuid);
        if ($delete) {
            $this->session->set_flashdata('success_msg', 'Data suhu_ruangan berhasil dihapus');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal menghapus data suhu_ruangan');
        }
        redirect('suhu_ruangan');
    }


    public function print_multiple_excel()
    {
        // Get the selected UUIDs from the query string (GET request)
        $selected_uuids = $this->input->get('uuids');

        // Explode the UUIDs into an array
        $selected_uuids = explode(',', $selected_uuids);

        // Correct the path to point to the local template on your server
        $filePath = FCPATH . 'assets/excel/QR 02 pemeriksaan suhu ruangan.xls'; // Path to your template

        // Load your Excel template
        $spreadsheet = IOFactory::load($filePath);

        // Get active sheet from the loaded template
        $sheet = $spreadsheet->getActiveSheet();

        // Insert the company name "PT Charoen Pokphand Indonesia" into cell A1
        $sheet->setCellValue('A1', 'PT Charoen Pokphand Indonesia');

        // Variables to track if date has already been set
        $catatanRow = 36; 
        $dateSet = false;
        $username = false;
        $supervisor = false;
        $paraf_supervisor = false;
        $shiftArray = []; // Array to hold unique shift values
        $catatanString = ''; // Initialize catatan string to hold concatenated values

        // Array to store the data for sorting later
        $allData = [];

        // Define a mapping for 'pukul' values to rows (adjust row numbers as needed)
        $pukulRowMapping = [
            '01:00' => 12,
            '02:00' => 13,
            '03:00' => 14,
            '04:00' => 15,
            '05:00' => 16,
            '06:00' => 17,
            '07:00' => 18,
            '08:00' => 19,
            '09:00' => 20,
            '10:00' => 21,
            '11:00' => 22,
            '12:00' => 23,
            '13:00' => 24,
            '14:00' => 25,
            '15:00' => 26,
            '16:00' => 27,
            '17:00' => 28,
            '18:00' => 29,
            '19:00' => 30,
            '20:00' => 31,
            '21:00' => 32,
            '22:00' => 33,
            '23:00' => 34,
            '00:00' => 11
            // Add more mappings if needed for other times
        ];

        // Check if there are selected UUIDs
        if (!empty($selected_uuids)) {
            // Loop through each selected UUID and collect data
            foreach ($selected_uuids as $uuid) {
                $data = $this->suhu_ruangan_model->get_by_uuid($uuid);
                if (!empty($data)) {
                    $allData[] = $data; // Collect the data in an array
                }
            }

            // Sort the collected data by 'created_at'
            usort($allData, function ($a, $b) {
                return strtotime($a->created_at) - strtotime($b->created_at);
            });

            // Now loop through the sorted data and process it
            foreach ($allData as $data) {
                // Set date once, or replace if new data is provided
                if (!$dateSet || !empty($data->date)) {
                    $sheet->setCellValue('C5', $data->date ?? '');
                    $dateSet = true; // Mark date as set
                }

                if (!$username || !empty($data->username)) {
                    $sheet->setCellValue('C41', $data->username ?? '');
                    $username = true; // Mark date as set
                }
                if (!$supervisor || !empty($data->supervisor)) {
                    $sheet->setCellValue('S41', $data->supervisor ?? '');
                    $supervisor = true; // Mark date as set
                }
                if (!$paraf_supervisor || !empty($data->paraf_spv)) {
                    $sheet->setCellValue('U41', $data->paraf_spv ?? '');
                    $paraf_supervisor = true; // Mark date as set
                }

                // Append unique shift values to the shift array if not already added
                if (!empty($data->shift) && !in_array($data->shift, $shiftArray)) {
                    $shiftArray[] = $data->shift; // Only add unique shift values
                }

                // Get the row number for the current 'pukul'
                $startingRow = $pukulRowMapping[$data->pukul] ?? null; // Use the mapping array

                if ($startingRow !== null) {
                    // Fill the sheet with the main data starting at the mapped row for the current 'pukul'
                    $sheet->setCellValue('A' . $startingRow, $data->pukul ?? '');
                    $sheet->setCellValue('B' . $startingRow, $data->chill_room ?? '');
                    $sheet->setCellValue('C' . $startingRow, $data->cold_stor1 ?? '');
                    $sheet->setCellValue('D' . $startingRow, $data->cold_stor2 ?? '');
                    $sheet->setCellValue('E' . $startingRow, $data->anteroom ?? '');
                    $sheet->setCellValue('F' . $startingRow, $data->sea_T ?? '');
                    $sheet->setCellValue('G' . $startingRow, $data->sea_RH ?? '');
                    $sheet->setCellValue('H' . $startingRow, $data->prep_room ?? '');
                    $sheet->setCellValue('I' . $startingRow, $data->cooking_room ?? '');
                    $sheet->setCellValue('J' . $startingRow, $data->filling_room ?? '');
                    $sheet->setCellValue('K' . $startingRow, $data->rice_room ?? '');
                    $sheet->setCellValue('L' . $startingRow, $data->noodle_room ?? '');
                    $sheet->setCellValue('M' . $startingRow, $data->topping_area ?? '');
                    $sheet->setCellValue('N' . $startingRow, $data->packing_karton ?? '');
                    $sheet->setCellValue('O' . $startingRow, $data->dry_T ?? '');
                    $sheet->setCellValue('P' . $startingRow, $data->dry_RH ?? '');
                    $sheet->setCellValue('Q' . $startingRow, $data->cold_fg ?? '');
                    $sheet->setCellValue('R' . $startingRow, $data->anteroom_fg ?? '');
                    $sheet->setCellValue('S' . $startingRow, $data->keterangan ?? '');
                    $sheet->setCellValue('T' . $startingRow, $data->paraf_qc ?? '');
                    $sheet->setCellValue('U' . $startingRow, $data->paraf_produksi ?? '');
                    
                    if (!empty($data->catatan)) {
                        $sheet->setCellValue('B' . $catatanRow, $data->catatan); // Insert catatan in column B
                        $catatanRow++; // Move to the next row for the next catatan
                    }
                }
            }

            // After the loop, set the final unique shift values and concatenated catatan strings in the cells
            $sheet->setCellValue('F5', implode(', ', $shiftArray)); // For unique shifts, joined by commas
        
        }

        // Set the writer to Xls and output the file
        $writer = IOFactory::createWriter($spreadsheet, 'Xls');

        // Set headers to trigger download
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Suhu_Ruangan_Multiple_Report.xls"');
        header('Cache-Control: max-age=0');

        // Write the file to the output
        $writer->save('php://output');
    }


}
?>