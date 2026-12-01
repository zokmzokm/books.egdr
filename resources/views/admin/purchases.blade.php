@extends('layout')
@section('title','المحاسبة')
@section('content')
<section class="admin-area">
    <h1>المحاسبة</h1>
    @include('admin.nav')
    <form class="admin-filters" method="get" action="{{ route('admin.purchases') }}">
        <label>من تاريخ<input type="date" name="from" value="{{ $filters['from'] ?? '' }}"></label>
        <label>إلى تاريخ<input type="date" name="to" value="{{ $filters['to'] ?? '' }}"></label>
        <label>قناة العملية<input name="channel" value="{{ $filters['channel'] ?? '' }}" placeholder="مثل demo" maxlength="30"></label>
        <button>تطبيق</button><a href="{{ route('admin.purchases') }}">مسح الفلتر</a>
    </form>
    <div class="admin-metrics">
        <article><span>إيراد الفترة</span><strong>{{ number_format($revenuePiastres / 100, 2) }} ج.م.</strong></article>
        <article><span>عدد العمليات</span><strong>{{ number_format($count) }}</strong></article>
        <article><span>منها تجريبية</span><strong>{{ number_format($demoCount) }}</strong></article>
    </div>
    <p class="admin-note">يعرض السجل عمليات الاقتناء المسجّلة. إيراد الفترة يستبعد قناة demo. تفعيل الدفع والتسويات والاسترداد يحتاج ربط بوابة الدفع.</p>
    <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>التاريخ</th><th>المرجع</th><th>القارئ</th><th>الكتاب</th><th>القناة</th><th>المبلغ</th></tr></thead><tbody>
        @forelse($rows as $row)<tr><td>{{ $row->created_at }}</td><td dir="ltr">{{ $row->reference }}</td><td>{{ $row->name }}<small dir="ltr">{{ $row->email }}</small></td><td>{{ $row->title }}</td><td>{{ $row->channel }}</td><td>{{ number_format($row->amount_piastres / 100, 2) }} ج.م.</td></tr>
        @empty<tr><td colspan="6">لا توجد عمليات في الفترة المحددة.</td></tr>@endforelse
    </tbody></table></div>
    {{ $rows->links() }}
</section>
@endsection
