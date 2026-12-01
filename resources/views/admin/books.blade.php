@extends('layout')
@section('title','الكتب')
@section('content')
<section class="admin-area"><h1>الكتب</h1>@include('admin.nav')
    <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>الكتاب</th><th>التصنيف</th><th>السعر</th><th>الاقتناء</th><th>الإيراد المسجّل</th></tr></thead><tbody>
        @forelse($books as $book)<tr><td>{{ $book->title }}<small dir="ltr">{{ $book->slug }}</small></td><td>{{ $book->category }}</td><td>{{ number_format($book->price_piastres / 100, 2) }} ج.م.</td><td>{{ $book->purchase_count }}</td><td>{{ number_format($book->revenue_piastres / 100, 2) }} ج.م.</td></tr>
        @empty<tr><td colspan="5">الكتالوج فارغ. إضافة الكتب ستكون بعد اعتماد المحتوى.</td></tr>@endforelse
    </tbody></table></div>{{ $books->links() }}
</section>
@endsection
