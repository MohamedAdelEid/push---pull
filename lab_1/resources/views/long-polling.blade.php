@extends('layout')

@section('title', 'Long Polling')

@section('content')
    <h1>Long Polling</h1>
    <p class="subtitle">طلب AJAX واحد يبقى مفتوحاً حتى تصل رسالة</p>

    <div class="card">
        <div id="status" class="status waiting">في انتظار اتصال...</div>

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
    let active = true;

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

    function longPoll() {
        if (!active) return;

        statusEl.className = 'status waiting';
        statusEl.textContent = 'الاتصال مفتوح - في انتظار رسائل...';

        const xhr = new XMLHttpRequest();
        xhr.open('GET', '/api/long-poll?last_id=' + lastId);
        xhr.onload = function () {
            if (xhr.status === 200) {
                const data = JSON.parse(xhr.responseText);
                renderMessages(data.messages);
                statusEl.className = 'status active';
                statusEl.textContent = 'تم الاستلام - إعادة الاتصال...';
            }
            longPoll();
        };
        xhr.onerror = function () {
            statusEl.textContent = 'خطأ في الاتصال - إعادة المحاولة...';
            setTimeout(longPoll, 2000);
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

    longPoll();
</script>
@endsection
