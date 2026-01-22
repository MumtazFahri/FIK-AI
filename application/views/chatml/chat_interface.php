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
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(8px);
        }

        .container {
            position: relative;
            z-index: 1;
            width: 100%;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .header {
            text-align: center;
            padding: 20px;
        }

        .logo {
            background: linear-gradient(135deg, #FF6B6B, #FF8E53);
            color: white;
            padding: 12px 35px;
            border-radius: 50px;
            display: inline-block;
            font-size: 28px;
            font-weight: bold;
            box-shadow: 0 10px 30px rgba(255, 107, 107, 0.4);
        }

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
            margin-bottom: 20px;
        }

        .message-wrapper {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .message-wrapper.user {
            flex-direction: row-reverse;
        }

        .avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            overflow: hidden;
            flex-shrink: 0;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar i {
            font-size: 24px;
            color: #667eea;
        }

        .message-content-wrapper {
            max-width: 60%;
            display: flex;
            flex-direction: column;
        }

        .message-bubble {
            padding: 12px 18px;
            border-radius: 18px;
            word-wrap: break-word;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .message-wrapper.user .message-bubble {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-bottom-right-radius: 4px;
        }

        .message-wrapper.bot .message-bubble {
            background: white;
            color: #333;
            border-bottom-left-radius: 4px;
        }

        .feedback-container {
            margin-top: 12px;
            background: white;
            padding: 15px 20px;
            border-radius: 15px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .feedback-container.hidden {
            display: none;
        }

        .feedback-question {
            font-size: 13px;
            color: #333;
            margin-bottom: 10px;
            font-weight: 500;
        }

        .feedback-buttons {
            display: flex;
            gap: 10px;
        }

        .feedback-btn {
            flex: 1;
            background: white;
            border: 1px solid #e0e0e0;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            transition: all 0.3s;
            font-weight: 500;
        }

        .feedback-btn:hover {
            background: #f5f5f5;
            border-color: #4ECDC4;
        }

        .feedback-message {
            font-size: 13px;
            color: #666;
            text-align: center;
            padding: 5px 0;
        }

        .feedback-message.success {
            color: #4ECDC4;
        }

        .feedback-message.error {
            color: #FF6B6B;
        }

        .input-area {
            background: rgba(255, 255, 255, 0.95);
            padding: 20px;
            border-radius: 20px;
            margin: 0 20px 20px;
            box-shadow: 0 -5px 30px rgba(0, 0, 0, 0.2);
        }

        .greeting-text {
            font-size: 16px;
            color: #666;
            margin-bottom: 15px;
            text-align: center;
        }

        .category-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .category-tab {
            padding: 10px 25px;
            border: none;
            border-radius: 50px;
            background: #f0f0f0;
            color: #666;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .category-tab:hover {
            background: #e0e0e0;
        }

        .category-tab.active {
            background: linear-gradient(135deg, #4ECDC4, #44A08D);
            color: white;
            box-shadow: 0 4px 15px rgba(78, 205, 196, 0.3);
        }

        .input-wrapper {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .chat-input {
            flex: 1;
            padding: 12px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 50px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s;
        }

        .chat-input:focus {
            border-color: #4ECDC4;
        }

        .send-button {
            padding: 12px 30px;
            background: linear-gradient(135deg, #4ECDC4, #44A08D);
            color: white;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-weight: bold;
            transition: transform 0.2s;
            box-shadow: 0 4px 15px rgba(78, 205, 196, 0.3);
        }

        .send-button:hover {
            transform: scale(1.05);
        }

        .send-button:active {
            transform: scale(0.95);
        }

        .typing-indicator {
            display: flex;
            gap: 4px;
            padding: 10px 15px;
        }

        .typing-indicator span {
            height: 8px;
            width: 8px;
            background: #999;
            border-radius: 50%;
            animation: typing 1.4s infinite;
        }

        .typing-indicator span:nth-child(2) {
            animation-delay: 0.2s;
        }

        .typing-indicator span:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes typing {
            0%, 60%, 100% {
                transform: translateY(0);
            }
            30% {
                transform: translateY(-5px);
            }
        }

        .info-text {
            text-align: center;
            color: #999;
            font-size: 11px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">Good morning</div>
        </div>

        <div class="chat-area">
            <div class="messages-container" id="messagesContainer">
                <!-- Messages will be added here -->
            </div>

            <div class="input-area">
                <div class="greeting-text">Asking anything...</div>
                
                <div class="category-tabs">
                    <button class="category-tab active" data-category="hr_and_finance">
                        Human Resource and Finance
                    </button>
                    <button class="category-tab" data-category="academic_service">
                        Academic Service
                    </button>
                    <button class="category-tab" data-category="laboratory">
                        Laboratory
                    </button>
                </div>

                <div class="input-wrapper">
                    <input type="text" class="chat-input" id="userInput" placeholder="Ketik pertanyaan Anda di sini..." autocomplete="off">
                    <button class="send-button" id="sendButton">Kirim</button>
                </div>

                <div class="info-text">
                    Sistem akan menjawab berdasarkan database knowledge base
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentCategory = 'hr_and_finance';
        let chatHistory = {
            'hr_and_finance': [],
            'academic_service': [],
            'laboratory': []
        };
        
        const messagesContainer = document.getElementById('messagesContainer');
        const userInput = document.getElementById('userInput');
        const sendButton = document.getElementById('sendButton');
        const categoryTabs = document.querySelectorAll('.category-tab');

        const categoryGreetings = {
            'hr_and_finance': 'Halo! Selamat datang. Saya siap membantu Anda dengan pertanyaan seputar HR & Finance. Silakan tanyakan apa saja!',
            'academic_service': 'Halo! Saya siap membantu pertanyaan tentang Academic Service. Tanyakan tentang jadwal, nilai, KRS, atau layanan akademik lainnya.',
            'laboratory': 'Halo! Saya akan membantu Anda dengan informasi tentang Laboratory. Silakan tanyakan tentang lab-lab yang tersedia.'
        };

        // Initialize with greeting
        addMessageToHistory('bot', categoryGreetings[currentCategory], currentCategory);
        renderMessages();

        // Handle category tab clicks
        categoryTabs.forEach(tab => {
            tab.addEventListener('click', function() {
                categoryTabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                currentCategory = this.dataset.category;
                
                // Render messages for this category
                renderMessages();
            });
        });

        function addMessageToHistory(type, message, category, messageId = null, feedback = null) {
            chatHistory[category].push({
                type: type,
                message: message,
                id: messageId,
                feedback: feedback,
                timestamp: new Date().getTime()
            });
        }

        function renderMessages() {
            messagesContainer.innerHTML = '';
            const messages = chatHistory[currentCategory];
            
            messages.forEach(msg => {
                addMessageToDOM(msg.message, msg.type, msg.id, msg.feedback);
            });
            
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }

        function addMessageToDOM(message, type, messageId = null, feedback = null) {
            const wrapper = document.createElement('div');
            wrapper.className = `message-wrapper ${type}`;
            
            const avatar = document.createElement('div');
            avatar.className = 'avatar';
            
            if (type === 'user') {
                avatar.innerHTML = '<i class="fas fa-user"></i>';
            } else {
               avatar.innerHTML = '<img src="<?php echo base_url('assets/images/akademik.png'); ?>" alt="Bot" onerror="this.parentElement.innerHTML=\'<i class=&quot;fas fa-robot&quot;></i>\'">';
            }
            
            const contentWrapper = document.createElement('div');
            contentWrapper.className = 'message-content-wrapper';
            
            const bubble = document.createElement('div');
            bubble.className = 'message-bubble';
            bubble.innerHTML = message.replace(/\n/g, '<br>');
            
            contentWrapper.appendChild(bubble);
            
            // Add feedback buttons for bot messages
            if (type === 'bot' && messageId) {
                const feedbackContainer = document.createElement('div');
                feedbackContainer.className = 'feedback-container';
                feedbackContainer.id = `feedback-${messageId}`;
                
                // Jika sudah ada feedback, tampilkan pesannya
                if (feedback) {
                    const feedbackMessage = feedback === 'Like' 
                        ? '<div class="feedback-message success">Terimakasih atas Feedbacknya</div>'
                        : '<div class="feedback-message error">Mohon maaf apabila belum terjawab</div>';
                    feedbackContainer.innerHTML = feedbackMessage;
                } else {
                    // Jika belum ada feedback, tampilkan tombol
                    feedbackContainer.innerHTML = `
                        <div class="feedback-question">Apakah Anda puas dengan jawaban ini?</div>
                        <div class="feedback-buttons">
                            <button class="feedback-btn" onclick="sendFeedback('${messageId}', 'Like', event)">
                                Iya
                            </button>
                            <button class="feedback-btn" onclick="sendFeedback('${messageId}', 'Dislike', event)">
                                Tidak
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

        function showTypingIndicator() {
            const wrapper = document.createElement('div');
            wrapper.className = 'message-wrapper bot';
            wrapper.id = 'typingIndicator';
            
            const avatar = document.createElement('div');
            avatar.className = 'avatar';
            avatar.innerHTML = '<i class="fas fa-robot"></i>';
            
            const bubble = document.createElement('div');
            bubble.className = 'message-bubble';
            bubble.innerHTML = '<div class="typing-indicator"><span></span><span></span><span></span></div>';
            
            wrapper.appendChild(avatar);
            wrapper.appendChild(bubble);
            messagesContainer.appendChild(wrapper);
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }

        function hideTypingIndicator() {
            const typing = document.getElementById('typingIndicator');
            if (typing) {
                typing.remove();
            }
        }

        function sendMessage() {
            const message = userInput.value.trim();
            
            if (message === '') return;

            addMessageToHistory('user', message, currentCategory);
            addMessageToDOM(message, 'user');
            userInput.value = '';

            showTypingIndicator();

            fetch('<?php echo base_url('chatml/process'); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `message=${encodeURIComponent(message)}&category=${currentCategory}`
            })
            .then(response => response.json())
            .then(data => {
                hideTypingIndicator();
                
                if (data.status === 'success') {
                    const messageId = data.message_id || Date.now();
                    addMessageToHistory('bot', data.message, currentCategory, messageId);
                    addMessageToDOM(data.message, 'bot', messageId);
                } else {
                    addMessageToHistory('bot', 'Maaf, terjadi kesalahan. Silakan coba lagi.', currentCategory);
                    addMessageToDOM('Maaf, terjadi kesalahan. Silakan coba lagi.', 'bot');
                }
            })
            .catch(error => {
                hideTypingIndicator();
                addMessageToHistory('bot', 'Maaf, terjadi kesalahan koneksi.', currentCategory);
                addMessageToDOM('Maaf, terjadi kesalahan koneksi.', 'bot');
                console.error('Error:', error);
            });
        }

        function sendFeedback(messageId, feedback, event) {
            const feedbackContainer = document.getElementById(`feedback-${messageId}`);
            if (!feedbackContainer) return;

            // Disable buttons to prevent double click
            const buttons = feedbackContainer.querySelectorAll('.feedback-btn');
            buttons.forEach(btn => btn.disabled = true);

            fetch('<?php echo base_url('chatml/feedback'); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `message_id=${messageId}&feedback=${feedback}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Update feedback in chatHistory
                    const messages = chatHistory[currentCategory];
                    const messageIndex = messages.findIndex(msg => msg.id === messageId);
                    if (messageIndex !== -1) {
                        messages[messageIndex].feedback = feedback;
                    }
                    
                    // Replace feedback container with thank you message
                    const message = feedback === 'Like' 
                        ? '<div class="feedback-message success">Terimakasih atas Feedbacknya</div>'
                        : '<div class="feedback-message error">Mohon maaf apabila belum terjawab</div>';
                    
                    feedbackContainer.innerHTML = message;
                }
            })
            .catch(error => {
                console.error('Feedback error:', error);
                // Re-enable buttons if error
                buttons.forEach(btn => btn.disabled = false);
            });
        }

        sendButton.addEventListener('click', sendMessage);
        
        userInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });

        userInput.focus();
    </script>
</body>
</html>