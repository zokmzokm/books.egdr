@extends('layout')
@section('title','الكتب')
@section('content')
<section class="admin-area"><div class="admin-heading"><h1>الكتب</h1><a class="btn" href="{{ route('admin.books.new') }}">أضف مسودة كتاب</a></div>@include('admin.nav')
    <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>الكتاب</th><th>الحالة</th><th>التصنيف</th><th>السعر</th><th>الاقتناء</th><th>الإيراد المسجّل</th><th>إدارة</th></tr></thead><tbody>
        @forelse($books as $book)<tr><td>{{ $book->title }}<small dir="ltr">{{ $book->slug }}</small></td><td>{{ $book->is_published ? 'منشور' : 'مسودة خاصة' }}</td><td>{{ $book->category }}</td><td>{{ number_format($book->price_piastres / 100, 2) }} ج.م.</td><td>{{ $book->purchase_count }}</td><td>{{ number_format($book->revenue_piastres / 100, 2) }} ج.م.</td><td><a href="{{ route('admin.books.edit',$book->id) }}">البيانات</a> @unless($book->is_published || $book->purchase_count)<a href="{{ route('admin.books.pages',$book->id) }}">الصفحات</a>@endunless</td></tr>
        @empty<tr><td colspan="7">لا توجد كتب بعد. يمكنك إضافة بيانات كتاب كمسودة خاصة.</td></tr>@endforelse
    </tbody></table></div>{{ $books->links() }}
</section>
@endsection
