<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f8f5ef">
    <title>@yield('title', 'ส่งใจ — การ์ดอวยพรออนไลน์')</title>
    @fonts
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body>
    <div class="site-shell">
        <header class="site-header">
            <a class="brand" href="{{ route('card.index') }}" aria-label="ส่งใจ — หน้าสร้างการ์ด">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M20.8 4.6a5.4 5.4 0 0 0-7.6 0L12 5.8l-1.2-1.2a5.4 5.4 0 0 0-7.6 7.6l1.2 1.2L12 21l7.6-7.6 1.2-1.2a5.4 5.4 0 0 0 0-7.6Z" />
                    </svg>
                </span>
                <span>ส่งใจ<span class="brand-period">.</span></span>
            </a>
            <span class="header-note"><span class="status-dot"></span> เริ่มปีใหม่ด้วยคำอวยพรดี ๆ</span>
        </header>

        <main class="site-main grid place-items-center">
            @yield('content')
        </main>

        <footer class="site-footer">
            <span>ขอให้ปีใหม่นี้เต็มไปด้วยเรื่องดี ๆ</span>
            <span class="footer-sparkle" aria-hidden="true">✳</span>
        </footer>
    </div>
</body>
</html>
