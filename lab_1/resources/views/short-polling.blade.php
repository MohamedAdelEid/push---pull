@extends('layout')

@section('title', 'Short Polling')

@section('content')
    <h1>Short Polling</h1>
    <p class="subtitle">طلب AJAX متكرر كل 2 ثانية</p>

    <div class="card">
        <div id="status" class="status active">يعمل - ينتظر رسائل جديدة</div>

        <div class="form-row">
            <input type="text" id="messageInput" placeholder="اكتب رسالة...">
            <button id="sendBtn">إرسال</button>
        </div>

        <ul id="messages">
            <li class="empty">لا توجد رسائل بعد</li>
        </ul>
    </div>
@endsection

@section('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const messagesEl = document.getElementById('messages');
    const statusEl = document.getElementById('status');
    let lastId = 0;
    let polling = null;

    function renderMessages(messages) {
        if (messages.length === 0) return;

        const empty = messagesEl.querySelector('.empty');
        if (empty) empty.remove();

        messages.forEach(function (msg) {
            const li = document.createElement('li');
            li.innerHTML = msg.text + '<span class="msg-time">' + msg.time + '</span>';
            messagesEl.appendChild(li);
            lastId = msg.id;
        });

        messagesEl.scrollTop = messagesEl.scrollHeight;
    }

    function shortPoll() {
        const xhr = new XMLHttpRequest();
        xhr.open('GET', '/api/short-poll?last_id=' + lastId);
        xhr.onload = function () {
            if (xhr.status === 200) {
                const data = JSON.parse(xhr.responseText);
                renderMessages(data.messages);
            }
            statusEl.textContent = 'يعمل - آخر فحص: ' + new Date().toLocaleTimeString('ar-EG');
        };
        xhr.send();
    }

    function sendMessage() {
        const input = document.getElementById('messageInput');
        const text = input.value.trim();
        if (!text) return;

        const xhr = new XMLHttpRequest();
        xhr.open('POST', '/api/messages');
        xhr.setRequestHeader('Content-Type', 'application/json');
        xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
        xhr.onload = function () {
            if (xhr.status === 200) {
                input.value = '';
                renderMessages([JSON.parse(xhr.responseText)]);
            }
        };
        xhr.send(JSON.stringify({ text: text }));
    }

    document.getElementById('sendBtn').addEventListener('click', sendMessage);
    document.getElementById('messageInput').addEventListener('keypress', function (e) {
        if (e.key === 'Enter') sendMessage();
    });

    polling = setInterval(shortPoll, 2000);
    shortPoll();
</script>
@endsection
