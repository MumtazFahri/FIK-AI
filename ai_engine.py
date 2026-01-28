from flask import Flask, request, jsonify
from Sastrawi.Stemmer.StemmerFactory import StemmerFactory
import re
import random
from datetime import datetime

app = Flask(__name__)

factory = StemmerFactory()
stemmer = factory.create_stemmer()

class IntelligentContextExpander:
    def __init__(self):
        # Knowledge base untuk ekspansi konteks
        self.context_knowledge = {
            # Roles & Positions
            'staff': {
                'expansion': 'staff atau karyawan',
                'responsibilities': [
                    'bertanggung jawab dalam operasional sehari-hari',
                    'membantu kelancaran aktivitas',
                    'memberikan dukungan administratif dan teknis'
                ],
                'context': 'Staff ini berperan penting dalam mendukung kegiatan operasional'
            },
            'laboran': {
                'expansion': 'tenaga laboratorium',
                'responsibilities': [
                    'mengelola dan merawat peralatan laboratorium',
                    'membantu mahasiswa dalam kegiatan praktikum',
                    'memastikan ketersediaan dan kelayakan alat praktikum',
                    'memberikan asistensi teknis kepada mahasiswa dan dosen',
                    'menjaga kebersihan dan keamanan laboratorium'
                ],
                'context': 'Laboran memiliki peran vital dalam mendukung pembelajaran praktis mahasiswa',
                'tips': [
                    'Anda dapat menghubungi laboran untuk keperluan praktikum atau peminjaman alat',
                    'Sebaiknya konfirmasi jadwal keberadaan laboran sebelum berkunjung ke lab',
                    'Laboran siap membantu troubleshooting peralatan lab yang bermasalah'
                ]
            },
            'dosen': {
                'expansion': 'tenaga pengajar atau dosen',
                'responsibilities': [
                    'mengajar dan membimbing mahasiswa',
                    'melakukan penelitian di bidang keahliannya',
                    'memberikan konsultasi akademik',
                    'membimbing tugas akhir dan penelitian mahasiswa'
                ],
                'context': 'Dosen berperan sebagai fasilitator pembelajaran dan pembimbing akademik',
                'tips': [
                    'Anda dapat berkonsultasi dengan dosen sesuai jadwal office hours',
                    'Persiapkan pertanyaan atau materi yang ingin didiskusikan sebelum konsultasi',
                    'Dosen dapat dihubungi via email untuk membuat janji konsultasi'
                ]
            },
            'asisten': {
                'expansion': 'asisten laboratorium atau asisten dosen',
                'responsibilities': [
                    'membantu dosen dalam kegiatan perkuliahan',
                    'membimbing praktikum mahasiswa',
                    'menilai laporan dan tugas praktikum',
                    'memberikan tutorial tambahan jika diperlukan'
                ],
                'context': 'Asisten lab biasanya adalah mahasiswa senior atau alumni yang berpengalaman',
                'tips': [
                    'Asisten lab dapat membantu menjelaskan prosedur praktikum dengan lebih detail',
                    'Jangan ragu bertanya kepada asisten jika mengalami kesulitan saat praktikum'
                ]
            },
            'koordinator': {
                'expansion': 'koordinator atau penanggung jawab',
                'responsibilities': [
                    'mengkoordinasikan kegiatan dan program',
                    'mengatur jadwal dan pembagian tugas',
                    'menjadi penghubung antar unit',
                    'memastikan program berjalan sesuai rencana'
                ],
                'context': 'Koordinator berperan dalam memastikan kelancaran operasional unit'
            },
            'ketua': {
                'expansion': 'ketua atau pemimpin',
                'responsibilities': [
                    'memimpin dan mengarahkan organisasi atau unit',
                    'membuat keputusan strategis',
                    'mengawasi pelaksanaan program',
                    'mewakili unit dalam forum resmi'
                ],
                'context': 'Ketua memiliki wewenang tertinggi dalam pengambilan keputusan'
            }
        }
        
        # Entity-specific knowledge (bisa diperluas)
        self.entity_knowledge = {
            'fik': {
                'full_name': 'Fakultas Industri Kreatif',
                'description': 'salah satu fakultas di Telkom University yang fokus pada pendidikan di bidang seni, desain, dan industri kreatif',
                'additional': [
                    'FIK memiliki berbagai program studi unggulan',
                    'Fakultas ini dilengkapi dengan fasilitas modern untuk mendukung kreativitas mahasiswa',
                    'Lulusan FIK banyak berkarir di industri kreatif nasional dan internasional'
                ]
            },
            'laboratorium': {
                'description': 'fasilitas untuk praktikum dan eksperimen',
                'purpose': 'tempat mahasiswa mengaplikasikan teori ke dalam praktik',
                'additional': [
                    'Lab dilengkapi dengan peralatan modern dan up-to-date',
                    'Tersedia jadwal praktikum reguler dan open lab',
                    'Mahasiswa dapat menggunakan fasilitas lab untuk project pribadi dengan izin'
                ]
            },
            'lab': {
                'description': 'ruang praktikum dengan berbagai peralatan khusus',
                'purpose': 'mendukung pembelajaran praktis mahasiswa',
                'additional': [
                    'Setiap lab memiliki fokus dan spesialisasi tersendiri',
                    'Lab dikelola oleh tim laboran profesional'
                ]
            }
        }
        
        # Template untuk struktur jawaban yang lebih rinci
        self.answer_templates = {
            'person_role': [
                "{name} {is_verb} {role} {location} {role_description} {responsibilities} {contact_info} {tips}",
                "{name} {role_expansion} {location} {context} {responsibilities} {additional_info} {tips}",
                "Mengenai {name}, beliau {is_verb} {role} {location} {role_description} {duties} {tips}"
            ],
            'place_info': [
                "{entity} {description} {purpose} {facilities} {tips}",
                "Mengenai {entity}, ini {description} {additional} {access_info}"
            ],
            'general': [
                "{subject} {predicate} {elaboration} {additional_context} {tips}"
            ]
        }
        
        # Connector phrases
        self.connectors = {
            'elaboration': [
                'Lebih detailnya,',
                'Untuk informasi lebih lanjut,',
                'Perlu diketahui bahwa',
                'Yang perlu dipahami,',
                'Sebagai tambahan,'
            ],
            'responsibility': [
                'Tugas dan tanggung jawabnya meliputi',
                'Beliau bertanggung jawab untuk',
                'Peran utamanya adalah',
                'Dalam kesehariannya, beliau',
                'Sebagai {role}, beliau bertugas'
            ],
            'contact': [
                'Anda dapat menghubungi {name}',
                'Untuk keperluan terkait, {name} dapat ditemui',
                '{name} biasanya berada'
            ]
        }
        
    def expand_answer(self, base_answer, question):
        """
        Ekspansi jawaban database menjadi penjelasan yang lebih rinci
        """
        # Parse base answer untuk extract entities
        parsed = self._parse_answer(base_answer, question)
        
        if not parsed:
            return self._simple_expansion(base_answer)
        
        # Deteksi jenis informasi
        answer_type = parsed.get('type', 'general')
        
        # Generate berdasarkan tipe
        if answer_type == 'person_role':
            return self._expand_person_role(parsed, question)
        elif answer_type == 'place_info':
            return self._expand_place_info(parsed, question)
        else:
            return self._expand_general(parsed, base_answer)
    
    def _parse_answer(self, answer, question):
        """
        Parse jawaban untuk ekstrak informasi kunci
        """
        answer_lower = answer.lower()
        question_lower = question.lower()
        
        # Deteksi person + role pattern
        # Pattern: "X adalah/merupakan/yaitu Y"
        person_role_pattern = r'(\w+)\s+(?:adalah|merupakan|yaitu|ialah)\s+(.+?)(?:\.|$)'
        match = re.search(person_role_pattern, answer, re.IGNORECASE)
        
        if match:
            name = match.group(1).strip()
            role_phrase = match.group(2).strip()
            
            # Extract role keywords
            role_keywords = []
            for role in self.context_knowledge.keys():
                if role in role_phrase.lower():
                    role_keywords.append(role)
            
            if role_keywords:
                return {
                    'type': 'person_role',
                    'name': name,
                    'role_phrase': role_phrase,
                    'role_keywords': role_keywords,
                    'original': answer
                }
        
        # Deteksi place/entity info
        for entity in self.entity_knowledge.keys():
            if entity in answer_lower or entity in question_lower:
                return {
                    'type': 'place_info',
                    'entity': entity,
                    'original': answer
                }
        
        return {'type': 'general', 'original': answer}
    
    def _expand_person_role(self, parsed, question):
        """
        Ekspansi informasi tentang person dan role-nya
        """
        name = parsed['name']
        role_phrase = parsed['role_phrase']
        role_keywords = parsed['role_keywords']
        
        # Build expanded answer
        parts = []
        
        # 1. Introduction dengan variasi
        intros = [
            f"{name} merupakan {role_phrase}",
            f"Mengenai {name}, beliau adalah {role_phrase}",
            f"{name} saat ini menjabat sebagai {role_phrase}",
            f"Berdasarkan informasi yang ada, {name} adalah {role_phrase}"
        ]
        parts.append(random.choice(intros))
        
        # 2. Ekspansi role dengan context knowledge
        for role_key in role_keywords:
            if role_key in self.context_knowledge:
                knowledge = self.context_knowledge[role_key]
                
                # Tambah konteks
                if 'context' in knowledge:
                    parts.append(knowledge['context'])
                
                # Tambah responsibilities
                if 'responsibilities' in knowledge and len(knowledge['responsibilities']) > 0:
                    connector = random.choice(self.connectors['responsibility']).format(role=role_phrase)
                    
                    # Pilih 2-3 tanggung jawab
                    num_resp = min(random.randint(2, 3), len(knowledge['responsibilities']))
                    selected_resp = random.sample(knowledge['responsibilities'], num_resp)
                    
                    resp_text = ', '.join(selected_resp[:-1])
                    if len(selected_resp) > 1:
                        resp_text += f", dan {selected_resp[-1]}"
                    else:
                        resp_text = selected_resp[0]
                    
                    parts.append(f"{connector} {resp_text}")
                
                # Tambah tips jika ada
                if 'tips' in knowledge and random.random() > 0.3:  # 70% chance
                    tip = random.choice(knowledge['tips'])
                    parts.append(f"\n\n💡 **Tips**: {tip}")
        
        # 3. Contact/location info
        location_hints = ['di', 'laboratorium', 'lab', 'fakultas', 'kampus', 'gedung']
        has_location = any(hint in role_phrase.lower() for hint in location_hints)
        
        if has_location:
            contact_texts = [
                f"Anda dapat menemui {name} di lokasi tersebut sesuai jadwal yang berlaku",
                f"Untuk keperluan terkait, {name} dapat dihubungi di tempatnya bertugas",
                f"{name} biasanya berada di lokasi kerjanya pada jam operasional"
            ]
            parts.append(random.choice(contact_texts))
        
        # 4. Closing
        closings = [
            "\n\n📞 Jika ada pertanyaan lebih lanjut, jangan ragu untuk bertanya.",
            "\n\n✨ Semoga informasi ini membantu!",
            "\n\n💬 Apakah ada yang ingin Anda tanyakan lebih lanjut?"
        ]
        if random.random() > 0.3:  # 70% chance ada closing
            parts.append(random.choice(closings))
        
        return '. '.join([p for p in parts if not p.startswith('\n')]) + ''.join([p for p in parts if p.startswith('\n')])
    
    def _expand_place_info(self, parsed, question):
        """
        Ekspansi informasi tentang tempat/entitas
        """
        entity = parsed['entity']
        original = parsed['original']
        
        parts = [original]
        
        if entity in self.entity_knowledge:
            knowledge = self.entity_knowledge[entity]
            
            # Tambah purpose
            if 'purpose' in knowledge:
                parts.append(f"Tempat ini berfungsi sebagai {knowledge['purpose']}")
            
            # Tambah additional info
            if 'additional' in knowledge and len(knowledge['additional']) > 0:
                num_add = min(2, len(knowledge['additional']))
                selected = random.sample(knowledge['additional'], num_add)
                parts.extend(selected)
        
        return ' '.join(parts) + '.'
    
    def _expand_general(self, parsed, base_answer):
        """
        Ekspansi umum untuk jawaban yang tidak masuk kategori spesifik
        """
        return self._simple_expansion(base_answer)
    
    def _simple_expansion(self, base_answer):
        """
        Ekspansi sederhana dengan tambahan connector dan closing
        """
        openings = [
            "Berdasarkan informasi yang tersedia, ",
            "Untuk menjawab pertanyaan Anda, ",
            "Berikut penjelasannya: ",
            ""
        ]
        
        closings = [
            "\n\n💬 Jika masih ada yang ingin ditanyakan, silakan tanyakan lebih lanjut.",
            "\n\n✨ Semoga informasi ini bermanfaat!",
            ""
        ]
        
        opening = random.choice(openings)
        closing = random.choice(closings)
        
        return f"{opening}{base_answer}{closing}"

# Initialize
expander = IntelligentContextExpander()

@app.route('/generate', methods=['POST'])
def generate_answer():
    """
    Generate expanded answer dengan context awareness
    """
    try:
        data = request.json
        question = data.get('question', '').strip()
        base_answer = data.get('base_answer', '').strip()
        
        if not question or not base_answer:
            return jsonify({
                'status': 'error',
                'message': 'Question and base_answer required'
            }), 400
        
        # Generate expanded answer
        expanded = expander.expand_answer(base_answer, question)
        
        # Hitung complexity
        word_increase = (len(expanded.split()) - len(base_answer.split())) / len(base_answer.split())
        
        return jsonify({
            'status': 'success',
            'original_answer': base_answer,
            'enhanced_answer': expanded,
            'word_count_original': len(base_answer.split()),
            'word_count_enhanced': len(expanded.split()),
            'expansion_rate': f"{word_increase*100:.1f}%",
            'complexity_level': 'high' if word_increase > 1 else 'medium',
            'timestamp': datetime.now().strftime('%Y-%m-%d %H:%M:%S')
        })
    
    except Exception as e:
        return jsonify({
            'status': 'error',
            'message': str(e)
        }), 500

@app.route('/health', methods=['GET'])
def health():
    return jsonify({
        'status': 'healthy',
        'service': 'Context-Aware Answer Expander',
        'version': '5.0',
        'features': ['Context Expansion', 'Role Analysis', 'Knowledge Integration']
    })

@app.route('/', methods=['GET'])
def index():
    return jsonify({
        'service': 'Intelligent Context-Aware NLG',
        'version': '5.0',
        'description': 'Expands simple answers into detailed explanations'
    })

if __name__ == '__main__':
    print("=" * 80)
    print("🧠 INTELLIGENT CONTEXT-AWARE ANSWER EXPANDER v5.0")
    print("=" * 80)
    print("✨ Capabilities:")
    print("   • Context-Aware Expansion")
    print("   • Role & Responsibility Analysis")
    print("   • Knowledge Base Integration")
    print("   • Dynamic Detail Generation")
    print("=" * 80)
    print("📝 Example:")
    print('   Input:  "Rifky adalah staff Laboran"')
    print('   Output: "Rifky merupakan staff laboratorium di FIK. Sebagai laboran,')
    print('           beliau bertanggung jawab dalam mengelola peralatan lab..."')
    print("=" * 80)
    print("🌐 Server: http://localhost:5000")
    print("=" * 80)
    app.run(host='0.0.0.0', port=5000, debug=True)