<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pesan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mpesan');
        if (!$this->session->userdata('id_montir')) {
            redirect('Welcome', 'refresh');
        }
    }

    // Endpoint untuk mengirim pesan
    public function kirim_pesan()
    {
        $this->form_validation->set_rules('pesan', 'Pesan', 'required');
        $this->form_validation->set_rules('id_pelanggan', 'Pelanggan', 'required');
        $this->form_validation->set_message("required", "%s wajib diisi");

        if ($this->form_validation->run() == TRUE) {
            $inputan = $this->input->post();
            $this->Mpesan->kirim_pesan($inputan);

            if ($this->input->is_ajax_request()) {
                echo json_encode(['status' => 'success']);
            } else {
                redirect('/', 'refresh');
            }
        } else {
            if ($this->input->is_ajax_request()) {
                echo json_encode(['status' => 'error']);
            } else {
                $this->session->set_flashdata('pesan_gagal', 'Pesan gagal dikirim.');
            }
        }
    }


}
