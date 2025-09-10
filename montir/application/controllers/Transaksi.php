<?php
defined('BASEPATH')	or exit('No direct script access allowed');

class Transaksi extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Mtransaksi');
		if (!$this->session->userdata('id_montir')) {
			redirect('login');
		}
	}


	public function lihat_transaksi()
	{
		if (!$this->session->userdata('id_montir')) {
			redirect('login');
		}

		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$data['transaksi'] = $this->Mtransaksi->get_transaksi_by_pelanggan($id_pelanggan);

		$this->load->view('transaksi', $data);
	}

	public function selesaikan_transaksi($id_transaksi)
	{
		$this->Mtransaksi->update_status_selesai($id_transaksi);
		redirect('Home', 'refresh');
	}


}
