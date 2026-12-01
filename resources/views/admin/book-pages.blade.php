@extends('layout')
@section('title','صفحات '.$book->title)
@section('content')
<section class="admin-area">
    <p><a href="{{ route('admin.books') }}">العودة إلى الكتب</a></p>
    <div class="admin-heading"><div><p class="kicker">مسودة خاصة · {{ $book->title }}</p><h1>صفحات الكتاب</h1></div><a class="btn" href="{{ route('admin.books.pages.new',$book->id) }}">أضف صفحة</a></div>
    @include('admin.nav')
    <p class="admin-note">{{ $pages->total() }} صفحة محفوظة. لا تظهر المسودة في المتجر، وتعديل الصفحات يتوقف إذا نُشر الكتاب أو وُجدت له مشتريات.</p>
    <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>رقم الصفحة</th><th>عنوان الصفحة</th><th>إدارة</th></tr></thead><tbody>
        @forelse($pages as $page)<tr><td>{{ $page->number }}</td><td>{{ $page->topic }}</td><td><a href="{{ route('admin.books.pages.edit',[$book->id,$page->id]) }}">تعديل الصفحة</a></td></tr>
        @empty<tr><td colspan="3">لا توجد صفحات بعد. أضف أول صفحة للمسودة.</td></tr>@endforelse
    </tbody></table></div>
    {{ $pages->links() }}
</section>
@endsection
