<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Montir extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata("id_admin")) {
            redirect('/', 'refresh');
        }
        $this->load->model('Mmontir');
    }


    function kelola_montir()
    {
        $this->load->model('Mmontir');
        $data["montir"] = $this->Mmontir->tampil();

        $this->load->view('header');
        $this->load->view('kelola_montir', $data);
        $this->load->view('footer');
    }

    public function tambah()
    {
        // Aturan validasi
        $this->form_validation->set_rules('email_montir', 'Surel montir', 'required|valid_email', [
            'required' => '%s wajib diisi.',
            'valid_email' => '%s harus berupa alamat email yang valid.'
        ]);
        $this->form_validation->set_rules('nama_montir', 'Nama montir', 'required', [
            'required' => '%s wajib diisi.'
        ]);
        $this->form_validation->set_rules('password_montir', 'Kata sandi', 'required|min_length[11]', [
            'required' => '%s wajib diisi.',
            'min_length' => '%s harus memiliki minimal 11 karakter.'
        ]);

        if ($this->form_validation->run() == FALSE) {
            // Jika validasi gagal, kembalikan ke form dengan pesan error
            $this->load->view('header');
            $this->load->view('tambah_montir');
            $this->load->view('footer');
        } else {
            // Proses tambah data
            $inputan = $this->input->post();

            if ($inputan) {
                $this->load->model('Mmontir');
                $this->Mmontir->simpan($inputan);

                // Set pesan sukses
                $this->session->set_flashdata('success', 'Data montir berhasil disimpan');

                // Redirect ke halaman montir
                redirect('montir/kelola_montir', 'refresh');
            }
        }
    }



    function hapus($id_montir)
    {

        if ($this->Mmontir->hapus($id_montir)) {
            $this->session->set_flashdata('success', 'Data montir berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Data montir gagal dihapus');
        }
        redirect('Montir/kelola_montir', 'refresh');
    }

    public function ubah($id_montir)
    {
        $this->load->model('Mmontir');
        $data["id_montir"] = $id_montir;
        $data["montir"] = $this->Mmontir->detail($id_montir);
        if (!$data["montir"]) {
            show_error('Data montir tidak ditemukan!', 404);
            return;
        }
        $inputan = $this->input->post();
        // Atur rules validasi
        $this->load->library('form_validation');
        $this->form_validation->set_rules('email_montir', 'Surel montir', 'required|valid_email');
        $this->form_validation->set_rules('nama_montir', 'Nama montir', 'required');
        $this->form_validation->set_rules('password_montir', 'Kata sandi', 'min_length[11]');
        $this->form_validation->set_message("required", "%s wajib diisi");
        $this->form_validation->set_message('min_length', 'Field %s harus memiliki minimal %s karakter');
        $this->form_validation->set_message('valid_email', 'Field %s harus berupa email yang valid');

        if ($this->form_validation->run() == TRUE) {
            $this->Mmontir->ubah($inputan, $id_montir);
            $this->session->set_flashdata('success', 'Akun montir berhasil diubah.');
            redirect('montir/kelola_montir', 'refresh');
        } else {
            $this->load->view('header');
            $this->load->view('ubah_montir', $data);
            $this->load->view('footer');
        }
    }
}
