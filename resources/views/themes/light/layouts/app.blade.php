@php
    $style =  basicControl()->home_style ?? 'home-1';
    if (!request()->is('/') && request()->is('home-1') || request()->is('home-2')) {
        $style =  'home-1';
    }
    if (request()->is('home-3')){
        $style =  'home-3';
    }
@endphp

@include($theme . "layouts.$style")

@if(basicControl()->discount_wheel == 1 && basicControl()->discount_wheel_time > 0)
    @include($theme . "partials.discount-wheel")
@endif

@php
    // Define halaman-halaman yang akan menampilkan chatbot popup
    // Jangan tampilkan di halaman AI Chat utama
    $allowedPages = ['home-1', 'home-2', 'home-3', 'marketplace', 'cart', 'orders', 'products'];
    $currentRoute = request()->path();
    $showChatbot = false;
    
    // Check if current route is in allowed pages
    foreach ($allowedPages as $page) {
        if (str_contains($currentRoute, $page)) {
            $showChatbot = true;
            break;
        }
    }
@endphp

@if($showChatbot)
<!-- Chatbot Popup -->
<div id="chatbot-popup" class="chatbot-popup">
    <div class="chatbot-button" id="chatbot-button">
        <i class="fas fa-comments"></i>
    </div>
    <div class="chatbot-container" id="chatbot-container">
        <div class="chatbot-header">
            <div class="chatbot-header-content">
                <div class="chatbot-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="chatbot-title">
                    <h4>ChatNiaga AI Service</h4>
                    <span class="status"><span class="status-indicator"></span>Online</span>
                </div>
            </div>
            <div class="chatbot-actions">
                <button class="header-btn" id="tts-toggle-btn" title="Toggle TTS">
                    <i class="fas fa-volume-up"></i>
                </button>
                <button class="header-btn" id="mute-btn" title="Mute/Unmute">
                    <i class="fas fa-volume-mute"></i>
                </button>
                <button class="header-btn" id="clear-chat-btn" title="Clear Chat">
                    <i class="fas fa-trash"></i>
                </button>
                <button class="header-btn" id="close-chat-btn" title="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="chatbot-messages" id="chatbot-messages">
            <div class="message bot-message initial-bot-message">
                <div class="message-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="message-content">
                    <p>Halo! Saya asisten virtual ChatNiaga. Ada yang bisa saya bantu terkait produk, pesanan, atau layanan kami?</p>
                </div>
            </div>
            <div class="quick-replies" id="quick-replies">
                <button class="quick-reply-btn">Info produk terbaru</button>
                <button class="quick-reply-btn">Bicara dengan CS</button>
            </div>
            <div class="message bot-message typing-indicator" id="typing-indicator" style="display: none;">
                 <div class="message-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="message-content">
                    <div class="typing-dots">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="chatbot-input-container">
            <input type="text" id="chatbot-input" placeholder="Ketik pesan Anda..." maxlength="1000">
            <button id="chatbot-send" disabled>
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>
</div>
@endif

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #ed8600 0%, #d97706 100%);
        --primary-color: #ed8600;
        --bg-light: #ffffff;
        --bg-medium: #f9fafb;
        --border-color: #e9ecef;
        --font-family: 'Nunito', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .chatbot-popup {
        position: fixed; bottom: 20px; right: 20px;
        z-index: 9999; font-family: var(--font-family);
    }

    .chatbot-button {
        width: 50px; height: 50px; background: var(--primary-gradient);
        border-radius: 50%; display: flex; align-items: center; justify-content: center;
        cursor: pointer; box-shadow: 0 5px 25px rgba(237, 134, 0, 0.3);
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        color: white; font-size: 24px; margin-bottom: 0;
    }

    .chatbot-button:hover {
        box-shadow: 0 8px 30px rgba(237, 134, 0, 0.4);
        transform: scale(1.1);
    }

    .chatbot-container {
        position: absolute; bottom: 80px; right: 0;
        width: 90vw; max-width: 450px; height: 70vh; max-height: 600px; background: var(--bg-medium);
        border-radius: 16px; box-shadow: 0 10px 50px rgba(0, 0, 0, 0.15);
        display: none; flex-direction: column; overflow: hidden;
        animation: slideUpFromRight 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }

    @keyframes slideUpFromRight {
        from { opacity: 0; transform: translateX(100%) translateY(50px); }
        to { opacity: 1; transform: translateX(0) translateY(0); }
    }

    @keyframes slideDownToRight {
        from { opacity: 1; transform: translateX(0) translateY(0); }
        to { opacity: 0; transform: translateX(100%) translateY(50px); }
    }

    .chatbot-header {
        background: var(--bg-light); padding: 15px 20px; display: flex;
        align-items: center; justify-content: space-between;
        border-bottom: 1px solid var(--border-color); flex-shrink: 0;
    }
    
    .chatbot-header-content { display: flex; align-items: center; }

    .chatbot-avatar {
        width: 45px; height: 45px; background: var(--primary-gradient);
        color: white; border-radius: 50%; display: flex; align-items: center;
        justify-content: center; margin-right: 15px; font-size: 20px;
    }

    .chatbot-title h4 { margin: 0; font-size: 17px; font-weight: 700; color: #333; }
    .status { font-size: 13px; color: #555; display: flex; align-items: center; gap: 5px; }
    .status-indicator {
        width: 8px; height: 8px; background-color: #28a745;
        border-radius: 50%; animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.7); }
        70% { box-shadow: 0 0 0 10px rgba(40, 167, 69, 0); }
        100% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0); }
    }

    .chatbot-actions { display: flex; gap: 5px; }
    .header-btn {
        background: none; border: none; color: #888; cursor: pointer;
        width: 32px; height: 32px; border-radius: 50%; display: flex;
        align-items: center; justify-content: center;
        transition: all 0.2s; font-size: 16px;
    }
    .header-btn:hover { background: #f1f1f1; color: #333; }
    .header-btn.tts-disabled { opacity: 0.5; }
    .header-btn.muted .fa-volume-mute:before { content: "\f028"; }

    .chatbot-messages { flex: 1; padding: 20px; overflow-y: auto; }

    .message {
        display: flex; margin-bottom: 18px; align-items: flex-end; gap: 10px;
        opacity: 0; transform: translateY(15px);
        animation: messageFadeIn 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
    }
    @keyframes messageFadeIn { to { opacity: 1; transform: translateY(0); } }

    .message-avatar {
        width: 36px; height: 36px; border-radius: 50%; display: flex;
        align-items: center; justify-content: center; flex-shrink: 0;
    }

    .bot-message .message-avatar { background: var(--primary-gradient); color: white; }
    .user-message { flex-direction: row-reverse; }
    .user-message .message-avatar { background: #e9ecef; color: #6c757d; }
    
    .message-content {
        background: white; padding: 12px 18px; border-radius: 18px;
        max-width: 80%; word-wrap: break-word;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }
    .bot-message .message-content { border-bottom-left-radius: 4px; }
    
    /* [DIPERBAIKI] Inilah perubahannya */
    .user-message .message-content {
        background: var(--primary-gradient);
        color: white; /* Warna font diubah menjadi putih untuk kontras maksimal */
        font-weight: 600; /* Font dibuat lebih tebal (semi-bold) */
        border-bottom-right-radius: 4px;
    }

    .message-content p { margin: 0; font-size: 15px; line-height: 1.5; }
    
    .quick-replies {
        display: flex; flex-wrap: wrap; gap: 8px;
        padding: 10px 0 15px 50px; animation-delay: 0.3s;
    }
    .quick-reply-btn {
        background: transparent; border: 1px solid var(--primary-color);
        color: var(--primary-color); padding: 8px 15px; border-radius: 20px;
        font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s ease;
    }
    .quick-reply-btn:hover { background: var(--primary-color); color: white; }
    
    .typing-indicator .message-content { padding: 15px 18px; }
    .typing-dots { display: flex; gap: 5px; }
    .typing-dots span {
        width: 8px; height: 8px; background: #ccc; border-radius: 50%;
        animation: typing 1.4s infinite;
    }
    .typing-dots span:nth-child(2) { animation-delay: 0.2s; }
    .typing-dots span:nth-child(3) { animation-delay: 0.4s; }
    @keyframes typing {
        0%, 60%, 100% { transform: translateY(0); opacity: 0.5; }
        30% { transform: translateY(-6px); opacity: 1; }
    }

    .chatbot-input-container {
        padding: 15px 20px; background: white; border-top: 1px solid var(--border-color);
        display: flex; gap: 10px; align-items: center; flex-shrink: 0;
    }
    #chatbot-input {
        flex: 1; padding: 12px 20px; border: 1px solid var(--border-color);
        border-radius: 25px; outline: none; font-size: 15px;
        background-color: var(--bg-medium); transition: all 0.2s;
    }
    #chatbot-input:focus {
        border-color: var(--primary-color); background-color: white;
        box-shadow: 0 0 0 3px rgba(237, 134, 0, 0.1);
    }
    #chatbot-send {
        width: 48px; height: 48px; background: var(--primary-gradient);
        border: none; border-radius: 50%; color: white; cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        transition: all 0.3s ease; font-size: 18px; flex-shrink: 0;
    }
    #chatbot-send:hover:not(:disabled) { transform: scale(1.1); }
    #chatbot-send:disabled { background: #dcdcdc; cursor: not-allowed; }
    
    @media (max-width: 768px) {
        .chatbot-popup { bottom: 10px; right: 10px; }
        .chatbot-button { width: 55px; height: 55px; font-size: 22px; }
        .chatbot-container {
            width: 85vw; max-width: 400px; height: 80vh; max-height: 550px;
            bottom: 75px; right: 0;
        }
        .chatbot-header { padding: 12px 15px; }
        .chatbot-title h4 { font-size: 16px; }
        .chatbot-messages { padding: 15px; }
        .message-content { max-width: 85%; }
        .message-content p { font-size: 14px; }
        .quick-replies { padding: 10px 0 15px 46px; }
        .chatbot-input-container { padding: 10px 15px; }
        #chatbot-input { padding: 10px 18px; font-size: 14px; }
        #chatbot-send { width: 44px; height: 44px; font-size: 16px; }
    }

    @media (max-width: 480px) {
        .chatbot-popup { bottom: 10px; right: 10px; }
        .chatbot-button { width: 50px; height: 50px; font-size: 20px; }
        .chatbot-container {
            width: 92vw; max-width: 350px; height: 85vh; max-height: 500px;
            bottom: 70px; right: 0;
        }
        .chatbot-header { padding: 10px 12px; }
        .chatbot-title h4 { font-size: 15px; }
        .chatbot-messages { padding: 12px; }
        .message-content { max-width: 90%; }
        .message-content p { font-size: 13px; }
        .quick-replies { padding: 8px 0 12px 40px; }
        .chatbot-input-container { padding: 8px 12px; }
        #chatbot-input { padding: 8px 16px; font-size: 13px; }
        #chatbot-send { width: 40px; height: 40px; font-size: 14px; }
    }

    .chatbot-messages::-webkit-scrollbar { width: 6px; }
    .chatbot-messages::-webkit-scrollbar-track { background: transparent; }
    .chatbot-messages::-webkit-scrollbar-thumb { background: #ddd; border-radius: 10px; }
    .chatbot-messages::-webkit-scrollbar-thumb:hover { background: #ccc; }

    /* Fix image size in chat */
    .message-content img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        margin-top: 8px;
        display: block;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
<script>
// --- SCRIPT TIDAK ADA PERUBAHAN ---
document.addEventListener('DOMContentLoaded', function() {
    const chatbotButton = document.getElementById('chatbot-button');
    const chatbotContainer = document.getElementById('chatbot-container');
    const closeChatBtn = document.getElementById('close-chat-btn');
    const clearChatBtn = document.getElementById('clear-chat-btn');
    const chatbotInput = document.getElementById('chatbot-input');
    const chatbotSend = document.getElementById('chatbot-send');
    const chatbotMessages = document.getElementById('chatbot-messages');
    const typingIndicator = document.getElementById('typing-indicator');
    const quickRepliesContainer = document.getElementById('quick-replies');
    const ttsToggleBtn = document.getElementById('tts-toggle-btn');
    const muteBtn = document.getElementById('mute-btn');
    let isOpen = false;
    let isTTSEnabled = localStorage.getItem('chatbot_tts_enabled') !== 'false'; // Default true
    let isMuted = localStorage.getItem('chatbot_muted') === 'true'; // Default false
    let currentAudio = null;
    let availableVoices = [];

    // Initialize TTS settings
    function updateTTSUI() {
        if (isTTSEnabled) {
            ttsToggleBtn.classList.remove('tts-disabled');
            ttsToggleBtn.title = 'Disable TTS';
        } else {
            ttsToggleBtn.classList.add('tts-disabled');
            ttsToggleBtn.title = 'Enable TTS';
        }

        if (isMuted) {
            muteBtn.classList.add('muted');
            muteBtn.title = 'Unmute';
        } else {
            muteBtn.classList.remove('muted');
            muteBtn.title = 'Mute';
        }
    }

    // Load available voices
    function loadVoices() {
        fetch('/chatbot/voices')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    availableVoices = data.voices;
                }
            })
            .catch(error => console.error('Error loading voices:', error));
    }

    // Play TTS audio
    function playTTS(text, voiceId = null) {
        if (!isTTSEnabled || isMuted || !text.trim()) {
            console.log('TTS disabled, muted, or empty text');
            return;
        }

        // Stop current audio if playing
        if (currentAudio) {
            currentAudio.pause();
            currentAudio = null;
        }

        const selectedVoiceId = voiceId || '21m00Tcm4TlvDq8ikWAM'; // Default voice
        console.log('Playing TTS for text:', text.substring(0, 50) + '...');

        fetch('/chatbot/tts', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                text: text,
                voice_id: selectedVoiceId
            })
        })
        .then(response => {
            console.log('TTS response status:', response.status);
            if (response.ok) {
                return response.blob();
            } else {
                throw new Error(`TTS request failed with status: ${response.status}`);
            }
        })
        .then(blob => {
            console.log('TTS blob received, size:', blob.size);
            const audioUrl = URL.createObjectURL(blob);
            currentAudio = new Audio(audioUrl);

            // Add event listeners for debugging
            currentAudio.addEventListener('loadstart', () => console.log('Audio load started'));
            currentAudio.addEventListener('canplay', () => console.log('Audio can play'));
            currentAudio.addEventListener('play', () => console.log('Audio started playing'));
            currentAudio.addEventListener('ended', () => console.log('Audio ended'));
            currentAudio.addEventListener('error', (e) => console.error('Audio error:', e));

            // Try to play - modern browsers require user interaction
            const playPromise = currentAudio.play();
            if (playPromise !== undefined) {
                playPromise.then(() => {
                    console.log('Audio playback started successfully');
                }).catch(error => {
                    console.error('Audio playback failed:', error);
                    // If autoplay fails due to browser policy, show notification
                    if (error.name === 'NotAllowedError') {
                        console.log('Autoplay blocked by browser - showing notification');
                        showPlayNotification(text);
                    }
                });
            }
        })
        .catch(error => {
            console.error('TTS error:', error);
        });
    }

    // Show notification when autoplay fails
    function showPlayNotification(text) {
        // Create a temporary notification
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--primary-gradient);
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            z-index: 10000;
            cursor: pointer;
            font-size: 14px;
            max-width: 300px;
        `;
        notification.innerHTML = '<i class="fas fa-volume-up"></i> Click to play audio response';
        notification.onclick = () => {
            if (currentAudio) {
                currentAudio.play().catch(console.error);
            }
            notification.remove();
        };

        document.body.appendChild(notification);

        // Auto-remove after 10 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 10000);
    }

    // Alternative: Add play button to message
    function addPlayButtonToMessage(messageElement, text) {
        const playButton = document.createElement('button');
        playButton.innerHTML = '<i class="fas fa-play"></i>';
        playButton.style.cssText = `
            background: var(--primary-gradient);
            color: white;
            border: none;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            cursor: pointer;
            margin-left: 8px;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        `;
        playButton.title = 'Play audio';
        playButton.onclick = () => playTTS(text);

        // Add to message content
        const contentDiv = messageElement.querySelector('.message-content');
        if (contentDiv) {
            contentDiv.appendChild(playButton);
        }
    }

    function openChatbot() {
        isOpen = true;
        chatbotContainer.style.display = 'flex';
        chatbotContainer.style.animation = 'slideUpFromRight 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
        setTimeout(() => chatbotInput.focus(), 100);
    }

    function closeChatbot() {
        isOpen = false;
        chatbotContainer.style.animation = 'slideDownToRight 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
        setTimeout(() => {
            chatbotContainer.style.display = 'none';
        }, 500);
    }

    chatbotButton.addEventListener('click', function() {
        if (isOpen) {
            closeChatbot();
        } else {
            openChatbot();
        }
    });

    closeChatBtn.addEventListener('click', function() {
        closeChatbot();
    });

    clearChatBtn.addEventListener('click', function() {
        fetch('/chatbot/clear', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const messagesToRemove = chatbotMessages.querySelectorAll('.message:not(.initial-bot-message)');
                messagesToRemove.forEach(msg => msg.remove());
                quickRepliesContainer.style.display = 'flex';
            }
        })
        .catch(error => console.error('Error clearing chat:', error));
    });

    chatbotInput.addEventListener('input', function() {
        chatbotSend.disabled = this.value.trim().length === 0;
    });

    chatbotInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && !chatbotSend.disabled) sendMessage();
    });

    chatbotSend.addEventListener('click', function() {
        if (!this.disabled) sendMessage();
    });

    quickRepliesContainer.addEventListener('click', (e) => {
        if (e.target.classList.contains('quick-reply-btn')) {
            const message = e.target.textContent;
            chatbotInput.value = message;
            chatbotSend.disabled = false;
            sendMessage();
        }
    });

    function sendMessage() {
        const message = chatbotInput.value.trim();
        if (message.length === 0) return;

        addMessage(message, 'user');
        chatbotInput.value = '';
        chatbotSend.disabled = true;
        quickRepliesContainer.style.display = 'none';
        typingIndicator.style.display = 'flex';
        scrollToBottom();

        fetch('/chatbot/chat', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ message: message })
        })
        .then(response => response.json())
        .then(data => {
            typingIndicator.style.display = 'none';
            const botMessage = data.message || 'Maaf, terjadi kesalahan.';
            addMessage(botMessage, 'bot');

            // Play TTS for bot response after a short delay
            setTimeout(() => {
                playTTS(botMessage);
            }, 500); // Small delay to ensure message is rendered
        })
        .catch(error => {
            console.error('Error:', error);
            typingIndicator.style.display = 'none';
            addMessage('Maaf, terjadi kesalahan koneksi.', 'bot');
        });
    }

    function addMessage(content, type) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${type}-message`;
        const avatarDiv = document.createElement('div');
        avatarDiv.className = 'message-avatar';
        avatarDiv.innerHTML = `<i class="fas ${type === 'bot' ? 'fa-robot' : 'fa-user'}"></i>`;
        const contentDiv = document.createElement('div');
        contentDiv.className = 'message-content';
        
        if (type === 'bot') {
             // Parse Markdown for bot messages
             contentDiv.innerHTML = marked.parse(content);
        } else {
             // Plain text for user messages to prevent XSS
             const p = document.createElement('p');
             p.textContent = content;
             contentDiv.appendChild(p);
        }

        messageDiv.appendChild(avatarDiv);
        messageDiv.appendChild(contentDiv);
        chatbotMessages.insertBefore(messageDiv, typingIndicator);

        // Add play button for bot messages if TTS is enabled
        if (type === 'bot' && isTTSEnabled && !isMuted) {
            addPlayButtonToMessage(messageDiv, content);
        }

        scrollToBottom();
    }

    function scrollToBottom() {
        setTimeout(() => {
            chatbotMessages.scrollTo({ top: chatbotMessages.scrollHeight, behavior: 'smooth' });
        }, 100);
    }

    // Initialize TTS
    updateTTSUI();
    loadVoices();

    // Track user interaction for autoplay
    let hasUserInteracted = false;
    document.addEventListener('click', () => { hasUserInteracted = true; }, { once: true });
    document.addEventListener('keydown', () => { hasUserInteracted = true; }, { once: true });
    document.addEventListener('touchstart', () => { hasUserInteracted = true; }, { once: true });

    // TTS toggle button
    ttsToggleBtn.addEventListener('click', function() {
        isTTSEnabled = !isTTSEnabled;
        localStorage.setItem('chatbot_tts_enabled', isTTSEnabled);
        updateTTSUI();

        // Update existing messages with play buttons
        updateMessagePlayButtons();
    });

    // Mute button
    muteBtn.addEventListener('click', function() {
        isMuted = !isMuted;
        localStorage.setItem('chatbot_muted', isMuted);
        updateTTSUI();

        // Stop current audio if muting
        if (isMuted && currentAudio) {
            currentAudio.pause();
            currentAudio = null;
        }

        // Update existing messages with play buttons
        updateMessagePlayButtons();
    });

    // Update play buttons on existing messages
    function updateMessagePlayButtons() {
        const botMessages = chatbotMessages.querySelectorAll('.bot-message');
        botMessages.forEach(message => {
            const existingButton = message.querySelector('button[title="Play audio"]');
            const messageText = message.querySelector('p')?.textContent || '';

            if (isTTSEnabled && !isMuted && !existingButton) {
                addPlayButtonToMessage(message, messageText);
            } else if ((!isTTSEnabled || isMuted) && existingButton) {
                existingButton.remove();
            }
        });
    }

    // Auto-open on first visit
    if (!localStorage.getItem('chatbotFirstVisit')) {
        localStorage.setItem('chatbotFirstVisit', 'true');
        setTimeout(() => {
            openChatbot();
        }, 2000); // Delay 2 seconds after page load
    }

    document.addEventListener('click', function(e) {
        if (isOpen && !chatbotContainer.contains(e.target) && !chatbotButton.contains(e.target)) {
            closeChatbot();
        }
    });
});
</script>