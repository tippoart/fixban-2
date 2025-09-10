<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('id_montir')) {
            redirect('/', 'refresh');
        }

        // Memuat model untuk mengambil data transaksi
        $this->load->model('Mtransaksi');
        $this->load->model('Mpesan');
    }

    public function index()
    {
        $montir_id = $this->session->userdata('id_montir');
        $data['transaksi'] = $this->Mtransaksi->transaksi($montir_id);
        $selected_pelanggan = $this->input->post('id_pelanggan') ?: null;
        $data['selected_pelanggan'] = $selected_pelanggan;
        $this->load->view('home', $data);
    }


    public function getChatMessages()
    {
        $montir_id = $this->session->userdata('id_montir');
        log_message('debug', 'Montir ID: ' . $montir_id);
        $id_pelanggan = $this->input->post('id_pelanggan');
        log_message('debug', 'Pelanggan ID: ' . $id_pelanggan);

        if ($id_pelanggan) {
            // Ambil pesan berdasarkan id_pelanggan dan id_montir
            $chats = $this->Mpesan->getMessages($id_pelanggan, $montir_id);
            log_message('debug', 'Pesan: ' . print_r($chats, true));

            // Tampilkan pesan dalam format HTML
            foreach ($chats as $chat) {
                $isMontir = $chat['id_montir'] === $montir_id;
                echo '<div class="pesan ' . ($isMontir ? 'bg-montir' : 'bg-pelanggan') . '">';
                echo '<p class="' . ($isMontir ? '' : 'text-end') . '">' . htmlspecialchars($chat['pesan']) . '</p>';
                echo '</div>';
            }
        } else {
            echo '<p class="text-muted">Pilih pelanggan untuk melihat pesan.</p>';
        }
    }


}
