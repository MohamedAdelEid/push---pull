<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Lab 1</title>
    @yield('styles')
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f0f4f8; color: #1a202c; line-height: 1.6; }
        .container { max-width: 800px; margin: 40px auto; padding: 0 20px; }
        h1 { margin-bottom: 8px; color: #2d3748; }
        .subtitle { color: #718096; margin-bottom: 24px; }
        nav { margin-bottom: 24px; }
        nav a { color: #4299e1; text-decoration: none; margin-left: 16px; }
        nav a:hover { text-decoration: underline; }
        .card { background: #fff; border-radius: 8px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .form-row { display: flex; gap: 10px; margin-bottom: 20px; }
        input[type="text"] { flex: 1; padding: 10px 14px; border: 1px solid #cbd5e0; border-radius: 6px; font-size: 15px; }
        button { padding: 10px 20px; background: #4299e1; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 15px; }
        button:hover { background: #3182ce; }
        .status { padding: 8px 12px; border-radius: 6px; font-size: 14px; margin-bottom: 16px; }
        .status.active { background: #c6f6d5; color: #22543d; }
        .status.waiting { background: #fefcbf; color: #744210; }
        #messages { list-style: none; max-height: 400px; overflow-y: auto; }
        #messages li { padding: 12px; border-bottom: 1px solid #edf2f7; }
        #messages li:last-child { border-bottom: none; }
        .msg-time { color: #a0aec0; font-size: 13px; margin-left: 8px; }
        .empty { color: #a0aec0; text-align: center; padding: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <nav>
            <a href="{{ url('/') }}">الرئيسية</a>
            <a href="{{ url('/short-polling') }}">Short Polling</a>
            <a href="{{ url('/long-polling') }}">Long Polling</a>
            <a href="{{ url('/websocket') }}">WebSocket Chat</a>
        </nav>
        @yield('content')
    </div>
    @yield('scripts')
</body>
</html>
