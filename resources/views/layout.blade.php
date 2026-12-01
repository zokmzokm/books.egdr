<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fcfaf5">
    <title>@yield('title','متجر الكتب') · كتب EGDR</title>
    <link rel="stylesheet" href="{{ asset('library.css') }}">
</head>
<body>
@php($readerApp = \App\Support\ReaderApp::is(request()))
<a class="skip" href="#main">انتقل للمحتوى</a>
<header><nav class="wrap" aria-label="التنقل الرئيسي">
    <a class="brand" href="{{ $readerApp ? route('reader.app') : route('catalog') }}"><i aria-hidden="true"></i><b>كتب</b><small lang="en">EGDR</small></a>
    <div class="navlinks">
        @unless($readerApp)<a href="{{ route('catalog') }}" @if(request()->routeIs('catalog','book')) aria-current="page" @endif>المتجر</a>@endunless
        <a href="{{ route('library') }}" @if(request()->routeIs('library','page','search')) aria-current="page" @endif>مكتبتي</a>
        @auth @if(auth()->user()->is_admin && !$readerApp)<a href="{{ route('admin') }}">الإدارة</a>@endif @endauth
        @auth<form method="post" action="{{ route('logout') }}">@csrf<button class="quiet">خروج</button></form>
        @else<a class="nav-cta" href="{{ route('login') }}">دخول</a>@endauth
    </div>
</nav></header>
<main id="main" class="wrap">
    @if(session('notice'))<p class="notice" role="status">{{ session('notice') }}</p>@endif
    @if($errors->any() && !request()->routeIs('login','register'))<div class="notice" role="alert">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
    @yield('content')
</main>
<footer class="wrap"><span>كتب <b lang="en">EGDR</b></span><a href="{{ route('library') }}">العودة إلى مكتبتي</a></footer>
</body></html>
