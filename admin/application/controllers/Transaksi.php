<?php
defined('BASEPATH')	or exit('No direct script access allowed');

class Transaksi extends CI_Controller
{
	function __construct()
	{
		parent::__construct();

		if (!$this->session->userdata("id_admin")) {
			redirect('/', 'refresh');
		}
	}

	public function index()
	{
		$this->load->model('Mtransaksi');
		$data['transaksi'] = $this->Mtransaksi->tampil();

		$this->load->model('Mmontir');
		$data["montir"] = $this->Mmontir->tampil();

		$this->load->view('header');
		$this->load->view('kelola_transaksi', $data);
		$this->load->view('footer');
	}

	function detail($id_transaksi)
	{
		$this->load->model('Mtransaksi');
		$data["transaksi"] = $this->Mtransaksi->detail($id_transaksi);
		$data["transaksi_detail"] = $this->Mtransaksi->transaksi_detail($id_transaksi);


		$this->load->view('header');
		$this->load->view('transaksi_detail', $data);
		$this->load->view('footer');
	}

	public function kirim_ke_montir()
	{
		$id_transaksi = $this->input->post('id_transaksi');
		$montir_id = $this->input->post('montir_id');

		if (!empty($id_transaksi) && !empty($montir_id)) {
			// Update transaksi dengan ID montir yang dipilih
			$data = [
				'id_montir' => $montir_id,
				'status_transaksi_kirim_ke_montir' => 'dikirim ke montir',
			];
			$this->db->where('id_transaksi', $id_transaksi);
			$this->db->update('transaksi', $data);

			$this->session->set_flashdata('success', 'Transaksi berhasil dikirim ke montir.');
		} else {
			$this->session->set_flashdata('error', 'Gagal mengirim transaksi ke montir. Lengkapi semua data.');
		}

		redirect('transaksi');
	}
	public function hapus_transaksi($id)
	{
		$this->load->model('Mtransaksi');
		$this->Mtransaksi->hapus_transaksi($id);

		$this->session->set_flashdata('success', 'Data transaksi berhasil dihapus');
		redirect('Transaksi', 'refresh');
	}
}
