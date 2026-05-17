<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Wavebot</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap');

        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --bg: #f5f8ff;
            --white: #ffffff;
            --primary: #4ca8f5;
            --primary-dark: #2b8de0;
            --text-dark: #1a2340;
            --text-muted: #9aa5c0;
            --border: #e8edf8;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: var(--bg);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .phone-shell {
            width: 360px;
            height: 700px;
            background: var(--bg);
            border-radius: 36px;
            overflow: hidden;
            box-shadow: 0 24px 80px rgba(30,60,120,0.18);
            display: flex;
            flex-direction: column;
        }

        .header {
            background: var(--white);
            padding: 18px 20px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1.5px solid var(--border);
            flex-shrink: 0;
        }

        .back-btn {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--bg);
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .back-btn svg { width: 18px; height: 18px; stroke: var(--text-dark); }

        .header-title { flex: 1; }

        .header-title h1 {
            font-size: 15px;
            font-weight: 800;
            color: var(--text-dark);
            line-height: 1.3;
        }

        .bot-avatar { width: 52px; height: 52px; flex-shrink: 0; }

        .chat-area {
            flex: 1;
            overflow-y: auto;
            padding: 20px 16px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            scroll-behavior: smooth;
        }

        .chat-area::-webkit-scrollbar { width: 0; }

        .empty-state {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            opacity: 0.4;
        }

        .empty-state svg { width: 48px; height: 48px; }

        .empty-state p {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            text-align: center;
        }

        .message {
            display: flex;
            align-items: flex-end;
            gap: 8px;
            animation: fadeUp 0.25s ease;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .message.user { flex-direction: row-reverse; }

        .msg-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4ca8f5, #2b8de0);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            flex-shrink: 0;
        }

        .bubble {
            max-width: 72%;
            padding: 10px 14px;
            border-radius: 18px;
            font-size: 13.5px;
            line-height: 1.5;
            font-weight: 500;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .message.bot .bubble {
            background: var(--white);
            color: var(--text-dark);
            border-bottom-left-radius: 4px;
            box-shadow: 0 2px 12px rgba(30,60,120,0.07);
        }

        .message.user .bubble {
            background: var(--primary);
            color: white;
            border-bottom-right-radius: 4px;
        }

        /* Typing indicator */
        .typing-indicator {
            display: none;
            align-items: flex-end;
            gap: 8px;
        }

        .typing-indicator.active { display: flex; }

        .typing-dots {
            background: var(--white);
            border-radius: 18px;
            border-bottom-left-radius: 4px;
            padding: 12px 16px;
            display: flex;
            gap: 5px;
            box-shadow: 0 2px 12px rgba(30,60,120,0.07);
        }

        .typing-dots span {
            width: 7px;
            height: 7px;
            background: var(--primary);
            border-radius: 50%;
            animation: bounce 1.2s infinite;
        }

        .typing-dots span:nth-child(2) { animation-delay: 0.2s; }
        .typing-dots span:nth-child(3) { animation-delay: 0.4s; }

        @keyframes bounce {
            0%, 60%, 100% { transform: translateY(0); }
            30% { transform: translateY(-6px); }
        }

        .input-bar {
            background: var(--white);
            border-top: 1.5px solid var(--border);
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .input-wrapper {
            flex: 1;
            background: var(--bg);
            border-radius: 24px;
            padding: 10px 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            border: 1.5px solid var(--border);
            transition: border-color 0.2s;
        }

        .input-wrapper:focus-within { border-color: var(--primary); }

        .input-plus {
            font-size: 20px;
            color: var(--primary);
            font-weight: 300;
            cursor: pointer;
            flex-shrink: 0;
            line-height: 1;
        }

        .input-field {
            flex: 1;
            border: none;
            background: transparent;
            font-family: 'Nunito', sans-serif;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text-dark);
            outline: none;
            resize: none;
            max-height: 80px;
            line-height: 1.4;
        }

        .input-field::placeholder { color: var(--text-muted); font-weight: 500; }

        .send-btn {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, #4ca8f5, #2b8de0);
            border: none;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 14px rgba(76,168,245,0.35);
            transition: transform 0.15s;
        }

        .send-btn:hover { transform: scale(1.08); }
        .send-btn:active { transform: scale(0.95); }
        .send-btn svg { width: 18px; height: 18px; fill: white; }

        .send-btn:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }

        @media (max-width: 420px) {
            body { align-items: flex-start; }
            .phone-shell { width: 100vw; height: 100vh; border-radius: 0; box-shadow: none; }
        }
    </style>
</head>
<body>

<div class="phone-shell">

    <!-- Header -->
    <div class="header">
        <button class="back-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
        </button>

        <div class="header-title">
            <h1>Hello! What do you want<br>to ask to wavebot?</h1>
        </div>

        <svg class="bot-avatar" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="40" cy="35" r="24" fill="#e8f4ff"/>
            <circle cx="40" cy="35" r="22" fill="white"/>
            <line x1="40" y1="13" x2="40" y2="6" stroke="#4ca8f5" stroke-width="2.5" stroke-linecap="round"/>
            <circle cx="40" cy="5" r="3" fill="#4ca8f5"/>
            <circle cx="32" cy="32" r="5" fill="#4ca8f5"/>
            <circle cx="48" cy="32" r="5" fill="#4ca8f5"/>
            <circle cx="33.5" cy="30.5" r="1.8" fill="white"/>
            <circle cx="49.5" cy="30.5" r="1.8" fill="white"/>
            <path d="M33 40 Q40 46 47 40" stroke="#4ca8f5" stroke-width="2.2" stroke-linecap="round" fill="none"/>
            <rect x="28" y="58" width="24" height="14" rx="7" fill="#4ca8f5"/>
            <rect x="36" y="54" width="8" height="7" rx="3" fill="#b8dcfa"/>
            <circle cx="16" cy="35" r="4" fill="#b8dcfa"/>
            <circle cx="64" cy="35" r="4" fill="#b8dcfa"/>
            <circle cx="37" cy="64" r="2" fill="white" opacity="0.6"/>
            <circle cx="43" cy="64" r="2" fill="white" opacity="0.6"/>
        </svg>
    </div>

    <!-- Chat Area -->
    <div class="chat-area" id="chatArea">
        <div class="empty-state" id="emptyState">
            <svg viewBox="0 0 48 48" fill="none">
                <path d="M8 8h32a4 4 0 014 4v20a4 4 0 01-4 4H14l-8 7V12a4 4 0 014-4z" fill="#4ca8f5" opacity="0.2"/>
                <path d="M16 20h16M16 27h10" stroke="#4ca8f5" stroke-width="2" stroke-linecap="round"/>
            </svg>
            <p>Start a conversation<br>with Wavebot!</p>
        </div>

        <!-- Typing indicator -->
        <div class="typing-indicator" id="typingIndicator">
            <div class="msg-avatar">🤖</div>
            <div class="typing-dots">
                <span></span><span></span><span></span>
            </div>
        </div>
    </div>

    <!-- Input Bar -->
    <div class="input-bar">
        <div class="input-wrapper">
            <span class="input-plus">+</span>
            <textarea class="input-field" id="messageInput" placeholder="Ask Wavebot" rows="1"></textarea>
        </div>
        <button class="send-btn" id="sendBtn">
            <svg viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
        </button>
    </div>

</div>

<script>
    const chatArea      = document.getElementById('chatArea');
    const emptyState    = document.getElementById('emptyState');
    const typingIndicator = document.getElementById('typingIndicator');
    const messageInput  = document.getElementById('messageInput');
    const sendBtn       = document.getElementById('sendBtn');
    const csrfToken     = document.querySelector('meta[name="csrf-token"]').content;

    messageInput.addEventListener('input', () => {
        messageInput.style.height = 'auto';
        messageInput.style.height = Math.min(messageInput.scrollHeight, 80) + 'px';
    });

    messageInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });

    sendBtn.addEventListener('click', sendMessage);

    async function sendMessage() {
        const text = messageInput.value.trim();
        if (!text || sendBtn.disabled) return;

        emptyState.style.display = 'none';
        appendMessage('user', text);
        messageInput.value = '';
        messageInput.style.height = 'auto';

        // Disable input while waiting
        sendBtn.disabled = true;
        messageInput.disabled = true;
        showTyping();

        try {
            const res = await fetch('/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ message: text }),
            });

            const data = await res.json();
            hideTyping();
            appendMessage('bot', data.reply ?? 'Sorry, something went wrong.');
        } catch (err) {
            hideTyping();
            appendMessage('bot', 'Connection error. Please try again.');
        } finally {
            sendBtn.disabled = false;
            messageInput.disabled = false;
            messageInput.focus();
        }
    }

    function appendMessage(role, text) {
        const div = document.createElement('div');
        div.className = `message ${role}`;

        const avatar = document.createElement('div');
        avatar.className = 'msg-avatar';
        avatar.textContent = role === 'bot' ? '🤖' : '🙂';

        const bubble = document.createElement('div');
        bubble.className = 'bubble';
        bubble.textContent = text;

        div.appendChild(avatar);
        div.appendChild(bubble);
        chatArea.insertBefore(div, typingIndicator);
        chatArea.scrollTop = chatArea.scrollHeight;
    }

    function showTyping() {
        typingIndicator.classList.add('active');
        chatArea.scrollTop = chatArea.scrollHeight;
    }

    function hideTyping() {
        typingIndicator.classList.remove('active');
    }
</script>

</body>
</html>