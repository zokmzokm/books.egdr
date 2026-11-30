@extends('layout')
@section('title','مكتبتي')
@section('content')
<section><h1>مكتبتي</h1>@forelse($books as $book)<article class="shelf">@include('cover')<div><small>{{ $book->category }}</small><h2>{{ $book->title }}</h2><p>موضع القراءة · صفحة {{ $book->last_page }}</p><form method="post" action="{{ route('open',$book->slug) }}">@csrf<button>افتح الكتاب</button></form></div></article>@empty<div class="empty"><h2>رفّك لسه فاضي</h2><p>أول كتاب تشتريه هتلاقيه هنا.</p><a class="btn" href="{{ route('catalog') }}">تصفّح الكتب</a></div>@endforelse</section>
@endsection
