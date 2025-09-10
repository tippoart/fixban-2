<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ulasan extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata("id_pelanggan")) {
            redirect('/', 'refresh');
        }
        $this->load->model('Mulasan');
    }

    public function kirim()
    {
        $this->form_validation->set_rules('Ulasan', 'Ulasan', 'required');
        $this->form_validation->set_message('required', '%s wajib diisi.');
        $id_pelanggan = $this->session->userdata('id_pelanggan');

        $ulasan_exists = $this->Mulasan->check_ulasan($id_pelanggan);

        if ($ulasan_exists) {
            $this->session->set_flashdata('warning', 'Anda sudah memberikan ulasan.');
            redirect('/', 'refresh');
            return;
        }

        // Jika form valid dan pelanggan belum memberikan ulasan
        if ($this->form_validation->run() == TRUE) {
            $data = [
                'ulasan_pelanggan' => $this->input->post('Ulasan', TRUE), 
                'id_pelanggan' => $id_pelanggan 
            ];

            // Simpan ke database
            $insert = $this->Mulasan->kirim_ulasan($data);

            if ($insert) {
                $this->session->set_flashdata('success', 'Ulasan berhasil dikirim!');
            } else {
                $this->session->set_flashdata('error', 'Terjadi kesalahan saat mengirim ulasan.');
            }

            redirect(base_url());
        } else {
            $this->load->view('home');
        }
    }


}
