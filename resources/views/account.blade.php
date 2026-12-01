@extends('layout')
@section('title',$register?'إنشاء حساب':'تسجيل الدخول')
@section('content')
<section class="account">
    <h1>{{ $register?'إنشاء حساب':'أهلًا بعودتك' }}</h1>
    <form method="post" action="{{ $register ? route('register') : route('login') }}">
        @csrf
        <input type="hidden" name="book" value="{{ old('book',request('book')) }}">
        @if($register)
            <label>اسم القارئ<input name="name" autocomplete="name" value="{{ old('name') }}" maxlength="100" required @error('name') aria-invalid="true" aria-describedby="name-error" @enderror></label>
            @error('name')<p id="name-error" class="field-error" role="alert">{{ $message }}</p>@enderror
        @endif
        <label>{{ $register?'البريد الإلكتروني':'البريد الإلكتروني أو اسم الدخول' }}<input name="email" type="{{ $register?'email':'text' }}" dir="ltr" autocomplete="username" value="{{ old('email') }}" required @error('email') aria-invalid="true" aria-describedby="email-error" @enderror></label>
        @error('email')<p id="email-error" class="field-error" role="alert">{{ $message }}</p>@enderror
        <label>كلمة المرور<input type="password" name="password" dir="ltr" autocomplete="{{ $register?'new-password':'current-password' }}" required @error('password') aria-invalid="true" aria-describedby="password-error" @enderror></label>
        @error('password')<p id="password-error" class="field-error" role="alert">{{ $message }}</p>@enderror
        @if($register)<label>تأكيد كلمة المرور<input type="password" dir="ltr" name="password_confirmation" autocomplete="new-password" required></label>@endif
        <button>{{ $register?'أنشئ حسابي':'تسجيل الدخول' }}</button>
    </form>
    @unless(\App\Support\ReaderApp::is(request()))<p><a href="{{ route($register?'login':'register',['book'=>request('book')]) }}">{{ $register?'عندي حساب بالفعل':'إنشاء حساب جديد' }}</a></p>@endunless
</section>
@endsection
