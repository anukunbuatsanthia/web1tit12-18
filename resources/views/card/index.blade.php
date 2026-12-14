@extends('layouts.app')

@section('title', 'สร้างการ์ดอวยพรปีใหม่')

@section('content')
    <section class="creator-layout">
        <div class="creator-copy">
            <p class="eyebrow"><span class="eyebrow-line"></span> A NEW YEAR, A NEW WISH</p>
            <h1>เริ่มปีใหม่<br><span>ด้วยคำอวยพรจากใจ</span></h1>
            <p class="hero-description">ส่งความสุขและคำอวยพรดี ๆ ให้คนสำคัญ ต้อนรับปี 2027 ด้วยการ์ดใบพิเศษที่ทำขึ้นเพื่อเขาโดยเฉพาะ</p>
            <div class="creator-note">
                <span class="note-icon" aria-hidden="true">✦</span>
                <span>เริ่มต้นปีใหม่ ด้วยความรู้สึกดี ๆ</span>
            </div>
        </div>

        <div class="form-card">
            <div class="form-card-heading">
                <div>
                    <p class="section-kicker">สวัสดีปี 2027</p>
                    <h2>การ์ดปีใหม่นี้…ถึงใครนะ?</h2>
                </div>
                <span class="form-step">01 <span>/ 01</span></span>
            </div>

            <form class="card-form" action="{{ route('card.show') }}" method="get">
                <div class="field-group">
                    <label for="to">ส่งถึง</label>
                    <input id="to" type="text" name="to" value="{{ old('to') }}" placeholder="ชื่อคนพิเศษของคุณ" maxlength="255" autocomplete="off" required>
                    @error('to')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field-group">
                    <label for="from">จาก</label>
                    <input id="from" type="text" name="from" value="{{ old('from') }}" placeholder="ชื่อของคุณ" maxlength="255" autocomplete="off" required>
                    @error('from')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field-group">
                    <div class="label-row">
                        <label for="wish">คำอวยพร</label>
                        <span class="optional-note">เขียนคำอวยพรปีใหม่</span>
                    </div>
                    <textarea id="wish" name="wish" rows="4" maxlength="1000" placeholder="ขอให้ปีใหม่นี้เต็มไปด้วยความสุข..." required>{{ old('wish') }}</textarea>
                    @error('wish')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <button class="primary-button" type="submit">
                    <span>สร้างการ์ดของฉัน</span>
                    <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M4.2 10h11.6m0 0-4.8-4.8m4.8 4.8-4.8 4.8" />
                    </svg>
                </button>
                <p class="form-footnote"><span aria-hidden="true">✦</span> ส่งต่อคำอวยพรดี ๆ ต้อนรับปีใหม่</p>
            </form>
        </div>

        <aside class="sample-card" aria-label="ตัวอย่างการ์ดอวยพร">
            <span class="sample-orbit sample-orbit-one" aria-hidden="true"></span>
            <span class="sample-orbit sample-orbit-two" aria-hidden="true"></span>
            <div class="sample-card-inner">
                <span class="sample-card-label">HAPPY NEW YEAR 2027</span>
                <span class="sample-flower" aria-hidden="true">✦</span>
                <p>ขอให้เป็น<br>ปีที่ยอดเยี่ยม</p>
                <span class="sample-card-rule"></span>
                <span class="sample-card-signature">สวัสดีปีใหม่</span>
            </div>
            <span class="sample-sticker" aria-hidden="true">✧</span>
        </aside>
    </section>
@endsection
