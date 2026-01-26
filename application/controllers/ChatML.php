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
        $mode = $this->input->post('mode'); // 'general' or 'unanswered'
        
        if (empty($input)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Pesan tidak boleh kosong'
            ]);
            return;
        }

        try {
            if ($mode === 'general') {
                // Validasi pertanyaan terlebih dahulu
                $validation = $this->ChatML_model->validate_question($input);
                
                if (!$validation['valid']) {
                    // Pertanyaan tidak valid, tolak tanpa simpan ke database
                    $message_id = $this->ChatML_model->save_log($input, $validation['reason']);
                    
                    echo json_encode([
                        'status' => 'success',
                        'message' => $validation['reason'],
                        'message_id' => $message_id,
                        'found' => false,
                        'invalid' => true
                    ]);
                    return;
                }
                
                // Cari jawaban di database
                $result = $this->ChatML_model->search_answer($input);
                
                if ($result['found']) {
                    // Jawaban ditemukan di knowledge_base
                    $message_id = $this->ChatML_model->save_log($input, $result['answer']);
                    
                    echo json_encode([
                        'status' => 'success',
                        'message' => $result['answer'],
                        'message_id' => $message_id,
                        'found' => true
                    ]);
                } else {
                    // Jawaban tidak ditemukan, simpan ke unanswered_questions
                    $this->ChatML_model->save_unanswered($input);
                    
                    $default_message = "Maaf, saya belum memiliki informasi tentang pertanyaan Anda. Pertanyaan Anda telah disimpan dan akan dijawab oleh tim kami segera. Terima kasih!";
                    $message_id = $this->ChatML_model->save_log($input, $default_message);
                    
                    echo json_encode([
                        'status' => 'success',
                        'message' => $default_message,
                        'message_id' => $message_id,
                        'found' => false
                    ]);
                }
            }
            
        } catch (Exception $e) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }
    
    public function get_unanswered() {
        header('Content-Type: application/json');
        
        try {
            $questions = $this->ChatML_model->get_unanswered_questions();
            
            echo json_encode([
                'status' => 'success',
                'questions' => $questions
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }
    
    public function get_next_unanswered() {
        header('Content-Type: application/json');
        
        try {
            $question = $this->ChatML_model->get_next_unanswered_question();
            
            if ($question) {
                echo json_encode([
                    'status' => 'success',
                    'question' => $question
                ]);
            } else {
                echo json_encode([
                    'status' => 'success',
                    'question' => null,
                    'message' => 'Tidak ada pertanyaan yang belum dijawab'
                ]);
            }
        } catch (Exception $e) {
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }
    
    public function answer_question() {
        header('Content-Type: application/json');
        
        $question_id = $this->input->post('question_id');
        $answer = $this->input->post('answer');
        
        if (empty($question_id) || empty($answer)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Data tidak lengkap'
            ]);
            return;
        }
        
        try {
            // Get question details
            $question = $this->ChatML_model->get_question_by_id($question_id);
            
            if (!$question) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Pertanyaan tidak ditemukan'
                ]);
                return;
            }
            
            // Save to knowledge_base
            $saved = $this->ChatML_model->save_to_knowledge_base(
                $question['question'],
                $answer,
                $question['source']
            );
            
            if ($saved) {
                // Update status di unanswered_questions
                $this->ChatML_model->mark_question_answered($question_id);
                
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Jawaban berhasil disimpan'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Gagal menyimpan jawaban'
                ]);
            }
        } catch (Exception $e) {
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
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