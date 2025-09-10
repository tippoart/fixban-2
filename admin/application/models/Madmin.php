<?php
class Madmin extends CI_Model
{

    function login($inputan)
    {
        $email = $inputan['surel']; 
        $password = sha1($inputan['password']); 

        $this->db->where('email', $email);
        $this->db->where('password', $password);
        $q = $this->db->get('admin');
        $cekadmin = $q->row_array();

        if (!empty($cekadmin)) {
            $this->session->set_userdata("id_admin", $cekadmin["id_admin"]);
            $this->session->set_userdata("email", $cekadmin["email"]);
            $this->session->set_userdata("nama", $cekadmin["nama"]);
            return "ada";
        } else {
            return "gak ada";
        }
    }


    function ubah($inputan, $id_admin)
    {
        if (!empty($inputan["password"])) {
            $inputan['password'] = sha1($inputan['password']);
        } else {
            unset($inputan['password']);
        }

        $this->db->where('id_admin', $id_admin);
        $this->db->update('admin', $inputan);

        //dapatkan data yang baru
        $this->db->where('id_admin', $id_admin);
        $q = $this->db->get('admin');
        $cekadmin = $q->row_array();

        //buat tiket baru
        $this->session->set_userdata("id_admin", $cekadmin["id_admin"]);
        $this->session->set_userdata("email", $cekadmin["email"]);
        $this->session->set_userdata("nama", $cekadmin["nama"]);
    }


    function tampil_data_pelanggan()
    {
        $q = $this->db->get('pelanggan');
        $d = $q->result_array();

        return $d;
    }
    function hapus_pelanggan($id)
    {

        $this->db->where('id_pelanggan', $id);
        $this->db->delete('pesan');

        $this->db->where('id_pelanggan', $id);
        $this->db->delete('transaksi');

        $this->db->where('id_pelanggan', $id);
        $this->db->delete('ulasan');

        $this->db->where('id_pelanggan', $id);
        $this->db->delete('pelanggan');
        return $this->db->affected_rows() > 0;
    }

}
