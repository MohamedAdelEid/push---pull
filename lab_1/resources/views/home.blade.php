@extends('layout')

@section('title', 'الرئيسية')

@section('content')
    <h1>Push & Pull Labs</h1>
    <p class="subtitle">Lab 1: Polling &nbsp;|&nbsp; Lab 2: WebSocket</p>

    <h2 style="margin-bottom: 12px; color: #2d3748;">Lab 1 — Pull (العميل يسحب البيانات)</h2>

    <div class="card">
        <h2>Short Polling</h2>
        <p style="margin: 12px 0 16px; color: #4a5568;">
            العميل يرسل طلب AJAX كل ثانيتين للتحقق من وجود رسائل جديدة.
        </p>
        <a href="{{ url('/short-polling') }}" style="color: #4299e1;">ابدأ التجربة &larr;</a>
    </div>

    <div class="card">
        <h2>Long Polling</h2>
        <p style="margin: 12px 0 16px; color: #4a5568;">
            العميل يرسل طلباً والسيرفر يبقي الاتصال مفتوحاً حتى تصل رسالة جديدة أو ينتهي الوقت.
        </p>
        <a href="{{ url('/long-polling') }}" style="color: #4299e1;">ابدأ التجربة &larr;</a>
    </div>

    <h2 style="margin: 28px 0 12px; color: #2d3748;">Lab 2 — Push (السيرفر يدفع البيانات)</h2>

    <div class="card">
        <h2>WebSocket — شات جماعي</h2>
        <p style="margin: 12px 0 16px; color: #4a5568;">
            اتصال دائم بين المتصفح والسيرفر. لما أي حد يبعت رسالة، السيرفر يدفعها لكل المتصلين فوراً.
        </p>
        <a href="{{ url('/websocket') }}" style="color: #4299e1;">ابدأ الشات الجماعي &larr;</a>
    </div>
@endsection
