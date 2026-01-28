<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ChatML extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('ChatML_model');
        $this->load->helper('url');
        $this->load->library('python_server'); 
        $this->python_server->ensure_running();
    }

    public function index() {
        $data['title'] = 'FIK ChatBot - Machine Learning';
        $data['python_status'] = $this->python_server->get_status();
        $this->load->view('chatml/chat_interface', $data);
    }
    public function python_control($action = 'status') {
        header('Content-Type: application/json');
        
        switch($action) {
            case 'start':
                $result = $this->python_server->start();
                echo json_encode([
                    'status' => $result ? 'success' : 'error',
                    'message' => $result ? 'Server started' : 'Failed to start server',
                    'server_status' => $this->python_server->get_status()
                ]);
                break;
                
            case 'stop':
                $result = $this->python_server->stop();
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Server stopped',
                    'server_status' => $this->python_server->get_status()
                ]);
                break;
                
            case 'restart':
                $result = $this->python_server->restart();
                echo json_encode([
                    'status' => $result ? 'success' : 'error',
                    'message' => $result ? 'Server restarted' : 'Failed to restart',
                    'server_status' => $this->python_server->get_status()
                ]);
                break;
                
            case 'status':
            default:
                echo json_encode([
                    'status' => 'success',
                    'server_status' => $this->python_server->get_status()
                ]);
                break;
        }
    }

    public function process() {
        header('Content-Type: application/json');
        
        $input = $this->input->post('message');
        $mode = $this->input->post('mode');
        
        if (empty($input)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Pesan tidak boleh kosong'
            ]);
            return;
        }

        try {
            if ($mode === 'general') {
                // 1. Validasi pertanyaan
                $validation = $this->ChatML_model->validate_question($input);
                
                if (!$validation['valid']) {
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
                
                // 2. Cari jawaban di database
                $result = $this->ChatML_model->search_answer($input);
                
                if ($result['found']) {
                    // ✨ POIN PENTING: Generate jawaban baru dengan AI
                    $ai_result = $this->ChatML_model->enhance_answer_with_ai(
                        $input, 
                        $result['answer']
                    );
                    
                    // Gunakan enhanced answer jika berhasil, atau fallback ke original
                    $final_answer = $ai_result['success'] 
                        ? $ai_result['answer'] 
                        : $result['answer'];
                    
                    // Simpan log dengan jawaban yang sudah di-enhance
                    $message_id = $this->ChatML_model->save_log($input, $final_answer);
                    
                    echo json_encode([
                        'status' => 'success',
                        'message' => $final_answer,
                        'message_id' => $message_id,
                        'found' => true,
                        'ai_enhanced' => $ai_result['success'],
                        'complexity' => $ai_result['complexity'] ?? 'basic',
                        'original_answer' => $result['answer'], // Untuk debugging
                        'ai_engine_status' => $ai_result['success'] ? 'active' : 'fallback'
                    ]);
                } else {
                    // Jawaban tidak ditemukan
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
            log_message('error', 'ChatML Process Error: ' . $e->getMessage());
            echo json_encode([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * Endpoint untuk check status AI Engine
     */
    public function ai_status() {
        header('Content-Type: application/json');
        
        $is_healthy = $this->ChatML_model->check_ai_engine_health();
        
        echo json_encode([
            'status' => $is_healthy ? 'online' : 'offline',
            'message' => $is_healthy 
                ? 'AI Engine is running and healthy' 
                : 'AI Engine is not responding',
            'timestamp' => date('Y-m-d H:i:s')
        ]);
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