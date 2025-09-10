<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * 
 */
class Mmember extends CI_Model
{
	
	
	function detail($id_member) {
		$this->db->where('id_member', $id_member);
		$q = $this->db->get('pelanggan');
		$d = $q->row_array();

		return $d;
	}

	function get_total_users()
	{
		// Menghitung jumlah total pengguna
		$this->db->select('COUNT(id_pelanggan) as total_users'); // ganti 'id_member' jika kolomnya berbeda
		$q = $this->db->get('pelanggan');
		$result = $q->row_array();

		return $result['total_users']; // Mengembalikan jumlah total pengguna
	}

	function get_weekly_revenue()
	{
		// Mengambil semua transaksi dengan status 'lunas'
		$this->db->select('DATE(tanggal_transaksi) as date, COUNT(id_transaksi) as total_transactions, COALESCE(SUM(total_transaksi), 0) as daily_revenue');
		$this->db->where('status_transaksi', 'lunas');
		$this->db->group_by('DATE(tanggal_transaksi)'); // Kelompokkan berdasarkan tanggal
		$q = $this->db->get('transaksi');

		return $q->result_array(); // Mengembalikan hasil sebagai array
	}






}

 ?>