<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Artikel extends CI_Controller {

    function __construct() {
        parent::__construct();

        if (!$this->session->userdata("id_admin")) {
            redirect('/','refresh');
        }
        $this->load->model("Martikel");
    }

    function index() {
        $data["artikel"] = $this->Martikel->tampil();

        $this->load->view("header");
        $this->load->view("artikel_tampil", $data);
        $this->load->view("footer");
    }

    function tambah() {
        $inputan = $this->input->post();

        $this->form_validation->set_rules("judul_artikel", "Judul artikel", "required");
        $this->form_validation->set_message("required", "%s wajib diisi");

        if ($this->form_validation->run() == TRUE) {
            $this->Martikel->simpan($inputan);
            $this->session->set_flashdata('pesan_sukses', 'Data artikel tersimpan');
            redirect('artikel', 'refresh');
        }

        $this->load->view('header');
        $this->load->view('artikel_tambah');
        $this->load->view('footer');
    }

    function hapus($id_artikel) {
        echo $id_artikel;

        $this->Martikel->hapus($id_artikel);

        $this->session->set_flashdata('pesan_sukses', 'artikel telah terhapus');

        redirect('artikel', 'refresh');
    }

    function edit($id_artikel) {
        $data["artikel"] = $this->Martikel->detail($id_artikel);
        $inputan = $this->input->post();

        $this->form_validation->set_rules("judul_artikel", "Judul artikel", "required");
        $this->form_validation->set_rules("isi_artikel", "Isi artikel", "required");
        $this->form_validation->set_message("required", "%s Harus Diisi");

        if ($this->form_validation->run() == TRUE) {
            $this->Martikel->edit($inputan, $id_artikel);
            $this->session->set_flashdata("pesan_sukses", "Data berhasil disimpan");
            redirect('artikel', 'refresh');
        }

        $this->load->view('header');
        $this->load->view('artikel_edit', $data);
        $this->load->view('footer');
    }
}
?>
