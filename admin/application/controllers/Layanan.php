<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Layanan extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		if (!$this->session->userdata("id_admin")) {
			redirect('/', 'refresh');
		}
		$this->load->model('Mlayanan');
	}


	function index()
	{
		$this->load->model('Mlayanan');
		$data["kelola"] = $this->Mlayanan->tampil();

		$this->load->view('header');
		$this->load->view('kelola_layanan', $data);
		$this->load->view('footer');
	}

	public function tambah()
	{
		$this->form_validation->set_rules('layanan', 'Layanan', 'required');
		$this->form_validation->set_rules('deskripsi', 'Deskripsi Layanan', 'required');
		$this->form_validation->set_rules('harga', 'Harga layanan', 'required|numeric');

		$this->form_validation->set_message("required", "%s wajib diisi");
		$this->form_validation->set_message("numeric", "%s harus berupa angka");

	
		if ($this->form_validation->run() == FALSE) {
			$this->load->view('header');
			$this->load->view('tambah_layanan');
			$this->load->view('footer');
		} else {
			$inputan = $this->input->post();

			if ($inputan) {
				$this->load->model('Mlayanan');
				$this->Mlayanan->simpan($inputan);
				$this->session->set_flashdata('success', 'Data layanan berhasil disimpan');
				redirect('layanan');
			}
		}
	}



	function hapus($id_layanan)
	{
		echo $id_layanan;
		$this->Mlayanan->hapus($id_layanan);
		$this->session->set_flashdata('success', 'Data layanan berhasil dihapus');
		redirect('layanan',  'refresh');
	}

	public function ubah($id_layanan)
	{
		$data["id_layanan"] = $id_layanan;
		$data["layanan"] = $this->Mlayanan->detail($id_layanan);

		$this->form_validation->set_rules('judul_layanan', 'Layanan', 'required');
		$this->form_validation->set_rules('deskripsi', 'Deskripsi Layanan', 'required');
		$this->form_validation->set_rules('harga', 'Harga layanan', 'required|numeric');
		$this->form_validation->set_message("required", "%s wajib diisi");
		$this->form_validation->set_message("numeric", "%s harus berupa angka");

		$inputan = $this->input->post();
		if ($this->form_validation->run() == FALSE) {
			$this->load->view('header');
			$this->load->view('ubah_layanan', $data);
			$this->load->view('footer');
		} else {
			if ($inputan) {
				$this->load->model('Mlayanan');
				$this->Mlayanan->ubah($inputan, $id_layanan);
				$this->session->set_flashdata('success', 'Data layanan berhasil diubah');
				redirect('layanan', 'refresh');
			}
		}
	}

}
