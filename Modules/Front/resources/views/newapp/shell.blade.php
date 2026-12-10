<!doctype html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $seo['title'] ?? setting(\Modules\Setting\Enum\SettingKeyEnum::SITE_TITLE) ?? 'نوبت دهی' }}</title>
    @if (!empty($seo))
        <meta data-speciality-seo name="description" content="{{ $seo['description'] }}">
        <meta data-speciality-seo name="robots" content="{{ $seo['robots'] }}">
        <link data-speciality-seo rel="canonical" href="{{ $seo['canonical'] }}">
        <meta data-speciality-seo property="og:type" content="website">
        <meta data-speciality-seo property="og:locale" content="fa_IR">
        <meta data-speciality-seo property="og:title" content="{{ $seo['og_title'] }}">
        <meta data-speciality-seo property="og:description" content="{{ $seo['og_description'] }}">
        <meta data-speciality-seo property="og:url" content="{{ $seo['url'] }}">
        <meta data-speciality-seo name="twitter:card" content="{{ $seo['image'] ? 'summary_large_image' : 'summary' }}">
        <meta data-speciality-seo name="twitter:title" content="{{ $seo['og_title'] }}">
        <meta data-speciality-seo name="twitter:description" content="{{ $seo['og_description'] }}">
        @if ($seo['image'])
            <meta data-speciality-seo property="og:image" content="{{ $seo['image'] }}">
            <meta data-speciality-seo property="og:image:alt" content="{{ $seo['image_alt'] }}">
            <meta data-speciality-seo name="twitter:image" content="{{ $seo['image'] }}">
            <meta data-speciality-seo name="twitter:image:alt" content="{{ $seo['image_alt'] }}">
        @endif
        <script data-speciality-seo type="application/ld+json">{!! json_encode($seo['structured_data'], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ admin_asset('plugins/persiandate/persian-datepicker.min.css') }}">
    <script src="{{ admin_asset('plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ admin_asset('plugins/persiandate/persian-date.min.js') }}"></script>
    <script src="{{ admin_asset('plugins/persiandate/persian-datepicker.min.js') }}"></script>
    @vite(['resources/js/newapp/main.jsx'])
</head>

<body>
    {{-- داده اولیه تا اپ بدون یک رفت و برگشت اضافه بالا بیاید --}}
    <div id="newapp-root" data-bootstrap="{{ json_encode($bootstrap, JSON_UNESCAPED_UNICODE) }}"></div>

    <noscript>
        <div style="padding:32px;text-align:center;font-family:Vazirmatn,system-ui,sans-serif">
            برای استفاده از این سایت، لطفا جاوااسکریپت مرورگر خود را فعال کنید.
        </div>
    </noscript>
</body>

</html>
