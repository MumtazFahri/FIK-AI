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

    public function search_answer($input) {
        $input = strtolower(trim($input));
        
        // Cari di semua kategori knowledge_base
        $this->db->select('keyword, description, tags, topic');
        $this->db->from('knowledge_base');
        $query = $this->db->get();
        
        if ($query->num_rows() == 0) {
            return ['found' => false, 'answer' => ''];
        }
        
        $knowledge_data = $query->result_array();
        
        // Cari kecocokan terbaik
        $best_match = null;
        $highest_score = 0;
        
        foreach ($knowledge_data as $data) {
            $score = 0;
            
            // Cek keyword (weight tinggi)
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
            
            // Similarity check untuk keyword
            $similarity = $this->calculate_similarity($input, strtolower($data['keyword']));
            if ($similarity > 50) {
                $score += ($similarity / 20);
            }
            
            if ($score > $highest_score) {
                $highest_score = $score;
                $best_match = $data;
            }
        }
        
        // Threshold minimum untuk dianggap match
        if ($best_match && $highest_score >= 2) {
            return [
                'found' => true,
                'answer' => $best_match['description']
            ];
        }
        
        return ['found' => false, 'answer' => ''];
    }
    
    public function save_unanswered($question) {
        $data = array(
            'question' => $question,
            'source' => 'laboratory', // Default source
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        );
        
        return $this->db->insert('unanswered_questions', $data);
    }
    
    public function get_unanswered_questions() {
        $this->db->select('*');
        $this->db->from('unanswered_questions');
        $this->db->where('status', 'pending');
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit(20);
        $query = $this->db->get();
        
        return $query->result_array();
    }
    
    public function get_next_unanswered_question() {
        $this->db->select('*');
        $this->db->from('unanswered_questions');
        $this->db->where('status', 'pending');
        $this->db->order_by('created_at', 'ASC');
        $this->db->limit(1);
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            return $query->row_array();
        }
        
        return null;
    }
    
    public function get_question_by_id($id) {
        $this->db->select('*');
        $this->db->from('unanswered_questions');
        $this->db->where('id', $id);
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            return $query->row_array();
        }
        
        return null;
    }
    
    public function save_to_knowledge_base($question, $answer, $topic) {
        // Extract keywords dari pertanyaan (ambil 3-5 kata penting)
        $words = explode(' ', strtolower($question));
        $stopwords = ['apa', 'adalah', 'yang', 'di', 'ke', 'dari', 'untuk', 'dengan', 'pada'];
        $keywords = array_diff($words, $stopwords);
        $keyword = implode(' ', array_slice($keywords, 0, 3));
        
        // Generate tags dari pertanyaan
        $tags = implode(', ', array_slice($keywords, 0, 5));
        
        $data = array(
            'topic' => $topic,
            'keyword' => $keyword,
            'description' => $answer,
            'tags' => $tags,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        return $this->db->insert('knowledge_base', $data);
    }
    
    public function mark_question_answered($question_id) {
        $data = array(
            'status' => 'answered',
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->where('id', $question_id);
        return $this->db->update('unanswered_questions', $data);
    }
    
    private function calculate_similarity($str1, $str2) {
        $str1 = strtolower($str1);
        $str2 = strtolower($str2);
        
        similar_text($str1, $str2, $percent);
        return $percent;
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