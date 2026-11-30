@extends('layout')
@section('title',$book->title)
@section('content')
<section class="detail">@include('cover')<div><p class="kicker">{{ $book->category }}</p><h1>{{ $book->title }}</h1><p>{{ $book->description }}</p><p class="price">{{ $book->price_piastres/100 }} ج.م.</p>
@if($owned)<form action="{{ route('open',$book->slug) }}" method="post">@csrf<button>متابعة القراءة</button></form>
@elseif(auth()->guest())<a class="btn" href="{{ route('login',['book'=>$book->slug]) }}">سجّل الدخول للشراء</a>
@elseif($demo)<form method="post" action="{{ route('checkout',$book->slug) }}">@csrf<p>شراء تجريبي بدون خصم. يُضاف الكتاب إلى مكتبتك على هذا الحساب.</p><button>تأكيد الشراء التجريبي</button></form>
@else<p>الشراء غير متاح حاليًا.</p>@endif</div></section>
@endsection
