<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mtransaksi extends CI_Model
{
	protected $table = 'transaksi'; 

	public function get_transaksi_by_pelanggan($id_pelanggan)
	{
		$this->db->where('id_pelanggan', $id_pelanggan);
		$query = $this->db->get($this->table);
		return $query->result();
	}

	public function createOrder($data)
	{
		$layanan = $this->db->get_where('layanan', ['id_layanan' => $data['jenis_layanan']])->row_array();
		if ($layanan) {
			$data['jenis_layanan'] = $layanan['judul_layanan'];
			$this->db->insert($this->table, $data);
			return $this->db->insert_id();
		}
		return false;
	}

	public function transaksi_detail($id_transaksi)
	{
		return $this->db->get_where($this->table, ['id_transaksi' => $id_transaksi])->row();
	}


	public function get_transaksi_with_customer($id_transaksi)
	{
		$this->db->select('transaksi.*, pelanggan.nama_pelanggan');
		$this->db->from($this->table);
		$this->db->join('pelanggan', 'pelanggan.id_pelanggan = transaksi.id_pelanggan');
		$this->db->where('transaksi.id_transaksi', $id_transaksi);
		return $this->db->get()->row();
	}

	public function update_status($id_transaksi, $status)
	{
		if (!in_array($status, ['pesan', 'lunas'])) {
			return false;
		}
		$this->db->where('id_transaksi', $id_transaksi);
		return $this->db->update('transaksi', ['status_transaksi' => $status]);
	}

	function update_status_transaksi_home($status)
	{
		if (!in_array($status, ['pesan', 'lunas'])) {
			return false;
		}

		$this->db->where('status_transaksi', 'pesan');
		$this->db->order_by('id_transaksi', 'DESC');
		$this->db->limit(1);

		return $this->db->update('transaksi', ['status_transaksi' => $status]);
	}


	public function getTransaksiByStatus($userId, $status)
	{
		$this->db->where('id_pelanggan', $userId);
		$this->db->where('status_transaksi', $status);
		$query = $this->db->get('transaksi');
		return $query->result();
	}
}
