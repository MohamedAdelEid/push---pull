@extends('layout')

@section('title', 'شات جماعي')

@section('styles')
<style>
    .chat-app {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .chat-header {
        background: #2d3748;
        color: #fff;
        padding: 16px 20px;
    }

    .chat-header h1 {
        color: #fff;
        font-size: 1.2rem;
        margin-bottom: 4px;
    }

    .chat-status {
        font-size: 0.85rem;
        color: #a0aec0;
    }

    .chat-status.connected {
        color: #68d391;
    }

    .join-screen {
        padding: 24px 20px;
    }

    .join-screen label {
        display: block;
        margin-bottom: 8px;
        color: #718096;
        font-size: 0.9rem;
    }

    .join-screen input {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e0;
        border-radius: 8px;
        font-size: 1rem;
        margin-bottom: 12px;
    }

    .join-screen button,
    .send-area button {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 8px;
        background: #4299e1;
        color: #fff;
        font-size: 1rem;
        cursor: pointer;
    }

    .join-screen button:hover,
    .send-area button:hover {
        background: #3182ce;
    }

    .chat-screen {
        display: none;
        flex-direction: column;
        height: 480px;
    }

    .chat-screen.active {
        display: flex;
    }

    .messages {
        flex: 1;
        overflow-y: auto;
        padding: 16px 20px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        background: #f7fafc;
    }

    .message {
        max-width: 85%;
        padding: 10px 14px;
        border-radius: 12px;
        line-height: 1.5;
        word-break: break-word;
    }

    .message.chat {
        background: #fff;
        border: 1px solid #e2e8f0;
        align-self: flex-start;
    }

    .message.chat.own {
        background: #ebf8ff;
        border-color: #bee3f8;
        align-self: flex-end;
    }

    .message .meta {
        font-size: 0.75rem;
        color: #718096;
        margin-bottom: 4px;
    }

    .message.empty {
        align-self: center;
        background: transparent;
        color: #a0aec0;
        font-size: 0.9rem;
        padding: 20px 0;
    }

    .send-area {
        display: flex;
        gap: 8px;
        padding: 14px 16px;
        border-top: 1px solid #e2e8f0;
        background: #fff;
    }

    .send-area input {
        flex: 1;
        padding: 12px 14px;
        border: 1px solid #cbd5e0;
        border-radius: 8px;
        font-size: 1rem;
    }

    .send-area button {
        width: auto;
        padding: 12px 20px;
        white-space: nowrap;
    }

    .send-area button:disabled {
        background: #a0aec0;
        cursor: not-allowed;
    }
</style>
@endsection

@section('content')
<div class="chat-app">
    <div class="chat-header">
        <h1>شات جماعي</h1>
        <div id="status" class="chat-status">غير متصل</div>
    </div>

    <div id="joinScreen" class="join-screen">
        <label for="username">اسمك في الشات</label>
        <input type="text" id="username" placeholder="مثال: محمد" maxlength="50" />
        <button id="joinBtn">دخول الشات</button>
    </div>

    <div id="chatScreen" class="chat-screen">
        <div id="messages" class="messages">
            @forelse ($messages as $msg)
                <div class="message chat" data-id="{{ $msg['id'] }}">
                    <div class="meta">{{ $msg['user'] ?? 'مجهول' }} • {{ $msg['time'] ?? '' }}</div>
                    <div>{{ $msg['text'] }}</div>
                </div>
            @empty
                <div class="message empty">لا توجد رسائل بعد</div>
            @endforelse
        </div>

        <div class="send-area">
            <input type="text" id="msgInput" placeholder="اكتب رسالتك..." disabled />
            <button id="sendBtn" disabled>إرسال</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.15.3/dist/echo.iife.js"></script>
<script>
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;
    const WS_PORT = {{ config('broadcasting.connections.pusher.options.port') }};
    const PUSHER_KEY = '{{ config('broadcasting.connections.pusher.key') }}';
    const PUSHER_CLUSTER = '{{ config('broadcasting.connections.pusher.options.cluster') }}';
    const SEND_URL = '{{ url('/api/chat/messages') }}';

    const joinScreen = document.getElementById('joinScreen');
    const chatScreen = document.getElementById('chatScreen');
    const messagesBox = document.getElementById('messages');
    const statusEl = document.getElementById('status');
    const usernameInput = document.getElementById('username');
    const msgInput = document.getElementById('msgInput');
    const joinBtn = document.getElementById('joinBtn');
    const sendBtn = document.getElementById('sendBtn');

    let myUsername = '';
    let lastId = {{ $lastId }};
    let echo = null;

    function setStatus(text, connected) {
        statusEl.textContent = text;
        statusEl.classList.toggle('connected', connected);
    }

    function showChatScreen() {
        joinScreen.style.display = 'none';
        chatScreen.classList.add('active');
        msgInput.disabled = false;
        sendBtn.disabled = false;
        msgInput.focus();
    }

    function disableChat() {
        msgInput.disabled = true;
        sendBtn.disabled = true;
    }

    function removeEmptyState() {
        const empty = messagesBox.querySelector('.empty');
        if (empty) empty.remove();
    }

    function appendMessage(msg) {
        const id = Number(msg.id);
        if (!id || id <= lastId) return;
        lastId = id;

        removeEmptyState();

        const div = document.createElement('div');
        const isOwn = msg.user === myUsername;
        div.className = 'message chat' + (isOwn ? ' own' : '');
        div.dataset.id = msg.id;

        const meta = document.createElement('div');
        meta.className = 'meta';
        meta.textContent = (msg.user || 'مجهول') + ' • ' + msg.time;

        const text = document.createElement('div');
        text.textContent = msg.text;

        div.appendChild(meta);
        div.appendChild(text);
        messagesBox.appendChild(div);
        messagesBox.scrollTop = messagesBox.scrollHeight;
    }

    function connectWebSocket() {
        if (echo) return;

        window.Pusher = Pusher;

        echo = new Echo({
            broadcaster: 'pusher',
            key: PUSHER_KEY,
            cluster: PUSHER_CLUSTER || 'mt1',
            wsHost: window.location.hostname,
            wsPort: WS_PORT,
            wssPort: WS_PORT,
            forceTLS: false,
            encrypted: false,
            disableStats: true,
            enabledTransports: ['ws', 'wss'],
        });

        echo.connector.pusher.connection.bind('connected', function () {
            setStatus('متصل', true);

            echo.channel('chat').listen('.message.sent', function (e) {
                appendMessage(e.message);
            });
        });

        echo.connector.pusher.connection.bind('disconnected', function () {
            setStatus('انقطع الاتصال', false);
            disableChat();
        });

        echo.connector.pusher.connection.bind('error', function () {
            setStatus('خطأ — شغّل php artisan websockets:serve', false);
        });
    }

    function joinChat() {
        myUsername = usernameInput.value.trim();
        if (!myUsername) {
            alert('من فضلك اكتب اسمك');
            return;
        }

        sessionStorage.setItem('chat_username', myUsername);
        showChatScreen();
        connectWebSocket();
    }

    async function sendMessage() {
        const text = msgInput.value.trim();
        if (!text || !myUsername) return;

        sendBtn.disabled = true;

        try {
            const response = await fetch(SEND_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ text: text, user: myUsername }),
            });

            if (response.ok) {
                msgInput.value = '';
                msgInput.focus();
            }
        } finally {
            sendBtn.disabled = false;
        }
    }

    joinBtn.addEventListener('click', joinChat);
    sendBtn.addEventListener('click', sendMessage);

    usernameInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') joinChat();
    });

    msgInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') sendMessage();
    });

    const savedName = sessionStorage.getItem('chat_username');
    if (savedName) {
        usernameInput.value = savedName;
        myUsername = savedName;
        joinChat();
    }
</script>
@endsection
