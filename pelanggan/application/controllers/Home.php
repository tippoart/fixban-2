<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('id_pelanggan')) {
            redirect('/', 'refresh');
        }
        $this->load->model('Mpesan');
        $this->load->model('Mlayanan');
        $this->load->model('Mulasan');
    }

    
    public function index()
    {
        $id_pelanggan = $this->session->userdata('id_pelanggan');
        $id_montir = $this->input->get('id_montir'); // Ambil ID montir dari query string (opsional)

        if ($id_pelanggan) {
            $all_messages = [];

            // Jika ada montir yang dipilih, ambil pesan hanya untuk montir tersebut
            if ($id_montir) {
                $all_messages = $this->Mpesan->get_all_messages($id_pelanggan, $id_montir);
            } else {
                // Jika tidak ada montir yang dipilih, ambil pesan default
                $default_montir_id = $this->Mpesan->get_montir_id_from_transaksi($id_pelanggan);
                if ($default_montir_id) {
                    $all_messages = $this->Mpesan->get_all_messages($id_pelanggan, $default_montir_id);
                }
            }

            // Ambil daftar montir yang pernah berinteraksi dengan pelanggan
            $data_montir['data_montir'] = $this->Mpesan->get_montir_by_pelanggan($id_pelanggan);

            // Urutkan pesan berdasarkan ID
            usort($all_messages, function ($a, $b) {
                return $a['id_pesan'] <=> $b['id_pesan'];
            });

            $data = [
                'all_messages' => $all_messages,
                'montir_list' => $data_montir['data_montir'], // Kirim daftar montir ke view
                'selected_montir' => $id_montir // Montir yang dipilih saat ini
            ];
            $data['ulasan'] = $this->Mulasan->get_all_ulasan();
            $data["layanan"] = $this->Mlayanan->tampil();
            $this->load->view('home', $data);
        }
    }


    public function get_messages_by_montir()
    {
        $id_pelanggan = $this->session->userdata('id_pelanggan');
        $input = json_decode(file_get_contents('php://input'), true);

        if (!$id_pelanggan || !isset($input['id_montir'])) {
            http_response_code(400); // Bad Request
            echo json_encode(['error' => 'Invalid request: Missing required parameters']);
            return;
        }

        $id_montir = $input['id_montir'];

        try {
            // Dapatkan semua pesan dari model
            $messages = $this->Mpesan->get_all_messages($id_pelanggan, $id_montir);
            log_message('info', 'Pesan yang diterima: ' . json_encode($messages));

            // Kirim data langsung tanpa tambahan `type`
            echo json_encode($messages);
        } catch (Exception $e) {
            log_message('error', 'Error fetching messages: ' . $e->getMessage());
            http_response_code(500); // Internal Server Error
            echo json_encode(['error' => 'Server error occurred']);
        }
    }

}
