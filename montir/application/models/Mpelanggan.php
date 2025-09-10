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
            $this->session->set_userdata('role', 'pelanggan');

            return "ada";
        } else {
            return "gak ada";
        }
    }


    // function ubah($inputan, $id_admin) {
    //     if (!empty($inputan["password"])) {
    //         $inputan['password'] = sha1($inputan['password']);
    //     } else {
    //         unset($inputan['password']);
    //     }

    //     $this->db->where('id_admin', $id_admin);
    //     $this->db->update('admin', $inputan);

    //     //dapatkan data yang baru
    //     $this->db->where('id_admin', $id_admin);
    //     $q = $this->db->get('admin');
    //     $cekadmin = $q->row_array();

    //     //buat tiket baru
    //     $this->session->set_userdata("id_admin", $cekadmin["id_admin"]);
    //     $this->session->set_userdata("email", $cekadmin["email"]);
    //     $this->session->set_userdata("nama", $cekadmin["nama"]);
    // }



    function simpan($inputan)
    {
        // Pastikan password di-hash menggunakan SHA1
        if (isset($inputan['password_pelanggan'])) {
            $inputan['password_pelanggan'] = sha1($inputan['password_pelanggan']);
        }

        // Masukkan data ke dalam tabel 'pelanggan'
        $this->db->insert('pelanggan', $inputan);
        return true;
    }


}
 ?>