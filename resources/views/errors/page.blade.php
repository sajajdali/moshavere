<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, follow">
    <title>{{ $status === 404 ? 'صفحه پیدا نشد' : 'خطای موقت سرور' }} | {{ $brand['name'] }}</title>
    <style>{!! file_get_contents(resource_path('css/error-pages.css')) !!}</style>
</head>
<body class="error-document">
    <main class="brand-error brand-error--standalone">
        <section class="brand-error__card" aria-labelledby="error-title">
            <a href="/" class="brand-error__brand" aria-label="صفحه اصلی {{ $brand['name'] }}">
                @if ($brand['logo'])
                    <img class="brand-error__logo" src="{{ $brand['logo'] }}" alt="لوگوی {{ $brand['name'] }}" onerror="this.hidden=true">
                @endif
                <span>{{ $brand['name'] }}</span>
            </a>
            <div class="brand-error__art" aria-hidden="true">
                <span class="brand-error__orbit"></span>
                <span class="brand-error__code">{{ $status === 404 ? '۴۰۴' : '۵۰۰' }}</span>
                <span class="brand-error__badge">{{ $status === 404 ? 'یک مسیر تازه پیدا کنیم' : 'کمی مکث، دوباره تلاش' }}</span>
            </div>
            <p class="brand-error__eyebrow">{{ $status === 404 ? 'این مسیر به مقصد نرسید' : 'یک وقفه کوتاه در مسیر' }}</p>
            <h1 id="error-title">{{ $status === 404 ? 'صفحه‌ای که دنبالش هستید پیدا نشد' : 'در حال حاضر مشکلی پیش آمده' }}</h1>
            <p class="brand-error__description">{{ $status === 404 ? 'ممکن است آدرس تغییر کرده باشد یا این صفحه دیگر در دسترس نباشد. از صفحه اصلی مسیرتان را ادامه دهید.' : 'در دریافت اطلاعات مشکلی پیش آمده است. لطفاً کمی بعد دوباره تلاش کنید.' }}</p>
            <div class="brand-error__actions">
                <a href="/" class="brand-error__primary">بازگشت به صفحه اصلی <span aria-hidden="true">←</span></a>
                @if ($status === 500)
                    <button type="button" class="brand-error__secondary" onclick="window.location.reload()">تلاش دوباره</button>
                @endif
            </div>
            <p class="brand-error__footnote">{{ $brand['name'] }} <span aria-hidden="true">·</span> همراه شما در ادامه مسیر</p>
        </section>
    </main>
</body>
</html>
