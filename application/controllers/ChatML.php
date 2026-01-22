<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ChatML extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('ChatML_model');
        $this->load->helper('url');
    }

    public function index() {
        $data['title'] = 'FIK ChatBot - Machine Learning';
        $this->load->view('chatml/chat_interface', $data);
    }

    public function process() {
        header('Content-Type: application/json');
        
        $input = $this->input->post('message');
        $current_category = $this->input->post('category');
        
        if (empty($input)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Pesan tidak boleh kosong'
            ]);
            return;
        }

        try {
            // Process dengan kategori saat ini
            $result = $this->ChatML_model->get_response($input, $current_category);
            
            // Generate message ID untuk feedback
            $message_id = uniqid('msg_', true);
            
            $response = [
                'status' => 'success',
                'category' => $current_category,
                'message' => $result,
                'message_id' => $message_id,
                'is_category_change' => false
            ];
            
            // Save to logs dengan message_id
            $this->ChatML_model->save_log($input, $result, $message_id);
            
        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ];
        }

        echo json_encode($response);
    }

    public function feedback() {
        header('Content-Type: application/json');
        
        $message_id = $this->input->post('message_id');
        $feedback = $this->input->post('feedback');
        
        if (empty($message_id) || empty($feedback)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Data tidak lengkap'
            ]);
            return;
        }

        try {
            $result = $this->ChatML_model->save_feedback($message_id, $feedback);
            
            if ($result) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Terima kasih atas feedback Anda!'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Gagal menyimpan feedback'
                ]);
            }
        } catch (Exception $e) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }
    
    private function get_category_greeting($category) {
        $greetings = [
            'finansial' => 'Baik, saya akan membantu Anda dengan pertanyaan seputar Finansial. Silakan tanyakan tentang biaya kuliah, beasiswa, atau pembayaran.',
            'academic_service' => 'Oke, sekarang saya siap membantu pertanyaan tentang Academic Service. Tanyakan tentang jadwal, nilai, KRS, atau layanan akademik lainnya.',
            'laboratory' => 'Baik, saya akan membantu Anda dengan informasi tentang Laboratory. Silakan tanyakan tentang lab-lab yang tersedia di FIK.'
        ];
        
        return $greetings[$category] ?? 'Kategori berhasil diubah.';
    }
}