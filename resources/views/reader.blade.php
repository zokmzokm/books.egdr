@extends('layout')
@section('title',$book->title)
@section('content')
<section class="reading"><div class="section-head"><a href="{{ route('library') }}">مكتبتي</a>@include('book-search')</div><article class="paper"><p class="kicker">{{ $book->title }}</p><h1>{{ $page->topic }}</h1><div class="body-text"><span class="watermark" aria-hidden="true">{{ substr($purchase->reference,0,8) }}</span>{{ $page->body }}</div><small>مرجع النسخة · {{ substr($purchase->reference,0,8) }}</small></article>
<nav class="pager">@if($page->number>1)<a class="btn" href="{{ route('page',[$book->slug,$page->number-1]) }}">السابق</a>@endif<span>صفحة {{ $page->number }} من {{ $total }}</span>@if($page->number<$total)<a class="btn" href="{{ route('page',[$book->slug,$page->number+1]) }}">التالي</a>@endif</nav></section>
@endsection
