<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Health Chat – MediMind Pro</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .chat-container {
            display: flex;
            flex-direction: column;
            height: calc(100vh - 180px);
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .chat-box {
            flex: 1;
            padding: 1.5rem;
            overflow-y: auto;
            background: var(--gray-50);
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .message {
            max-width: 80%;
            padding: 1rem;
            border-radius: 12px;
            font-size: 0.95rem;
            line-height: 1.5;
            position: relative;
        }

        .msg-user {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            align-self: flex-end;
            border-bottom-right-radius: 2px;
        }

        .msg-assistant {
            background: white;
            color: var(--gray-800);
            border: 1px solid var(--gray-200);
            align-self: flex-start;
            border-bottom-left-radius: 2px;
        }

        .msg-time {
            font-size: 0.7rem;
            opacity: 0.7;
            margin-top: 0.25rem;
            text-align: right;
            display: block;
        }

        .chat-input-area {
            padding: 1rem;
            background: white;
            border-top: 1px solid var(--gray-200);
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .chat-input {
            flex: 1;
            padding: 1rem;
            border: 2px solid var(--gray-200);
            border-radius: 10px;
            font-size: 1rem;
            outline: none;
            transition: 0.3s;
        }

        .chat-input:focus {
            border-color: var(--primary);
        }

        .btn-send {
            background: var(--primary);
            color: white;
            border: none;
            padding: 1rem 1.5rem;
            border-radius: 10px;
            cursor: pointer;
            font-size: 1.1rem;
            transition: 0.3s;
        }

        .btn-send:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .typing-indicator {
            display: none;
            padding: 0.5rem 1rem;
            font-size: 0.8rem;
            color: var(--gray-500);
            font-style: italic;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <header>
        <div class="logo">
            <i class="fas fa-brain" style="color: var(--primary);"></i>
            <span style="font-weight:800; color: var(--gray-900); margin-left:8px;">MediMind Pro</span>
        </div>
        <div class="user-profile">
            <span>Welcome, <b><?= htmlspecialchars($_SESSION["name"]); ?></b></span>
        </div>
    </header>

    <div class="main-container">

        <!-- Sidebar -->
        <?php include "../assets/components/sidebar.html"; ?>

        <main class="content">
            <h1 class="page-title">AI Health Assistant</h1>
            <p class="page-subtitle">24/7 intelligent support for your health queries.</p>

            <div class="chat-container" style="margin-top: 2rem;">

                <div id="chatBox" class="chat-box"></div>

                <div id="typingIndicator" class="typing-indicator">
                    <i class="fas fa-circle-notch fa-spin"></i> Assistant is typing...
                </div>

                <div class="chat-input-area">
                    <input type="text" id="userMsg" class="chat-input" placeholder="Type your health question here..." onkeypress="handleEnter(event)">
                    <button onclick="sendMessage()" class="btn-send">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </div>

        </main>

    </div>

    <script>
        document.addEventListener("DOMContentLoaded", loadChatHistory);

        function handleEnter(e) {
            if (e.key === 'Enter') sendMessage();
        }

        async function loadChatHistory() {
            const chatBox = document.getElementById('chatBox');
            try {
                const res = await fetch('../backend/ai_chat.php');
                const messages = await res.json();

                chatBox.innerHTML = '';
                if (messages.length === 0) {
                    chatBox.innerHTML = `
                <div style="text-align:center; color:var(--gray-500); margin-top:2rem;">
                    <i class="fas fa-robot" style="font-size:3rem; opacity:0.2;"></i>
                    <p style="margin-top:1rem;">Start a conversation with your AI Health Assistant.</p>
                </div>
            `;
                } else {
                    messages.forEach(msg => {
                        appendMessage(msg.role, msg.content, msg.created_at);
                    });
                    scrollToBottom();
                }
            } catch (err) {
                console.error("Error loading chat:", err);
            }
        }

        function appendMessage(role, text, time) {
            const chatBox = document.getElementById('chatBox');
            const div = document.createElement('div');
            div.className = `message msg-${role}`;

            // Convert newlines to breaks for display
            const formattedText = text.replace(/\n/g, '<br>');

            div.innerHTML = `
        ${formattedText}
        <span class="msg-time">${time ? new Date(time).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}) : 'Just now'}</span>
    `;

            // Remove empty state if present
            const emptyState = chatBox.querySelector('div[style*="text-align:center"]');
            if (emptyState) emptyState.remove();

            chatBox.appendChild(div);
            scrollToBottom();
        }

        function scrollToBottom() {
            const chatBox = document.getElementById('chatBox');
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        async function sendMessage() {
            const input = document.getElementById('userMsg');
            const msg = input.value.trim();
            if (!msg) return;

            input.value = '';
            appendMessage('user', msg, null);

            const indicator = document.getElementById('typingIndicator');
            indicator.style.display = 'block';

            try {
                const response = await fetch('../backend/ai_chat.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        message: msg
                    })
                });

                const data = await response.json();
                indicator.style.display = 'none';

                if (data.error) {
                    appendMessage('assistant', "Error: " + data.error);
                } else {
                    appendMessage('assistant', data.reply);
                }

            } catch (err) {
                indicator.style.display = 'none';
                appendMessage('assistant', "Sorry, network error occurred.");
            }
        }
    </script>

</body>

</html>