@extends('layout')
@section('content')
@if($term === '' && $books->isNotEmpty())
<section class="feature"><div><p class="kicker">اختيار المكتبة</p><h1>{{ $books->first()->title }}</h1><p>{{ $books->first()->description }}</p><a class="btn light" href="{{ route('book',$books->first()->slug) }}">اكتشف الكتاب</a></div><div class="featured-cover">@include('cover',['book'=>$books->first()])</div></section>
@endif
<section><div class="section-head"><h2>رفّ الكتب</h2><form class="finder" action="{{ route('catalog') }}"><input name="q" aria-label="ابحث بالعنوان أو التصنيف" placeholder="ابحث بالعنوان أو التصنيف" maxlength="120" value="{{ $term }}"><button>بحث</button></form></div>
<div class="grid">@forelse($books as $book)<a class="book-card" href="{{ route('book',$book->slug) }}">@include('cover')<div><small>{{ $book->category }}</small><h3>{{ $book->title }}</h3><p>{{ $book->description }}</p><b>{{ number_format($book->price_piastres/100, 0) }} ج.م.</b></div></a>@empty<p>لا توجد كتب مطابقة. <a href="{{ route('catalog') }}">عرض كل الكتب</a></p>@endforelse</div></section>
@endsection
