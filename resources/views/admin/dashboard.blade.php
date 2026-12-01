@extends('layout')
@section('title','لوحة الإدارة')
@section('content')
<section class="account">
    <h1>لوحة الإدارة</h1>
    <p>الكتب {{ $bookCount }} · القرّاء {{ $readerCount }} · عمليات الاقتناء {{ $purchaseCount }}</p>
    <p><a href="{{ route('admin.password') }}">تغيير كلمة المرور</a></p>
</section>
@endsection
