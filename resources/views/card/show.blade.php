@extends('layouts.app')

@section('title', 'การ์ดถึง' . $to)

@section('content')
    <section class="result-page">
        <p class="eyebrow result-eyebrow"><span class="eyebrow-line"></span> HAPPY NEW YEAR 2027</p>
        <div class="greeting-card">
            <span class="card-corner card-corner-top" aria-hidden="true">✦</span>
            <span class="card-corner card-corner-bottom" aria-hidden="true">✧</span>
            <div class="greeting-card-content">
                <span class="greeting-seal" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M20.8 4.6a5.4 5.4 0 0 0-7.6 0L12 5.8l-1.2-1.2a5.4 5.4 0 0 0-7.6 7.6l1.2 1.2L12 21l7.6-7.6 1.2-1.2a5.4 5.4 0 0 0 0-7.6Z" />
                    </svg>
                </span>
                <p class="greeting-to">การ์ดถึง {{ $to }}</p>
                <h1>เริ่มต้นปีใหม่<br>ด้วยรอยยิ้ม<span>!</span></h1>
                <span class="greeting-divider" aria-hidden="true"><span>✦</span></span>
                <p class="greeting-wish">{{ $wish }}</p>
                <p class="greeting-from">จาก {{ $from }}</p>
            </div>
        </div>
        <a class="back-link" href="{{ route('card.index') }}">
            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M15.8 10H4.2m0 0L9 5.2M4.2 10 9 14.8" />
            </svg>
            สร้างการ์ดอีกใบ
        </a>
    </section>
@endsection
