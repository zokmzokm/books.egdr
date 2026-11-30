@extends('layout')
@section('title','بحث داخل الكتاب')
@section('content')<section class="reading"><p class="kicker">{{ $book->title }}</p><h1>بحث داخل الكتاب</h1>@include('book-search')
@forelse($matches as $match)<a class="result" href="{{ route('page',[$book->slug,$match->number]) }}"><b>{{ $match->topic }}</b><span>صفحة {{ $match->number }}</span></a>@empty<p>لا توجد صفحات مطابقة. جرّب كلمة أخرى.</p>@endforelse
@if($matches instanceof \Illuminate\Pagination\LengthAwarePaginator)<nav class="pager">@if($matches->previousPageUrl())<a href="{{ $matches->previousPageUrl() }}">نتائج سابقة</a>@endif @if($matches->nextPageUrl())<a href="{{ $matches->nextPageUrl() }}">نتائج تالية</a>@endif</nav>@endif
<a href="{{ route('page',[$book->slug,$purchase->last_page]) }}">العودة للقراءة</a></section>@endsection
