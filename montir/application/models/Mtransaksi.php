<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mtransaksi extends CI_Model
{

	public function transaksi($montir_id)
	{
		$this->db->select('t.id_transaksi, t.nama_pelanggan, t.nomor_wa_pelanggan, t.total_transaksi, t.status_transaksi, t.tanggal_transaksi, t.lokasi_pelanggan, t.pogres_pengerjaan_layanan, t.id_pelanggan');
		$this->db->from('transaksi t');
		$this->db->join('pelanggan p', 'p.id_pelanggan = t.id_pelanggan');
		$this->db->where('t.id_montir', $montir_id);
		$query = $this->db->get();
		return $query->result_array(); 
	}
	public function update_status_selesai($id_transaksi)
	{
		$this->db->where('id_transaksi', $id_transaksi);
		$this->db->update('transaksi', ['pogres_pengerjaan_layanan' => 'selesai']);
	}

}
