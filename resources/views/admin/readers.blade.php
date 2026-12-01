@extends('layout')
@section('title','القرّاء')
@section('content')
<section class="admin-area"><h1>القرّاء</h1>@include('admin.nav')
    <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>الاسم</th><th>البريد الإلكتروني</th><th>تاريخ التسجيل</th><th>الكتب المقتناة</th></tr></thead><tbody>
        @forelse($readers as $reader)<tr><td>{{ $reader->name }}</td><td dir="ltr">{{ $reader->email }}</td><td>{{ $reader->created_at }}</td><td>{{ $reader->purchase_count }}</td></tr>
        @empty<tr><td colspan="4">لم يسجّل قرّاء بعد.</td></tr>@endforelse
    </tbody></table></div>{{ $readers->links() }}
</section>
@endsection
