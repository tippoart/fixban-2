<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ulasan extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata("id_admin")) {
            redirect('/', 'refresh');
        }
        $this->load->model('Mulasan');
    }


    function index()
    {
        $this->load->model('Mulasan');
        $data["ulasan"] = $this->Mulasan->tampil();

        $this->load->view('header');
        $this->load->view('kelola_ulasan', $data);
        $this->load->view('footer');
    }

    public function balas($id_ulasan)
    {
        $this->form_validation->set_rules('balasan_ulasan', 'Balasan Ulasan', 'required', [
            'required' => '%s wajib diisi.'
        ]);

        if ($this->form_validation->run() == FALSE) {
            $this->load->model('Mulasan');
            $data['ulasan'] = $this->Mulasan->getUlasanById($id_ulasan); // Mengambil satu ulasan berdasarkan ID

            if (empty($data['ulasan'])) {
                redirect('ulasan'); // Redirect jika tidak ada ulasan yang ditemukan
            }

            $this->load->view('header');
            $this->load->view('balas_ulasan', $data);
            $this->load->view('footer');
        } else {
            $inputan = $this->input->post();
            $id_ulasan = $inputan['id_ulasan']; // Ambil ID ulasan dari form
            $balasan = [
                'balasan_ulasan' => $inputan['balasan_ulasan']
            ];

            $this->load->model('Mulasan');
            $this->Mulasan->updateBalasan($id_ulasan, $balasan);

            $this->session->set_flashdata('success', 'Balasan ulasan berhasil disimpan');
            redirect('ulasan');
        }
    }



    function hapus($id_ulasan)
    {
        echo $id_ulasan;
        $this->Mulasan->hapus($id_ulasan);
        $this->session->set_flashdata('success', 'Data ulasan berhasil dihapus');
        redirect('ulasan',  'refresh');
    }
}
