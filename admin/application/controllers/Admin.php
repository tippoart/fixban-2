<?php

class Admin extends CI_Controller
{
    function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata("id_admin")) {
            redirect('/', 'refresh');
        }
    }

    function kelola_pelanggan()
    {
        $this->load->model('Madmin');
        $data["pelanggan"] = $this->Madmin->tampil_data_pelanggan();
        $this->load->view('header');
        $this->load->view('kelola_pelanggan', $data);
        $this->load->view('footer');
    }

    function hapus_pelanggan($id)
    {
        $this->load->model('Madmin');
        $hapus = $this->Madmin->hapus_pelanggan($id);

        if ($hapus) { 
            $this->session->set_flashdata('success', 'Data pelanggan berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Data pelanggan gagal dihapus atau tidak ditemukan');
        }
        redirect('Admin/kelola_pelanggan', 'refresh');
    }

}
