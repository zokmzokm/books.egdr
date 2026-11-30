@extends('layout')
@section('title',$register?'إنشاء حساب':'تسجيل الدخول')
@section('content')<section class="account"><h1>{{ $register?'إنشاء حساب':'أهلًا بعودتك' }}</h1><form method="post" action="{{ $register ? route('register') : route('login') }}">@csrf
<input type="hidden" name="book" value="{{ old('book',request('book')) }}">
@if($register)<label>اسم القارئ<input name="name" autocomplete="name" value="{{ old('name') }}" maxlength="100" required></label>@endif
<label>البريد الإلكتروني<input name="email" type="email" dir="ltr" autocomplete="email" value="{{ old('email') }}" required></label>
<label>كلمة المرور<input type="password" name="password" dir="ltr" autocomplete="{{ $register?'new-password':'current-password' }}" required></label>
@if($register)<label>تأكيد كلمة المرور<input type="password" dir="ltr" name="password_confirmation" autocomplete="new-password" required></label>@endif
<button>{{ $register?'أنشئ حسابي':'تسجيل الدخول' }}</button></form><p><a href="{{ route($register?'login':'register',['book'=>request('book')]) }}">{{ $register?'عندي حساب بالفعل':'إنشاء حساب جديد' }}</a></p></section>@endsection
