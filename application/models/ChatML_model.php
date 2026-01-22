<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ChatML_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        try {
            $this->load->database();
        } catch (Exception $e) {
            log_message('error', 'Database connection failed: ' . $e->getMessage());
            throw $e;
        }
    }

    public function get_response($input, $category = 'hr_and_finance') {
        $input = strtolower(trim($input));
        
        // Cari di database knowledge_base berdasarkan kategori
        $this->db->select('keyword, description, tags');
        $this->db->from('knowledge_base');
        $this->db->where('topic', $category);
        $query = $this->db->get();
        
        if ($query->num_rows() == 0) {
            return "Maaf, belum ada data untuk kategori ini.";
        }
        
        $knowledge_data = $query->result_array();
        
        // Cari kecocokan terbaik
        $best_match = null;
        $highest_score = 0;
        
        foreach ($knowledge_data as $data) {
            $score = 0;
            
            // Cek keyword
            if (stripos($input, strtolower($data['keyword'])) !== false) {
                $score += 5;
            }
            
            // Cek tags
            if (!empty($data['tags'])) {
                $tags = explode(',', strtolower($data['tags']));
                foreach ($tags as $tag) {
                    $tag = trim($tag);
                    if (stripos($input, $tag) !== false) {
                        $score += 2;
                    }
                }
            }
            
            // Cek kata-kata dalam deskripsi
            $desc_words = explode(' ', strtolower($data['description']));
            $input_words = explode(' ', $input);
            
            foreach ($input_words as $word) {
                if (strlen($word) > 3 && in_array($word, $desc_words)) {
                    $score += 0.5;
                }
            }
            
            if ($score > $highest_score) {
                $highest_score = $score;
                $best_match = $data;
            }
        }
        
        // Jika ada kecocokan yang cukup baik
        if ($best_match && $highest_score >= 2) {
            return $best_match['description'];
        }
        
        // Jika tidak ada kecocokan, simpan ke unanswered_questions
        $this->save_unanswered_question($input, $category);
        
        return "Maaf, saya belum memiliki informasi tentang '$input'. Pertanyaan Anda telah disimpan dan akan dijawab oleh tim kami.";
    }
    
    private function save_unanswered_question($question, $source) {
        $data = array(
            'question' => $question,
            'source' => $source,
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->insert('unanswered_questions', $data);
    }
    
    // Fungsi untuk mencari berdasarkan similarity (optional - untuk pengembangan)
    private function calculate_similarity($str1, $str2) {
        $str1 = strtolower($str1);
        $str2 = strtolower($str2);
        
        similar_text($str1, $str2, $percent);
        return $percent;
    }
    
    // Fungsi untuk mendapatkan semua data knowledge berdasarkan kategori
    public function get_all_knowledge($category) {
        $this->db->select('*');
        $this->db->from('knowledge_base');
        $this->db->where('topic', $category);
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get();
        
        return $query->result_array();
    }
    
    // Simpan log percakapan
    public function save_log($user_request, $ai_response) {
        $data = array(
            'user_request' => $user_request,
            'ai_response' => $ai_response,
            'feedback' => 'Ignored',
            'createdAt' => date('Y-m-d H:i:s')
        );
        
        $this->db->insert('_logs', $data);
        
        // Return inserted ID untuk feedback
        return $this->db->insert_id();
    }
    
    // Simpan feedback
    public function save_feedback($message_id, $feedback) {
        $data = array(
            'feedback' => $feedback
        );
        
        $this->db->where('id', $message_id);
        return $this->db->update('_logs', $data);
    }
}