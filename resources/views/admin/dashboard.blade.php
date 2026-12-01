@extends('layout')
@section('title','لوحة الإدارة')
@section('content')
<section class="admin-area">
    <div class="admin-heading"><div><p class="kicker">كتب EGDR</p><h1>إدارة المنصة</h1></div><a href="{{ route('admin.password') }}">تغيير كلمة المرور</a></div>
    @include('admin.nav')
    <div class="admin-metrics">
        <article><span>إيراد مسجّل</span><strong>{{ number_format($revenuePiastres / 100, 2) }} ج.م.</strong></article>
        <article><span>عمليات الاقتناء</span><strong>{{ number_format($purchaseCount) }}</strong></article>
        <article><span>القرّاء</span><strong>{{ number_format($readerCount) }}</strong></article>
        <article><span>الكتب</span><strong>{{ number_format($bookCount) }}</strong></article>
    </div>
    <p class="admin-note">الإيراد يجمع المبالغ المسجّلة لعمليات الاقتناء غير التجريبية. العمليات التجريبية {{ $demoCount }}. لا توجد بوابة دفع مفعّلة حاليًا.</p>
    <div class="admin-heading"><h2>آخر العمليات</h2><a href="{{ route('admin.purchases') }}">عرض السجل كله</a></div>
    <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>الوقت</th><th>الكتاب</th><th>القناة</th><th>المبلغ</th></tr></thead><tbody>
        @forelse($latest as $row)<tr><td>{{ $row->created_at }}</td><td>{{ $row->title }}</td><td>{{ $row->channel }}</td><td>{{ number_format($row->amount_piastres / 100, 2) }} ج.م.</td></tr>
        @empty<tr><td colspan="4">لم تُسجّل عمليات اقتناء بعد.</td></tr>@endforelse
    </tbody></table></div>
</section>
@endsection
