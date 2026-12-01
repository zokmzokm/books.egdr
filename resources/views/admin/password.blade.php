@extends('layout')
@section('title','تغيير كلمة مرور الإدارة')
@section('content')
<section class="account">
    <h1>تغيير كلمة مرور الإدارة</h1>
    <p>اختَر كلمة مرور جديدة قبل استخدام لوحة الإدارة.</p>
    <form method="post" action="{{ route('admin.password.update') }}">
        @csrf
        <label>كلمة المرور الحالية<input type="password" name="current_password" autocomplete="current-password" required></label>
        <label>كلمة المرور الجديدة<input type="password" name="password" autocomplete="new-password" minlength="6" required></label>
        <label>تأكيد كلمة المرور<input type="password" name="password_confirmation" autocomplete="new-password" minlength="6" required></label>
        <p>٦ أحرف أو أرقام على الأقل.</p>
        <button>حفظ كلمة المرور</button>
    </form>
</section>
@endsection
