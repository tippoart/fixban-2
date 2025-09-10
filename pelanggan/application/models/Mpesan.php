<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mpesan extends CI_Model
{


    
     function get_montir_id_from_transaksi($id_pelanggan)
    {
        // Query untuk mengambil ID montir dari transaksi pelanggan
        $this->db->select('id_montir');
        $this->db->from('transaksi');
        $this->db->where('id_pelanggan', $id_pelanggan);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row()->id_montir; // Mengembalikan ID montir
        }
        return null; // Jika ID montir tidak ditemukan
    }

    public function get_all_messages($id_pelanggan, $id_montir)
    {
        $this->db->select('id_pesan, id_pelanggan, id_montir, pesan');
        $this->db->from('pesan');
        $this->db->where('id_pelanggan', $id_pelanggan);
        $this->db->where('id_montir', $id_montir);
        $this->db->order_by('id_pesan', 'ASC');

        // Mengembalikan hasil query sebagai array
        return $this->db->get()->result_array();
    }





    public function get_montir_by_pelanggan($id_pelanggan)
    {
        // Mengambil montir yang pernah mengirim pesan ke pelanggan
        $this->db->distinct(); // Hanya ambil montir yang unik
        $this->db->select('pesan.id_montir, montir.nama_montir'); // Tentukan tabel mana yang dimaksud
        $this->db->join('montir', 'montir.id_montir = pesan.id_montir');
        $this->db->where('pesan.id_pelanggan', $id_pelanggan); // Pastikan menggunakan pesan.id_pelanggan
        $query = $this->db->get('pesan');
        return $query->result_array();
    }




    public function kirim_pesan()
    {
        $id_pelanggan = $this->session->userdata('id_pelanggan');
        $id_montir = $this->input->post('id_montir');
        $pesan = $this->input->post('pesan');

        if ($id_pelanggan && $id_montir && $pesan) {
            $data = [
                'id_pelanggan' => $id_pelanggan,
                'id_montir' => $id_montir,
                'pesan' => $pesan
            ];

            $this->Mpesan->insertMessage($data); // Simpan pesan ke database

            echo json_encode(['status' => 'success', 'message' => 'Pesan berhasil dikirim']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
        }
    }

    public function insertMessage($data)
    {
        // Masukkan data ke dalam tabel pesan
        $this->db->insert('pesan', $data);

        // Periksa apakah data berhasil disimpan
        if ($this->db->affected_rows() > 0) {
            return true;
        } else {
            return false;
        }
    }







   





}
