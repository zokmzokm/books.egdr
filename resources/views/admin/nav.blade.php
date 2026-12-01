<nav class="admin-tabs" aria-label="إدارة المنصة">
    <a href="{{ route('admin') }}" @if(request()->routeIs('admin')) aria-current="page" @endif>نظرة عامة</a>
    <a href="{{ route('admin.purchases') }}" @if(request()->routeIs('admin.purchases')) aria-current="page" @endif>المحاسبة</a>
    <a href="{{ route('admin.books') }}" @if(request()->routeIs('admin.books*')) aria-current="page" @endif>الكتب</a>
    <a href="{{ route('admin.readers') }}" @if(request()->routeIs('admin.readers')) aria-current="page" @endif>القرّاء</a>
</nav>
