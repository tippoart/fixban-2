<?php
class Mpelanggan extends CI_Model
{

    function login($inputan)
    {
        $email = $inputan['email_pelanggan'];
        $password = sha1($inputan['password_pelanggan']);
        $this->db->where('email_pelanggan', $email);
        $this->db->where('password_pelanggan', $password);
        $q = $this->db->get('pelanggan');
        $cekpelanggan = $q->row_array();

        if (!empty($cekpelanggan)) {
            $this->session->set_userdata("id_pelanggan", $cekpelanggan["id_pelanggan"]);
            $this->session->set_userdata("email_pelanggan", $cekpelanggan["email_pelanggan"]);
            $this->session->set_userdata("nama_pelanggan", $cekpelanggan["nama_pelanggan"]);
            $this->session->set_userdata("password_pelanggan", $cekpelanggan["password_pelanggan"]);

            return "ada";
        } else {
            return "gak ada";
        }
    }


    function ubah($inputan, $id_pelanggan)
    {
        if (!empty($inputan["password_pelanggan"])) {
            $inputan['password_pelanggan'] = sha1($inputan['password_pelanggan']);
        } else {
            unset($inputan['password_pelanggan']);
        }

        $this->db->where('id_pelanggan', $id_pelanggan);
        $this->db->update('pelanggan', $inputan);

        //dapatkan data yang baru
        $this->db->where('id_pelanggan', $id_pelanggan);
        $q = $this->db->get('pelanggan');
        $cekpelanggan = $q->row_array();

        //buat tiket baru
        $this->session->set_userdata("id_pelanggan", $cekpelanggan["id_pelanggan"]);
        $this->session->set_userdata("email_pelanggan", $cekpelanggan["email_pelanggan"]);
        $this->session->set_userdata("nama_pelanggan", $cekpelanggan["nama_pelanggan"]);
    }



    function simpan($inputan)
    {
        if (isset($inputan['password_pelanggan'])) {
            $inputan['password_pelanggan'] = sha1($inputan['password_pelanggan']);
        }
        $this->db->insert('pelanggan', $inputan);
        return true;
    }
}
