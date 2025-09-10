<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pesan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mpesan');
        if (!$this->session->userdata('id_pelanggan')) {
            redirect('login');
        }
    }

    // Endpoint untuk mengirim pesan
    public function kirim_pesan()
    {
        $id_pelanggan = $this->session->userdata('id_pelanggan');
        $id_montir = $this->input->post('id_montir');
        $pesan = $this->input->post('pesan');

        // Debugging data
        log_message('debug', 'ID Pelanggan: ' . $id_pelanggan);
        log_message('debug', 'ID Montir: ' . $id_montir);
        log_message('debug', 'Pesan: ' . $pesan);

        if ($id_pelanggan && $id_montir && $pesan) {
            $data = [
                'id_pelanggan' => $id_pelanggan,
                'id_montir' => $id_montir,
                'pesan' => $pesan
            ];

            // Simpan pesan ke database
            $this->Mpesan->insertMessage($data);

            // Kirimkan respons JSON
            echo json_encode(['status' => 'success', 'message' => 'Pesan berhasil dikirim']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
        }
    }

    









}
