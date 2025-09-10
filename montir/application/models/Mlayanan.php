<?php
class Mlayanan extends CI_Model {

    function tampil() {
        $q = $this->db->get("layanan");
        if ($q->num_rows() > 0) {
            return $q->result_array();
        } else {
            return array();
        }
    }

    public function simpan($inputan)
    {
        // Pastikan data yang dimasukkan sudah benar
        $data = [
            'judul_layanan'   => $inputan['layanan'],  // Sesuaikan dengan nama field di database
            'harga'     => $inputan['harga'],    // Sesuaikan dengan nama field di database
            'deskripsi' => $inputan['deskripsi'] // Sesuaikan dengan nama field di database
        ];

        // Simpan data ke database
        $this->db->insert('layanan', $data);
        return true;
    }


    function hapus($id_layanan) {
        $this->db->where('id_layanan', $id_layanan);
        $this->db->delete('layanan');
    }

    public function detail($id_layanan)
    {
        // Query untuk mendapatkan data layanan berdasarkan id_layanan
        $this->db->where('id_layanan', $id_layanan);
        $query = $this->db->get('layanan');
        return $query->row_array(); // Mengembalikan data dalam bentuk array
    }
    function ubah($inputan, $id_layanan) {
       
        $this->db->where('id_layanan', $id_layanan);
        $this->db->update('layanan', $inputan);
    }
       
}
?>
