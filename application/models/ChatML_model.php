<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ChatML_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        try {
            $this->load->database();
        } catch (Exception $e) {
            log_message('error', 'Database connection failed: ' . $e->getMessage());
            throw $e;
        }
    }

    public function validate_question($input)
    {
        $input_trimmed = trim($input);

        // 1. Cek panjang minimal
        if (strlen($input_trimmed) < 5) {
            return [
                'valid' => false,
                'reason' => 'Pertanyaan terlalu pendek. Silakan berikan pertanyaan yang lebih jelas.'
            ];
        }

        // 2. Cek apakah hanya karakter acak/tidak bermakna
        // Jika lebih dari 50% karakter adalah huruf yang sama atau acak
        $char_count = count_chars($input_trimmed, 1);
        if (!empty($char_count)) {
            $total_chars = strlen($input_trimmed);
            foreach ($char_count as $char => $count) {
                if ($count / $total_chars > 0.5 && ctype_alpha(chr($char))) {
                    return [
                        'valid' => false,
                        'reason' => 'Pertanyaan tidak jelas. Mohon berikan pertanyaan yang lebih spesifik.'
                    ];
                }
            }
        }

        // 3. Cek apakah ada kata bermakna (setelah remove stopwords)
        $stopwords = [
            'apa',
            'adalah',
            'yang',
            'di',
            'ke',
            'dari',
            'untuk',
            'dengan',
            'pada',
            'ada',
            'berapa',
            'dimana',
            'kapan',
            'siapa',
            'siapakah',
            'bagaimana',
            'tentang',
            'mengenai',
            'seputar',
            'terkait',
            'banyak',
            'saja',
            'itu',
            'ini',
            'tersebut',
            'cara',
            'jelaskan',
            'tolong',
            'dong',
            'ya',
            'kah',
            'lah',
            'kan',
            'yah',
            'gimana',
            'atau',
            'apakah',
            'dan'
        ];

        $words = preg_split('/\s+/', strtolower($input_trimmed));
        $words = array_filter($words, function ($word) {
            // Hapus tanda baca
            $word = preg_replace('/[^a-z0-9]/', '', $word);
            return strlen($word) > 0;
        });

        $meaningful_words = array_filter($words, function ($word) use ($stopwords) {
            $word = preg_replace('/[^a-z0-9]/', '', $word);
            return strlen($word) > 2 && !in_array($word, $stopwords);
        });

        if (count($meaningful_words) == 0) {
            return [
                'valid' => false,
                'reason' => 'Pertanyaan tidak mengandung kata kunci yang jelas. Mohon berikan pertanyaan yang lebih spesifik tentang FIK.'
            ];
        }

        // 4. Cek apakah pertanyaan hanya tanda tanya atau karakter khusus
        $clean_text = preg_replace('/[^a-zA-Z0-9\s]/', '', $input_trimmed);
        if (strlen(trim($clean_text)) < 3) {
            return [
                'valid' => false,
                'reason' => 'Pertanyaan tidak valid. Silakan gunakan kata-kata yang jelas.'
            ];
        }

        // Deteksi pengulangan pola 2-3 karakter
        if (preg_match('/(.{2,3})\1{2,}/', strtolower($input_trimmed))) {
            return [
                'valid' => false,
                'reason' => 'Pertanyaan tidak jelas. Mohon berikan pertanyaan yang lebih bermakna.'
            ];
        }

        // 6. Cek apakah hanya angka
        if (ctype_digit(str_replace(' ', '', $input_trimmed))) {
            return [
                'valid' => false,
                'reason' => 'Pertanyaan tidak valid. Silakan gunakan kalimat yang jelas.'
            ];
        }

        return [
            'valid' => true,
            'reason' => ''
        ];
    }

    public function search_answer($input)
    {
        $input = strtolower(trim($input));

        // Cari di semua kategori knowledge_base
        $this->db->select('keyword, description, tags, topic');
        $this->db->from('knowledge_base');
        $query = $this->db->get();

        if ($query->num_rows() == 0) {
            return ['found' => false, 'answer' => ''];
        }

        $knowledge_data = $query->result_array();

        // Extract kata kunci dari input (hapus stopwords)
        $stopwords = [
            'apa',
            'adalah',
            'yang',
            'di',
            'ke',
            'dari',
            'untuk',
            'dengan',
            'pada',
            'ada',
            'berapa',
            'dimana',
            'kapan',
            'siapa',
            'siapakah',
            'bagaimana',
            'tentang',
            'mengenai',
            'seputar',
            'terkait',
            'banyak',
            'saja',
            'itu',
            'ini',
            'tersebut',
            'cara',
            'jelaskan',
            'tolong',
            'dong',
            'ya',
            'kah',
            'lah',
            'kan',
            'yah',
            'gimana',
            'atau',
            'apakah'
        ];

        $input_words = explode(' ', $input);
        $meaningful_words = array_filter($input_words, function ($word) use ($stopwords) {
            return strlen($word) > 2 && !in_array($word, $stopwords);
        });

        // Re-index array
        $meaningful_words = array_values($meaningful_words);

        // CRITICAL: Jika tidak ada kata bermakna, tidak bisa dicari
        if (count($meaningful_words) == 0) {
            return ['found' => false, 'answer' => ''];
        }

        // Cari kecocokan terbaik dengan scoring yang lebih kompleks
        $best_match = null;
        $highest_score = 0;

        foreach ($knowledge_data as $data) {
            $score = 0;
            $keyword_lower = strtolower($data['keyword']);
            $desc_lower = strtolower($data['description']);
            $tags_lower = strtolower($data['tags']);

            // Gabungkan keyword + tags untuk matching
            $all_searchable = $keyword_lower . ' ' . $tags_lower;

            // 1. EXACT MATCH di keyword (score tertinggi)
            if ($keyword_lower === $input) {
                $score += 100;
            }

            // 2. Multi-word matching di keyword dan tags
            $keyword_words = explode(' ', $keyword_lower);
            $all_searchable_words = explode(' ', str_replace(',', ' ', $all_searchable));
            $all_searchable_words = array_map('trim', $all_searchable_words);

            $matched_meaningful_words = 0;
            $matched_words_list = [];

            foreach ($meaningful_words as $word) {
                $found_in_keyword = false;
                $found_in_tags = false;

                // Check di keyword
                foreach ($keyword_words as $kw) {
                    if ($kw === $word || stripos($kw, $word) !== false || stripos($word, $kw) !== false) {
                        $found_in_keyword = true;
                        break;
                    }
                }

                // Check di tags
                if (!$found_in_keyword && !empty($data['tags'])) {
                    $tags = array_map('trim', explode(',', $tags_lower));
                    foreach ($tags as $tag) {
                        if ($tag === $word || stripos($tag, $word) !== false || stripos($word, $tag) !== false) {
                            $found_in_tags = true;
                            break;
                        }
                    }
                }

                if ($found_in_keyword) {
                    $matched_meaningful_words++;
                    $matched_words_list[] = $word;
                    $score += 10; // High score untuk keyword match
                } elseif ($found_in_tags) {
                    $matched_meaningful_words++;
                    $matched_words_list[] = $word;
                    $score += 5; // Medium score untuk tag match
                }
            }

            // *** CRITICAL CHECK: Minimum kata yang harus match ***
            // Jika hanya 1 kata bermakna, harus 100% match
            // Jika 2+ kata bermakna, minimal 50% harus match
            $required_match_count = count($meaningful_words) == 1 ? 1 : ceil(count($meaningful_words) * 0.5);

            if ($matched_meaningful_words < $required_match_count) {
                // Skip entry ini, tidak cukup kata yang match
                continue;
            }

            // 3. Bonus jika banyak kata yang match
            if (count($meaningful_words) > 0) {
                $keyword_match_ratio = $matched_meaningful_words / count($meaningful_words);
                $score += $keyword_match_ratio * 20;

                // Bonus besar jika SEMUA kata match
                if ($matched_meaningful_words == count($meaningful_words)) {
                    $score += 15;
                }
            }

            // 4. Phrase matching (urutan kata)
            if (stripos($keyword_lower, $input) !== false || stripos($input, $keyword_lower) !== false) {
                $score += 15;
            }

            // 5. Similarity scoring untuk keyword
            $similarity = $this->calculate_similarity($input, $keyword_lower);
            if ($similarity > 60) {
                $score += ($similarity / 10);
            }

            // 6. Penalty untuk jawaban yang terlalu generik jika pertanyaan spesifik
            if (count($meaningful_words) > 2 && count($keyword_words) <= 2) {
                $score *= 0.7;
            }

            // Track best match
            if ($score > $highest_score) {
                $highest_score = $score;
                $best_match = $data;
                $best_match['score'] = $score;
                $best_match['matched_words'] = $matched_meaningful_words;
                $best_match['total_meaningful'] = count($meaningful_words);
                $best_match['matched_list'] = $matched_words_list;
            }
        }

        // *** STRICTER THRESHOLD ***
        // Harus ada minimal:
        // - 50% kata bermakna yang match (sudah dicek di loop)
        // - DAN score minimal 15
        if ($best_match && $highest_score >= 15) {
            return [
                'found' => true,
                'answer' => $best_match['description'],
                'confidence' => $highest_score,
                'matched_words' => $best_match['matched_words'],
                'total_words' => $best_match['total_meaningful']
            ];
        }

        return ['found' => false, 'answer' => '', 'confidence' => 0];
    }

    public function save_unanswered($question)
    {
        $data = array(
            'question' => $question,
            'source' => 'laboratory', // Default source
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        );

        return $this->db->insert('unanswered_questions', $data);
    }

    public function get_unanswered_questions()
    {
        $this->db->select('*');
        $this->db->from('unanswered_questions');
        $this->db->where('status', 'pending');
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit(20);
        $query = $this->db->get();

        return $query->result_array();
    }

    public function get_next_unanswered_question()
    {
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

    public function get_question_by_id($id)
    {
        $this->db->select('*');
        $this->db->from('unanswered_questions');
        $this->db->where('id', $id);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row_array();
        }

        return null;
    }

    public function save_to_knowledge_base($question, $answer, $topic)
    {
        // Stopwords Indonesia
        $stopwords = [
            'apa',
            'adalah',
            'yang',
            'di',
            'ke',
            'dari',
            'untuk',
            'dengan',
            'pada',
            'ada',
            'berapa',
            'dimana',
            'kapan',
            'siapa',
            'bagaimana',
            'tentang',
            'mengenai',
            'seputar',
            'terkait',
            'banyak',
            'saja',
            'itu',
            'ini',
            'tersebut',
            'cara',
            'jelaskan',
            'tolong',
            'dong',
            'ya',
            'kah',
            'lah',
            'kan',
            'yah',
            'gimana',
            'atau'
        ];

        // Clean dan extract keywords
        $question_lower = strtolower($question);
        $words = preg_split('/\s+/', $question_lower);

        // Filter stopwords dan kata pendek
        $meaningful_words = array_filter($words, function ($word) use ($stopwords) {
            // Hapus tanda baca
            $word = preg_replace('/[^a-z0-9]/', '', $word);
            return strlen($word) > 2 && !in_array($word, $stopwords);
        });

        // Ambil 3-5 kata paling penting sebagai keyword
        $keyword_array = array_slice($meaningful_words, 0, 5);
        $keyword = implode(' ', $keyword_array);

        // Jika keyword kosong, gunakan pertanyaan asli (dipotong)
        if (empty($keyword)) {
            $keyword = substr($question, 0, 50);
        }

        // Generate tags - semua meaningful words
        $tags = implode(', ', $meaningful_words);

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

    public function mark_question_answered($question_id)
    {
        $data = array(
            'status' => 'answered',
            'updated_at' => date('Y-m-d H:i:s')
        );

        $this->db->where('id', $question_id);
        return $this->db->update('unanswered_questions', $data);
    }

    private function calculate_similarity($str1, $str2)
    {
        $str1 = strtolower($str1);
        $str2 = strtolower($str2);

        similar_text($str1, $str2, $percent);
        return $percent;
    }

    // Simpan log percakapan
    public function save_log($user_request, $ai_response)
    {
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
    public function save_feedback($message_id, $feedback)
    {
        $data = array(
            'feedback' => $feedback
        );

        $this->db->where('id', $message_id);
        return $this->db->update('_logs', $data);
    }
    public function enhance_answer_with_ai($question, $base_answer)
    {
        $api_url = 'http://localhost:5000/generate';
        
        $payload = array(
            'question' => $question,
            'base_answer' => $base_answer,
            'context' => array(
                'timestamp' => date('Y-m-d H:i:s'),
                'source' => 'fik_chatbot'
            )
        );
        
        // Initialize cURL
        $ch = curl_init($api_url);
        
        // Set cURL options
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Content-Length: ' . strlen(json_encode($payload))
        ));
        curl_setopt($ch, CURLOPT_TIMEOUT, 15); // 15 detik timeout
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5); // 5 detik untuk koneksi
        
        // Execute request
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_error = curl_error($ch);
        curl_close($ch);
        
        // Log untuk debugging
        log_message('debug', "AI Engine Response Code: {$http_code}");
        
        // Check response
        if ($http_code == 200 && $response) {
            $result = json_decode($response, true);
            
            if ($result && isset($result['status']) && $result['status'] == 'success') {
                log_message('debug', "AI Enhancement Success");
                return array(
                    'success' => true,
                    'answer' => $result['enhanced_answer'],
                    'complexity' => $result['complexity_level'] ?? 'medium',
                    'keywords' => $result['keywords'] ?? array()
                );
            }
        }
        
        // Fallback jika AI engine gagal
        log_message('error', "AI Engine Failed: HTTP {$http_code} - {$curl_error}");
        
        return array(
            'success' => false,
            'answer' => $base_answer, // Fallback ke jawaban original
            'complexity' => 'basic',
            'error' => $curl_error ?: 'AI Engine not responding'
        );
    }

    /**
     * Check apakah AI Engine sedang aktif
     */
    public function check_ai_engine_health()
    {
        $health_url = 'http://localhost:5000/health';
        
        $ch = curl_init($health_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 3);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        return $http_code == 200;
    }
}
