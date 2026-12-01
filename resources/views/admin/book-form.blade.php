@extends('layout')
@section('title',$book ? 'تعديل كتاب' : 'مسودة كتاب جديدة')
@section('content')
<section class="admin-area">
    <p><a href="{{ route('admin.books') }}">العودة إلى الكتب</a></p>
    <h1>{{ $book ? 'تعديل بيانات الكتاب' : 'مسودة كتاب جديدة' }}</h1>
    @include('admin.nav')
    <p class="admin-note">البيانات هنا للإدارة فقط. المسودات لا تظهر للزوار، والنشر غير متاح من هذه الصفحة.</p>
    <form class="book-editor" method="post" action="{{ $book ? route('admin.books.update',$book->id) : route('admin.books.store') }}">
        @csrf
        @if($book) @method('PUT') @endif
        <label>عنوان الكتاب<input name="title" value="{{ old('title',$book->title ?? '') }}" maxlength="200" required @error('title') aria-invalid="true" @enderror></label>
        @error('title')<p class="field-error" role="alert">{{ $message }}</p>@enderror
        <label>الرابط المختصر بالإنجليزية<input name="slug" dir="ltr" value="{{ old('slug',$book->slug ?? '') }}" maxlength="100" placeholder="my-book" pattern="[a-z0-9]+(-[a-z0-9]+)*" required @error('slug') aria-invalid="true" @enderror></label>
        @error('slug')<p class="field-error" role="alert">{{ $message }}</p>@enderror
        <label>التصنيف<input name="category" value="{{ old('category',$book->category ?? '') }}" maxlength="100" required @error('category') aria-invalid="true" @enderror></label>
        @error('category')<p class="field-error" role="alert">{{ $message }}</p>@enderror
        <label>وصف مختصر<textarea name="description" rows="5" maxlength="2000" required @error('description') aria-invalid="true" @enderror>{{ old('description',$book->description ?? '') }}</textarea></label>
        @error('description')<p class="field-error" role="alert">{{ $message }}</p>@enderror
        <label>السعر بالجنيه المصري<input name="price_egp" dir="ltr" inputmode="decimal" value="{{ old('price_egp',$book ? number_format($book->price_piastres / 100,2,'.','') : '') }}" placeholder="200.00" pattern="[0-9]+(\.[0-9]{1,2})?" required @error('price_egp') aria-invalid="true" @enderror></label>
        @error('price_egp')<p class="field-error" role="alert">{{ $message }}</p>@enderror
        <button type="submit">حفظ البيانات</button>
    </form>
</section>
@endsection
