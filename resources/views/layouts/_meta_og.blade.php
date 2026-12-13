@php
    $metaTitle = $ogTitle ?? 'مسابقة المثقف الأول';
    $metaDescription = $ogDescription ?? 'المسابقة الثقافية — فريق اتحاد العوابي الرياضي الثقافي';
    $metaImage = url('logo.png');
@endphp

<meta name="description" content="{{ $metaDescription }}">
<meta property="og:type" content="website">
<meta property="og:locale" content="ar_OM">
<meta property="og:site_name" content="مسابقة المثقف الأول">
<meta property="og:title" content="{{ $metaTitle }}">
<meta property="og:description" content="{{ $metaDescription }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ $metaImage }}">
<meta property="og:image:secure_url" content="{{ $metaImage }}">
<meta property="og:image:type" content="image/png">
<meta property="og:image:width" content="564">
<meta property="og:image:height" content="623">
<meta property="og:image:alt" content="شعار مسابقة المثقف الأول">

<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="{{ $metaTitle }}">
<meta name="twitter:description" content="{{ $metaDescription }}">
<meta name="twitter:image" content="{{ $metaImage }}">

<link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
<link rel="apple-touch-icon" href="{{ asset('logo.png') }}">
