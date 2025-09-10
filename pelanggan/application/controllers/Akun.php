<?php

class Akun extends CI_Controller
{
	function __construct()
	{
		parent::__construct();

		if (!$this->session->userdata("id_pelanggan")) {
			redirect('/', 'refresh');
		}
	}

	function ubah_profil()
	{
		$inputan = $this->input->post();

		$this->form_validation->set_rules("email_pelanggan", "Surel", "required");
		$this->form_validation->set_rules("nama_pelanggan", "Nama Lengkap", "required");
		$this->form_validation->set_rules('password_pelanggan', 'Kata sandi', 'min_length[11]');
		$this->form_validation->set_message("required", "%s wajib diisi");
		$this->form_validation->set_message('min_length', ' %s harus memiliki minimal %s karakter');

		if ($this->form_validation->run() == TRUE) {
			$this->load->model('Mpelanggan');
			$id_pelanggan = $this->session->userdata("id_pelanggan");
			$this->Mpelanggan->ubah($inputan, $id_pelanggan);

			$this->session->set_flashdata('success', 'Akun telah diubah');
			redirect('Akun/profil', 'refresh');
		}
	
	}

	public function profil()
	{
		$userId = $this->session->userdata('id_pelanggan');
		$this->load->model('Mtransaksi');
		$transaksi = $this->Mtransaksi->getTransaksiByStatus($userId, 'lunas');
		$totalLunas = 0;
		foreach ($transaksi as $item) {
			$totalLunas += $item->total_transaksi;
		}
		$data['transaksi'] = $transaksi;
		$data['totalLunas'] = $totalLunas;

		$this->load->view('profil', $data);
	}
}
