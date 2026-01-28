<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('<?php echo base_url('assets/images/telkom-bg.jpg'); ?>') center/cover no-repeat fixed;
            height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(8px);
        }

        .container {
            position: relative;
            z-index: 1;
            width: 100%;
            height: 100vh;
            display: flex;
            flex-direction: column;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* ==================== HEADER ==================== */
        .header {
            text-align: center;
            padding: 15px 20px;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 140, 66, 0.2);
            box-shadow: 0 3px 20px rgba(0, 0, 0, 0.2), 0 0 0 1px rgba(255, 255, 255, 0.08);
            z-index: 10;
            position: relative;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, rgba(255, 140, 66, 0.3) 20%, rgba(255, 140, 66, 0.5) 50%, rgba(255, 140, 66, 0.3) 80%, transparent 100%);
        }

        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            position: relative;
        }

        .ai-icon {
            font-size: 20px;
            color: #ff8c42;
            filter: drop-shadow(0 0 6px rgba(255, 140, 66, 0.4));
            animation: pulseGlow 2s ease-in-out infinite;
        }

        @keyframes pulseGlow {
            0%, 100% { opacity: 0.9; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.1); }
        }

        .logo {
            background: linear-gradient(135deg, rgba(255, 140, 66, 0.95) 0%, rgba(255, 179, 71, 0.95) 50%, rgba(255, 140, 66, 0.95) 100%);
            color: white;
            padding: 10px 25px;
            border-radius: 40px;
            display: inline-block;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 1px;
            box-shadow: 0 5px 15px rgba(255, 140, 66, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.2), inset 0 -1px 0 rgba(0, 0, 0, 0.1);
            border: 1.5px solid rgba(255, 255, 255, 0.3);
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3), 0 0 10px rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            position: relative;
            transition: all 0.3s ease;
        }

        .logo span {
            font-weight: 300;
            font-size: 0.8em;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .ml-tagline {
            color: rgba(255, 255, 255, 0.85);
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-top: 6px;
            padding: 3px 10px;
            background: rgba(255, 140, 66, 0.12);
            border-radius: 12px;
            border: 1px solid rgba(255, 140, 66, 0.2);
            backdrop-filter: blur(8px);
            display: inline-block;
        }

        /* Mode Toggle */
        .mode-toggle {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 15px;
        }

        .mode-btn {
            padding: 8px 20px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: rgba(255, 255, 255, 0.7);
            border-radius: 20px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.3s;
            backdrop-filter: blur(10px);
        }

        .mode-btn:hover {
            background: rgba(255, 255, 255, 0.15);
            color: white;
        }

        .mode-btn.active {
            background: linear-gradient(135deg, rgba(255, 140, 66, 0.9), rgba(255, 179, 71, 0.9));
            border-color: rgba(255, 255, 255, 0.3);
            color: white;
            box-shadow: 0 4px 12px rgba(255, 140, 66, 0.3);
        }

        /* ==================== CHAT AREA ==================== */
        .chat-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            padding: 0 20px;
            overflow: hidden;
        }

        .messages-container {
            flex: 1;
            overflow-y: auto;
            padding: 20px 0;
            margin-bottom: 15px;
            display: flex;
            flex-direction: column;
        }

        .messages-container::-webkit-scrollbar {
            width: 6px;
        }

        .messages-container::-webkit-scrollbar-track {
            background: rgba(255, 140, 66, 0.08);
            border-radius: 10px;
        }

        .messages-container::-webkit-scrollbar-thumb {
            background: rgba(255, 140, 66, 0.3);
            border-radius: 10px;
        }

        .message-wrapper {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
            animation: slideIn 0.4s cubic-bezier(0.18, 0.89, 0.32, 1.28);
            max-width: 85%;
        }

        .message-wrapper.user {
            align-self: flex-end;
            flex-direction: row-reverse;
        }

        .message-wrapper.bot {
            align-self: flex-start;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Animasi Berpikir */
        .thinking-wrapper {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
            align-self: flex-start;
            opacity: 0;
            animation: thinkingAppear 0.5s forwards;
        }

        @keyframes thinkingAppear {
            to { opacity: 1; }
        }

        .thinking-bubble {
            padding: 14px 18px;
            background: white;
            color: #222;
            border: 2px solid #ff8c42;
            border-radius: 20px;
            font-size: 14px;
            box-shadow: 3px 3px 0 rgba(0, 0, 0, 0.1);
            position: relative;
            margin-left: 10px;
        }

        .thinking-bubble::before {
            content: '';
            position: absolute;
            left: -10px;
            top: 15px;
            border-top: 10px solid transparent;
            border-bottom: 10px solid transparent;
            border-right: 10px solid #ff8c42;
        }

        .thinking-bubble::after {
            content: '';
            position: absolute;
            left: -7px;
            top: 15px;
            border-top: 10px solid transparent;
            border-bottom: 10px solid transparent;
            border-right: 10px solid white;
        }

        .thinking-dots {
            display: flex;
            gap: 6px;
            align-items: center;
            height: 24px;
        }

        .thinking-dots span {
            display: inline-block;
            width: 8px;
            height: 8px;
            background: #ff8c42;
            border-radius: 50%;
            animation: thinkingPulse 1.5s infinite ease-in-out;
        }

        .thinking-dots span:nth-child(1) { animation-delay: 0s; }
        .thinking-dots span:nth-child(2) { animation-delay: 0.2s; }
        .thinking-dots span:nth-child(3) { animation-delay: 0.4s; }

        @keyframes thinkingPulse {
            0%, 100% { 
                transform: scale(1);
                opacity: 0.6;
            }
            50% { 
                transform: scale(1.3);
                opacity: 1;
            }
        }

        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
            border: 1.5px solid rgba(255, 255, 255, 0.8);
            background: rgba(255, 255, 255, 0.95);
        }

        .message-wrapper.user .avatar {
            background: linear-gradient(135deg, rgba(255, 140, 66, 0.95), rgba(255, 179, 71, 0.95));
        }

        .message-wrapper.bot .avatar {
            background: linear-gradient(135deg, rgba(75, 75, 75, 0.95), rgba(50, 50, 50, 0.95));
        }

        .avatar i {
            font-size: 20px;
            color: white;
        }

        .message-content-wrapper {
            max-width: calc(100% - 55px);
            display: flex;
            flex-direction: column;
        }

        .message-bubble {
            padding: 14px 18px;
            word-wrap: break-word;
            line-height: 1.4;
            position: relative;
            border-radius: 20px;
            font-size: 14px;
            box-shadow: 3px 3px 0 rgba(0, 0, 0, 0.1);
        }

        .message-wrapper.bot .message-bubble {
            background: white;
            color: #222;
            border: 2px solid #ff8c42;
            margin-left: 10px;
        }

        .message-wrapper.bot .message-bubble::before {
            content: '';
            position: absolute;
            left: -10px;
            top: 15px;
            border-top: 10px solid transparent;
            border-bottom: 10px solid transparent;
            border-right: 10px solid #ff8c42;
        }

        .message-wrapper.bot .message-bubble::after {
            content: '';
            position: absolute;
            left: -7px;
            top: 15px;
            border-top: 10px solid transparent;
            border-bottom: 10px solid transparent;
            border-right: 10px solid white;
        }

        .message-wrapper.user .message-bubble {
            background: linear-gradient(135deg, rgba(255, 140, 66, 0.95), rgba(255, 179, 71, 0.95));
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.8);
            margin-right: 10px;
        }

        .message-wrapper.user .message-bubble::before {
            content: '';
            position: absolute;
            right: -10px;
            top: 15px;
            border-top: 10px solid transparent;
            border-bottom: 10px transparent;
            border-left: 10px solid rgba(255, 255, 255, 0.8);
        }

        .message-wrapper.user .message-bubble::after {
            content: '';
            position: absolute;
            right: -7px;
            top: 15px;
            border-top: 10px solid transparent;
            border-bottom: 10px solid transparent;
            border-left: 10px solid #ff8c42;
        }

        .feedback-container {
            margin-top: 12px;
            background: white;
            padding: 16px 18px;
            border-radius: 14px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            border: 2px solid #ff8c42;
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(4px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .feedback-question {
            font-size: 14px;
            color: #333;
            margin-bottom: 12px;
            font-weight: 600;
        }

        .feedback-buttons {
            display: flex;
            gap: 10px;
        }

        .feedback-btn {
            flex: 1;
            background: linear-gradient(135deg, rgba(255, 140, 66, 0.9), rgba(255, 179, 71, 0.9));
            border: 2px solid #ff8c42;
            padding: 10px 16px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 13px;
            transition: all 0.3s;
            font-weight: 600;
            color: white;
        }

        .feedback-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 8px rgba(255, 140, 66, 0.25);
        }

        .feedback-message {
            font-size: 13px;
            text-align: center;
            padding: 10px 0;
            font-weight: 500;
        }

        .feedback-message.success {
            color: #28a745;
            font-weight: 600;
        }

        .feedback-message.error {
            color: #dc3545;
            font-weight: 600;
        }

        /* ==================== INPUT AREA ==================== */
        .input-area {
            background: rgba(0, 0, 0, 0.25);
            padding: 20px 25px;
            border-radius: 20px;
            margin: 0 0 15px 0;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
        }

        .greeting-text {
            font-size: 15px;
            color: white;
            margin-bottom: 16px;
            text-align: center;
            font-weight: 600;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        .input-wrapper {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .voice-button {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, rgba(255, 140, 66, 0.9), rgba(255, 179, 71, 0.9));
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(255, 140, 66, 0.3);
            position: relative;
            overflow: hidden;
        }

        .voice-button:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 16px rgba(255, 140, 66, 0.4);
        }

        .voice-button.recording {
            animation: pulse 1.5s infinite;
            background: linear-gradient(135deg, #e74c3c, #c0392b);
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 4px 12px rgba(231, 76, 60, 0.4);
            }
            50% {
                transform: scale(1.1);
                box-shadow: 0 8px 20px rgba(231, 76, 60, 0.6);
            }
        }

        .voice-button i {
            font-size: 20px;
            color: white;
        }

        .voice-wave {
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.5);
            animation: wave 1.5s infinite;
            display: none;
        }

        .voice-button.recording .voice-wave {
            display: block;
        }

        @keyframes wave {
            0% {
                transform: scale(1);
                opacity: 1;
            }
            100% {
                transform: scale(1.8);
                opacity: 0;
            }
        }

        .voice-status {
            position: absolute;
            bottom: -30px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 11px;
            white-space: nowrap;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .voice-button.recording .voice-status {
            opacity: 1;
        }

        .chat-input {
            flex: 1;
            padding: 14px 20px;
            border: 1.5px solid rgba(255, 255, 255, 0.3);
            border-radius: 40px;
            font-size: 14px;
            outline: none;
            background: rgba(255, 255, 255, 0.12);
            color: white;
            backdrop-filter: blur(8px);
            transition: all 0.3s;
        }

        .chat-input:focus {
            border-color: white;
            background: rgba(255, 255, 255, 0.18);
        }

        .chat-input.listening {
            border-color: #e74c3c;
            background: rgba(231, 76, 60, 0.15);
            animation: glow 1.5s infinite;
        }

        @keyframes glow {
            0%, 100% {
                box-shadow: 0 0 5px rgba(231, 76, 60, 0.3);
            }
            50% {
                box-shadow: 0 0 20px rgba(231, 76, 60, 0.6);
            }
        }

        .chat-input::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .send-button {
            padding: 14px 25px;
            background: linear-gradient(135deg, rgba(255, 140, 66, 0.9), rgba(255, 179, 71, 0.9));
            color: white;
            border: none;
            border-radius: 40px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(255, 140, 66, 0.3);
        }

        .send-button:hover {
            transform: translateY(-1px);
        }

        .typing-indicator {
            display: flex;
            gap: 4px;
            padding: 10px 16px;
            align-items: center;
        }

        .typing-indicator span {
            height: 8px;
            width: 8px;
            background: #ff8c42;
            border-radius: 50%;
            animation: typing 1.4s infinite;
        }

        .typing-indicator span:nth-child(2) { animation-delay: 0.2s; }
        .typing-indicator span:nth-child(3) { animation-delay: 0.4s; }

        @keyframes typing {
            0%, 60%, 100% { transform: translateY(0); }
            30% { transform: translateY(-5px); }
        }

        .info-text {
            text-align: center;
            color: rgba(255, 255, 255, 0.8);
            font-size: 11px;
            margin-top: 12px;
            font-weight: 500;
        }
        .python-status-indicator {
    position: fixed;
    top: 10px;
    right: 10px;
    background: rgba(0, 0, 0, 0.7);
    color: white;
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
    z-index: 1000;
    backdrop-filter: blur(10px);
}

.python-status-indicator.online i {
    color: #28a745;
    animation: pulse-green 2s infinite;
}

.python-status-indicator.offline i {
    color: #dc3545;
}

@keyframes pulse-green {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo-container">
                <div class="ai-icon">
                    <i class="fas fa-brain"></i>
                </div>
                <div class="logo">AI<span>Assistant</span></div>
            </div>
            <div class="ml-tagline">ML Powered</div>
            <div class="python-status-indicator" id="pythonStatus">
    <i class="fas fa-circle"></i>
    <span>AI Engine: Checking...</span>
</div>
            <div class="mode-toggle">
                <button class="mode-btn active" data-mode="general" id="btnGeneral">
                    <i class="fas fa-comments"></i> Hal Umum FIK
                </button>
                <button class="mode-btn" data-mode="unanswered" id="btnUnanswered">
                    <i class="fas fa-question-circle"></i> Pertanyaan Belum Dijawab
                </button>
            </div>
        </div>

        <div class="chat-area">
            <div class="messages-container" id="messagesContainer"></div>

            <div class="input-area">
                <div class="greeting-text" id="greetingText">Tanyakan apa saja mengenai FIK!</div>
                
                <div class="input-wrapper">
                    <button class="voice-button" id="voiceButton" title="Klik untuk merekam suara">
                        <i class="fas fa-microphone"></i>
                        <div class="voice-wave"></div>
                        <div class="voice-wave" style="animation-delay: 0.3s;"></div>
                        <div class="voice-status">Merekam...</div>
                    </button>
                    <input type="text" class="chat-input" id="userInput" placeholder="Ketik pertanyaan Anda di sini..." autocomplete="off">
                    <button class="send-button" id="sendButton">
                        <i class="fas fa-paper-plane"></i> Kirim
                    </button>
                </div>

                <div class="info-text">
                    <i class="fas fa-brain"></i> Powered by Machine Learning
                    <span style="margin: 0 8px;">•</span>
                    <i class="fas fa-microphone"></i> Voice Input Available
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentMode = 'general';
        let chatHistory = {
            'general': [],
            'unanswered': []
        };
        
        const messagesContainer = document.getElementById('messagesContainer');
        const userInput = document.getElementById('userInput');
        const sendButton = document.getElementById('sendButton');
        const greetingText = document.getElementById('greetingText');
        const btnGeneral = document.getElementById('btnGeneral');
        const btnUnanswered = document.getElementById('btnUnanswered');
        const voiceButton = document.getElementById('voiceButton');

        // Voice Recognition Setup
        let recognition = null;
        let isRecording = false;

        // Dictionary untuk auto-correct kata yang sering salah
        const wordCorrections = {
            // FIK variations
            'fik': 'FIK',
            'fiq': 'FIK',
            'vic': 'FIK',
            'viq': 'FIK',
            'vik': 'FIK',
            'fic': 'FIK',
            'fik.': 'FIK',
            'fiqh': 'FIK',
            
            // Greetings variations
            'hai': 'hai',
            'hi': 'hi',
            'hal': 'halo',
            'hallo': 'halo',
            'hell': 'hello',
            'hay': 'hai',
            'hei': 'hai',
            'hae': 'hai',
            'alo': 'halo',
            'ehlo': 'hello',
            
            // Common abbreviations
            'telkom': 'Telkom',
            'telkom university': 'Telkom University',
            
            // Lab variations
            'laboratorium': 'laboratorium',
            'lab': 'lab',
        };

        function correctSpeechText(text) {
            let corrected = text.toLowerCase().trim();
            
            // Cek apakah ini sapaan umum
            const greetings = ['hai', 'hi', 'halo', 'hello', 'hallo', 'helo', 'p', 'assalamualaikum'];
            if (greetings.includes(corrected)) {
                return corrected; // Return as is for greeting detection
            }
            
            // Auto-correct each word
            Object.keys(wordCorrections).forEach(wrong => {
                const pattern = new RegExp('\\b' + wrong + '\\b', 'gi');
                corrected = corrected.replace(pattern, wordCorrections[wrong]);
            });
            
            return corrected;
        }

        // Check browser support for Speech Recognition
        if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
            const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
            recognition = new SpeechRecognition();
            recognition.lang = 'id-ID'; // Bahasa Indonesia
            recognition.continuous = false;
            recognition.interimResults = false;
            recognition.maxAlternatives = 5; // Get multiple alternatives for better accuracy

            recognition.onstart = function() {
                isRecording = true;
                voiceButton.classList.add('recording');
                voiceButton.querySelector('i').className = 'fas fa-stop';
                userInput.placeholder = '🎤 Mendengarkan...';
                userInput.classList.add('listening');
            };

            recognition.onresult = function(event) {
                // Get all alternatives if available
                const result = event.results[0];
                let bestTranscript = result[0].transcript;
                let bestConfidence = result[0].confidence;
                
                // Check alternatives for better match
                for (let i = 0; i < result.length; i++) {
                    const alt = result[i];
                    console.log(`Alternative ${i}: "${alt.transcript}" (${alt.confidence})`);
                    
                    // Prefer transcript that contains common keywords or greetings
                    const lowerAlt = alt.transcript.toLowerCase();
                    if (lowerAlt.includes('fik') || 
                        lowerAlt.includes('fiq') ||
                        lowerAlt.includes('vic') ||
                        lowerAlt.includes('hai') ||
                        lowerAlt.includes('hi') ||
                        lowerAlt.includes('halo')) {
                        bestTranscript = alt.transcript;
                        bestConfidence = alt.confidence;
                        break;
                    }
                }
                
                // Apply auto-correction
                const correctedText = correctSpeechText(bestTranscript);
                
                userInput.value = correctedText;
                userInput.classList.remove('listening');
                
                // Show what was heard vs corrected
                console.log('Original:', bestTranscript, `(${Math.round(bestConfidence * 100)}%)`);
                console.log('Corrected:', correctedText);
                
                // Auto send message after speech recognition
                setTimeout(() => {
                    sendMessage();
                }, 500);
            };

            recognition.onerror = function(event) {
                console.error('Speech recognition error:', event.error);
                userInput.classList.remove('listening');
                
                let errorMsg = 'Terjadi kesalahan saat merekam suara.';
                
                if (event.error === 'not-allowed') {
                    errorMsg = 'Akses microphone ditolak. Silakan izinkan akses microphone di browser Anda.';
                } else if (event.error === 'no-speech') {
                    errorMsg = 'Tidak ada suara terdeteksi. Silakan coba lagi.';
                } else if (event.error === 'network') {
                    errorMsg = 'Koneksi internet diperlukan untuk fitur voice.';
                }
                
                // Show error in chat
                addMessageToHistory('bot', '❌ ' + errorMsg, null, null, false);
                addMessageToDOM('❌ ' + errorMsg, 'bot', null, null, false);
                
                stopRecording();
            };

            recognition.onend = function() {
                stopRecording();
            };
        } else {
            // Browser tidak support Speech Recognition
            voiceButton.style.display = 'none';
            console.warn('Browser tidak mendukung Speech Recognition');
        }

        function startRecording() {
            if (recognition && !isRecording) {
                try {
                    recognition.start();
                } catch (e) {
                    console.error('Error starting recognition:', e);
                }
            }
        }

        function stopRecording() {
            isRecording = false;
            voiceButton.classList.remove('recording');
            voiceButton.querySelector('i').className = 'fas fa-microphone';
            userInput.placeholder = 'Ketik pertanyaan Anda di sini...';
            userInput.classList.remove('listening');
            
            if (recognition) {
                try {
                    recognition.stop();
                } catch (e) {
                    // Ignore error if already stopped
                }
            }
        }

        voiceButton.addEventListener('click', function() {
            if (currentMode !== 'general') {
                alert('Fitur voice note hanya tersedia di mode "Hal Umum FIK"');
                return;
            }

            if (isRecording) {
                stopRecording();
            } else {
                startRecording();
            }
        });

        const greetings = {
            'general': 'Halo! Saya siap membantu menjawab pertanyaan tentang FIK. Silakan tanyakan apa saja!',
            'unanswered': 'Berikut adalah pertanyaan yang belum terjawab. Silakan jawab untuk membantu pengguna lain.'
        };

        // Initialize
        addMessageToHistory('bot', greetings['general'], null, null, false);
        renderMessages();

        // Mode Toggle
        btnGeneral.addEventListener('click', () => switchMode('general'));
        btnUnanswered.addEventListener('click', () => switchMode('unanswered'));

        function switchMode(mode) {
            currentMode = mode;
            
            // Update button active state
            document.querySelectorAll('.mode-btn').forEach(btn => btn.classList.remove('active'));
            if (mode === 'general') {
                btnGeneral.classList.add('active');
                greetingText.textContent = 'Tanyakan apa saja mengenai FIK!';
                userInput.placeholder = 'Ketik pertanyaan Anda di sini...';
                userInput.disabled = false;
                voiceButton.style.display = 'flex';
            } else {
                btnUnanswered.classList.add('active');
                greetingText.textContent = 'Review dan jawab pertanyaan yang belum dijawab';
                userInput.placeholder = 'Ketik jawaban untuk pertanyaan di atas...';
                userInput.disabled = false;
                voiceButton.style.display = 'none';
                
                // Load first unanswered question
                chatHistory['unanswered'] = [];
                addMessageToHistory('bot', 'Memuat pertanyaan yang belum dijawab...', null, null, false);
                renderMessages();
                loadNextUnansweredQuestion();
            }
            
            renderMessages();
        }

        function addMessageToHistory(type, message, messageId = null, feedback = null, showFeedback = true) {
            chatHistory[currentMode].push({
                type: type,
                message: message,
                id: messageId,
                feedback: feedback,
                showFeedback: showFeedback
            });
        }

        function renderMessages() {
            messagesContainer.innerHTML = '';
            const messages = chatHistory[currentMode];
            
            messages.forEach(msg => {
                addMessageToDOM(msg.message, msg.type, msg.id, msg.feedback, msg.showFeedback);
            });
            
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }

        function addMessageToDOM(message, type, messageId = null, feedback = null, showFeedback = true) {
            const wrapper = document.createElement('div');
            wrapper.className = `message-wrapper ${type}`;
            
            const avatar = document.createElement('div');
            avatar.className = 'avatar';
            avatar.innerHTML = type === 'user' ? '<i class="fas fa-user"></i>' : '<i class="fas fa-robot"></i>';
            
            const contentWrapper = document.createElement('div');
            contentWrapper.className = 'message-content-wrapper';
            
            const bubble = document.createElement('div');
            bubble.className = 'message-bubble';
            bubble.innerHTML = message.replace(/\n/g, '<br>');
            
            contentWrapper.appendChild(bubble);
            
            // Add feedback for bot messages in general mode
            if (type === 'bot' && messageId && showFeedback && currentMode === 'general') {
                const feedbackContainer = document.createElement('div');
                feedbackContainer.className = 'feedback-container';
                feedbackContainer.id = `feedback-${messageId}`;
                
                if (feedback) {
                    const feedbackMessage = feedback === 'Like' 
                        ? '<div class="feedback-message success"><i class="fas fa-check-circle"></i> Terimakasih atas Feedbacknya</div>'
                        : '<div class="feedback-message error"><i class="fas fa-exclamation-circle"></i> Mohon maaf apabila belum terjawab</div>';
                    feedbackContainer.innerHTML = feedbackMessage;
                } else {
                    feedbackContainer.innerHTML = `
                        <div class="feedback-question">Apakah Anda puas dengan jawaban ini?</div>
                        <div class="feedback-buttons">
                            <button class="feedback-btn" onclick="sendFeedback('${messageId}', 'Like')">
                                <i class="fas fa-thumbs-up"></i> Iya
                            </button>
                            <button class="feedback-btn" onclick="sendFeedback('${messageId}', 'Dislike')">
                                <i class="fas fa-thumbs-down"></i> Tidak
                            </button>
                        </div>
                    `;
                }
                
                contentWrapper.appendChild(feedbackContainer);
            }
            
            wrapper.appendChild(avatar);
            wrapper.appendChild(contentWrapper);
            messagesContainer.appendChild(wrapper);
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }

        // Fungsi untuk menampilkan animasi berpikir
        function showThinkingAnimation() {
            const wrapper = document.createElement('div');
            wrapper.className = 'thinking-wrapper';
            
            const avatar = document.createElement('div');
            avatar.className = 'avatar';
            avatar.innerHTML = '<i class="fas fa-robot"></i>';
            
            const bubble = document.createElement('div');
            bubble.className = 'thinking-bubble';
            bubble.innerHTML = '<div class="thinking-dots"><span></span><span></span><span></span></div>';
            
            wrapper.appendChild(avatar);
            wrapper.appendChild(bubble);
            wrapper.id = 'thinkingAnimation';
            messagesContainer.appendChild(wrapper);
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
            
            return wrapper;
        }

        // Fungsi untuk menghilangkan animasi berpikir
        function hideThinkingAnimation() {
            const thinking = document.getElementById('thinkingAnimation');
            if (thinking) {
                thinking.remove();
            }
        }

        function sendMessage() {
            const message = userInput.value.trim();
            if (message === '') return;

            addMessageToHistory('user', message, null, null, false);
            addMessageToDOM(message, 'user', null, null, false);
            userInput.value = '';

            if (currentMode === 'general') {
                // Tampilkan animasi berpikir
                showThinkingAnimation();
                
                // Delay untuk simulasi AI berpikir (minimal 1.5 detik)
                const thinkingTime = Math.max(1500, Math.random() * 2000 + 1000);
                
                setTimeout(() => {
                    // Hapus animasi berpikir sebelum menampilkan jawaban
                    hideThinkingAnimation();
                    
                    // Mode Hal Umum FIK
                    fetch('<?php echo base_url('chatml/process'); ?>', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `message=${encodeURIComponent(message)}&mode=general`
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            const messageId = data.message_id;
                            addMessageToHistory('bot', data.message, messageId, null, true);
                            addMessageToDOM(data.message, 'bot', messageId, null, true);
                            
                            // Jika ada feedback invalid, tampilkan pesan khusus
                            if (data.invalid) {
                                // Tambahkan pesan tambahan untuk membantu pengguna
                                setTimeout(() => {
                                    const helpMessage = "Tip: Coba gunakan kata kunci seperti 'laboratorium', 'jadwal', 'beasiswa', 'FIK', atau ajukan pertanyaan yang lebih spesifik.";
                                    addMessageToHistory('bot', helpMessage, null, null, false);
                                    addMessageToDOM(helpMessage, 'bot', null, null, false);
                                }, 1000);
                            }
                        } else {
                            addMessageToHistory('bot', 'Maaf, terjadi kesalahan. Silakan coba lagi.', null, null, false);
                            addMessageToDOM('Maaf, terjadi kesalahan. Silakan coba lagi.', 'bot', null, null, false);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        addMessageToHistory('bot', 'Maaf, terjadi kesalahan koneksi. Silakan coba lagi.', null, null, false);
                        addMessageToDOM('Maaf, terjadi kesalahan koneksi. Silakan coba lagi.', 'bot', null, null, false);
                    });
                }, thinkingTime);
            } else if (currentMode === 'unanswered') {
                // Mode Jawab Pertanyaan
                if (!currentQuestionId) {
                    addMessageToHistory('bot', 'Tidak ada pertanyaan yang sedang ditanyakan.', null, null, false);
                    addMessageToDOM('Tidak ada pertanyaan yang sedang ditanyakan.', 'bot', null, null, false);
                    return;
                }
                
                // Tampilkan animasi berpikir untuk mode unanswered juga
                showThinkingAnimation();
                
                setTimeout(() => {
                    hideThinkingAnimation();
                    
                    fetch('<?php echo base_url('chatml/answer_question'); ?>', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `question_id=${currentQuestionId}&answer=${encodeURIComponent(message)}`
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            addMessageToHistory('bot', '✅ Jawaban berhasil disimpan! Pertanyaan telah dipindahkan ke knowledge base.', null, null, false);
                            addMessageToDOM('✅ Jawaban berhasil disimpan! Pertanyaan telah dipindahkan ke knowledge base.', 'bot', null, null, false);
                            
                            // Reset dan load pertanyaan berikutnya
                            currentQuestionId = null;
                            setTimeout(() => {
                                addMessageToHistory('bot', 'Memuat pertanyaan berikutnya...', null, null, false);
                                addMessageToDOM('Memuat pertanyaan berikutnya...', 'bot', null, null, false);
                                loadNextUnansweredQuestion();
                            }, 1500);
                        } else {
                            addMessageToHistory('bot', '❌ Gagal menyimpan jawaban: ' + data.message, null, null, false);
                            addMessageToDOM('❌ Gagal menyimpan jawaban: ' + data.message, 'bot', null, null, false);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        addMessageToHistory('bot', 'Terjadi kesalahan koneksi.', null, null, false);
                        addMessageToDOM('Terjadi kesalahan koneksi.', 'bot', null, null, false);
                    });
                }, 1000);
            }
        }

        let currentQuestionId = null; // Untuk track pertanyaan yang sedang dijawab

        function loadNextUnansweredQuestion() {
            fetch('<?php echo base_url('chatml/get_next_unanswered'); ?>')
            .then(response => response.json())
            .then(data => {
                // Clear loading message
                chatHistory['unanswered'] = chatHistory['unanswered'].filter(msg => 
                    msg.message !== 'Memuat pertanyaan yang belum dijawab...'
                );
                
                if (data.status === 'success' && data.question) {
                    currentQuestionId = data.question.id;
                    
                    // AI menampilkan pertanyaan
                    const aiMessage = `"${data.question.question}"\n\nSilakan berikan jawaban untuk pertanyaan ini.`;
                    addMessageToHistory('bot', aiMessage, null, null, false);
                    renderMessages();
                } else {
                    addMessageToHistory('bot', '✅ Semua pertanyaan sudah dijawab! Tidak ada pertanyaan yang menunggu saat ini.', null, null, false);
                    renderMessages();
                    currentQuestionId = null;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                addMessageToHistory('bot', 'Terjadi kesalahan saat memuat pertanyaan.', null, null, false);
                renderMessages();
            });
        }

        function sendFeedback(messageId, feedback) {
            const feedbackContainer = document.getElementById(`feedback-${messageId}`);
            if (!feedbackContainer) return;

            const buttons = feedbackContainer.querySelectorAll('.feedback-btn');
            buttons.forEach(btn => btn.disabled = true);

            fetch('<?php echo base_url('chatml/feedback'); ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `message_id=${messageId}&feedback=${feedback}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    const messageIndex = chatHistory[currentMode].findIndex(msg => msg.id == messageId);
                    if (messageIndex !== -1) {
                        chatHistory[currentMode][messageIndex].feedback = feedback;
                    }
                    
                    const message = feedback === 'Like' 
                        ? '<div class="feedback-message success"><i class="fas fa-check-circle"></i> Terimakasih atas Feedbacknya</div>'
                        : '<div class="feedback-message error"><i class="fas fa-exclamation-circle"></i> Mohon maaf apabila belum terjawab</div>';
                    
                    feedbackContainer.innerHTML = message;
                } else {
                    // Reset buttons jika gagal
                    buttons.forEach(btn => btn.disabled = false);
                }
            })
            .catch(error => {
                console.error('Error sending feedback:', error);
                buttons.forEach(btn => btn.disabled = false);
            });
        }

        sendButton.addEventListener('click', sendMessage);
        userInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') sendMessage();
        });

        // Fokus ke input setelah render
        setTimeout(() => {
            userInput.focus();
        }, 100);
        // Check Python server status
function checkPythonStatus() {
    fetch('<?php echo base_url('chatml/python_control/status'); ?>')
        .then(response => response.json())
        .then(data => {
            const indicator = document.getElementById('pythonStatus');
            if (data.server_status.running) {
                indicator.className = 'python-status-indicator online';
                indicator.querySelector('span').textContent = 'AI Engine: Online';
            } else {
                indicator.className = 'python-status-indicator offline';
                indicator.querySelector('span').textContent = 'AI Engine: Offline';
            }
        })
        .catch(error => {
            console.error('Status check error:', error);
        });
}

// Check status saat page load
checkPythonStatus();

// Check status setiap 30 detik
setInterval(checkPythonStatus, 30000);
    </script>
</body>
</html>