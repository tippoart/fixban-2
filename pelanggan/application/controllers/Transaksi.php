<?php
defined('BASEPATH')	or exit('No direct script access allowed');

class Transaksi extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Mtransaksi');
		include 'midtrans-php/Midtrans.php';
		\Midtrans\Config::$serverKey = 'SB-Mid-server-gKb2royUoXd272tsswAVHWs1'; // 
		\Midtrans\Config::$isProduction = false;
		\Midtrans\Config::$isSanitized = true;
		\Midtrans\Config::$is3ds = true;
		if (!$this->session->userdata('id_pelanggan')) {
			redirect('login');
		}
	}


	public function lihat_transaksi()
	{
		if (!$this->session->userdata('id_pelanggan')) {
			redirect('login');
		}

		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$data['transaksi'] = $this->Mtransaksi->get_transaksi_by_pelanggan($id_pelanggan);

		$this->load->view('transaksi', $data);
	}

	public function createTransaction()
	{

		$this->form_validation->set_rules('nama_pelanggan', 'Nama', 'required');
		$this->form_validation->set_rules('whatsapp', 'Nomor Whatsapp', 'required|numeric');
		$this->form_validation->set_rules('lokasi', 'Lokasi', 'required');
		$this->form_validation->set_rules('layanan', 'Layanan', 'required');


		if ($this->form_validation->run() == FALSE) {
			$this->load->view('Welcome');
		} else {

			$pelanggan_id = $this->session->userdata('id_pelanggan');
			$name = htmlspecialchars($this->input->post('nama_pelanggan'), ENT_QUOTES, 'UTF-8');
			$whatsapp = htmlspecialchars($this->input->post('whatsapp'), ENT_QUOTES, 'UTF-8');
			$lokasi = htmlspecialchars($this->input->post('lokasi'), ENT_QUOTES, 'UTF-8');
			$layanan = htmlspecialchars($this->input->post('layanan'), ENT_QUOTES, 'UTF-8');
			$harga_input = $this->input->post('harga_asli');
			$id_layanan = $this->db->get_where('layanan', ['id_layanan' => $layanan])->row_array();

			if (!is_numeric($harga_input)) {
				echo json_encode(['error' => 'Format harga tidak valid']);
				return;
			}
			$harga = (int) $harga_input;

			if ($harga < 1) {
				$harga = 1;
			}

			$order_id = $this->Mtransaksi->createOrder([
				'nama_pelanggan' => $name,
				'nomor_wa_pelanggan' => $whatsapp,
				'lokasi_pelanggan' => $lokasi,
				'jenis_layanan' => $layanan,
				'total_transaksi' => $harga,
				'id_pelanggan' => $pelanggan_id,
				'id_layanan' => $id_layanan['id_layanan'],
				'status_transaksi' => 'pesan', 
				'tanggal_transaksi' => date('Y-m-d H:i:s')
			]);

			$transaction_details = [
				'order_id' => $order_id,
				'gross_amount' => $harga
			];
			$customer_details = [
				'first_name' => $name,
				'phone' => $whatsapp,
				'address' => $lokasi
			];
			$params = [
				'transaction_details' => $transaction_details,
				'customer_details' => $customer_details
			];

			header('Content-Type: application/json');
			try {
				$snapToken = \Midtrans\Snap::getSnapToken($params);
				echo json_encode(['snapToken' => $snapToken]);
			} catch (Exception $e) {
				echo json_encode(['error' => $e->getMessage()]);
				return;
			}
		}
	}



	public function createPayment($id_transaksi)
	{
		header('Content-Type: application/json');
		$transaksi = $this->Mtransaksi->transaksi_detail($id_transaksi);

		if ($transaksi && $transaksi->status_transaksi === 'pesan') {
	
			$orderId = $transaksi->id_transaksi;
			$totalAmount = $transaksi->total_transaksi;
			$transaction_details = [
				'order_id' => $orderId . time(),
				'gross_amount' => $totalAmount
			];
			$transaksi = $this->Mtransaksi->get_transaksi_with_customer($id_transaksi);
			$customer_details = [
				'first_name' => $transaksi->nama_pelanggan,
				'phone' => $transaksi->nomor_wa_pelanggan,
				'address' => $transaksi->lokasi_pelanggan
			];

			$payment_params = [
				'transaction_details' => $transaction_details,
				'customer_details' => $customer_details
			];
			try {
				$snapToken = \Midtrans\Snap::getSnapToken($payment_params);
				echo json_encode([
					'snap_token' => $snapToken,
					'error' => 'Pesan error jika ada'
				]);
			} catch (Exception $e) {
				echo json_encode(['error' => $e->getMessage()]);
				return;
			}
		} else {
			return redirect('Transaksi/lihat_transaksi');
		}
	}


	public function updateStatus($id_transaksi)
	{
		header('Content-Type: application/json');
		$input = json_decode(file_get_contents('php://input'), true);
		if (!$id_transaksi || !isset($input['status']) || !in_array($input['status'], ['pesan', 'lunas'])) {
			echo json_encode(['success' => false, 'message' => 'Data tidak valid atau status tidak sesuai.']);
			return;
		}
		$status = $input['status'];
		$updated = $this->Mtransaksi->update_status($id_transaksi, $status);

		if ($updated) {
			echo json_encode(['success' => true]);
		} else {
			echo json_encode(['success' => false, 'message' => 'Gagal memperbarui status transaksi.']);
		}
	}


	public function updateStatusHome()
	{
		header('Content-Type: application/json');
		$input = json_decode(file_get_contents('php://input'), true);
		if (!isset($input['status']) || !in_array($input['status'], ['pesan', 'lunas'])) {
			echo json_encode(['success' => false, 'message' => 'Data tidak valid atau status tidak sesuai.']);
			return;
		}
		$status = $input['status'];
		$updated = $this->Mtransaksi->update_status_transaksi_home($status);

		if ($updated) {
			echo json_encode(['success' => true]);
		} else {
			echo json_encode(['success' => false, 'message' => 'Tidak ada transaksi yang dapat diperbarui.']);
		}
	}
}
