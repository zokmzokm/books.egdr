@extends('layout')
@section('title','المنصة')
@section('content')
@if($term === '' && $books->isEmpty())
<section class="launch-hero" aria-labelledby="launch-title">
    <div class="launch-copy">
        <p class="launch-label">كتب <span lang="en">EGDR</span> · مكتبتك القادمة</p>
        <h1 id="launch-title">القراءة اللي ترجع لها في أي وقت.</h1>
        <p>نبني مكتبة عربية للكتب الرقمية: تختار الكتاب، ويظل في حسابك، وتكمل من آخر صفحة وصلت لها. أول إصداراتنا قيد التجهيز.</p>
        <a class="btn launch-cta" href="#how-it-works">اكتشف تجربة القراءة</a>
    </div>
    <div class="launch-visual" aria-hidden="true">
        <div class="reader-demo">
            <div class="reader-demo-top"><span>كتب <b lang="en">EGDR</b></span><span>مكتبتي</span></div>
            <div class="reader-demo-page">
                <span class="reader-demo-kicker">تجربة القراءة</span>
                <strong>اقرأ براحتك</strong>
                <span class="reader-demo-line long"></span>
                <span class="reader-demo-line"></span>
                <span class="reader-demo-line medium"></span>
                <span class="reader-demo-search">ابحث داخل الكتاب</span>
                <span class="reader-demo-progress">صفحتك محفوظة للعودة إليها</span>
            </div>
        </div>
    </div>
</section>
<section class="launch-steps" id="how-it-works" aria-labelledby="steps-title">
    <div class="section-head"><div><p class="kicker">تجربة بسيطة من البداية للنهاية</p><h2 id="steps-title">كل ما تحتاجه للقراءة، في مكان واحد.</h2></div></div>
    <div class="launch-step-grid">
        <article><span class="step-number">01</span><h3>اختر كتابك</h3><p>تصفّح الإصدارات المنشورة واعرف تفاصيل كل كتاب قبل شرائه.</p></article>
        <article><span class="step-number">02</span><h3>احتفظ به في مكتبتك</h3><p>بعد إتمام الشراء، يظهر الكتاب في حسابك وتستطيع الرجوع إليه وقتما تريد.</p></article>
        <article><span class="step-number">03</span><h3>اقرأ وابحث</h3><p>كمّل من آخر صفحة، وابحث عن كلمة أو موضوع داخل الكتاب الذي تملكه.</p></article>
    </div>
</section>
<section class="launch-status" aria-label="حالة المكتبة"><span class="status-mark" aria-hidden="true"></span><div><h2>نجهّز أول الكتب</h2><p>لم تُنشر كتب للبيع بعد. ستظهر هنا بمجرد جاهزيتها.</p></div></section>
@else
@if($term === '' && $books->isNotEmpty())
<section class="feature"><div><p class="kicker">اختيار المكتبة</p><h1>{{ $books->first()->title }}</h1><p>{{ $books->first()->description }}</p><a class="btn light" href="{{ route('book',$books->first()->slug) }}">اكتشف الكتاب</a></div><div class="featured-cover">@include('cover',['book'=>$books->first()])</div></section>
@endif
<section><div class="section-head"><h2>رفّ الكتب</h2><form class="finder" action="{{ route('catalog') }}"><input name="q" aria-label="ابحث بالعنوان أو التصنيف" placeholder="ابحث بالعنوان أو التصنيف" maxlength="120" value="{{ $term }}"><button>بحث</button></form></div>
<div class="grid">@forelse($books as $book)<a class="book-card" href="{{ route('book',$book->slug) }}">@include('cover')<div><small>{{ $book->category }}</small><h3>{{ $book->title }}</h3><p>{{ $book->description }}</p><b>{{ number_format($book->price_piastres/100, 0) }} ج.م.</b></div></a>@empty<p>لا توجد كتب مطابقة. <a href="{{ route('catalog') }}">عرض كل الكتب</a></p>@endforelse</div></section>
@endif
@endsection
