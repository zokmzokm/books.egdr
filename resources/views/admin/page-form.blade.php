@extends('layout')
@section('title',$page ? 'تعديل صفحة' : 'صفحة جديدة')
@section('content')
<section class="admin-area">
    <p><a href="{{ route('admin.books.pages',$book->id) }}">العودة إلى صفحات الكتاب</a></p>
    <p class="kicker">مسودة خاصة · {{ $book->title }}</p>
    <h1>{{ $page ? 'تعديل صفحة '.$page->number : 'صفحة جديدة' }}</h1>
    @include('admin.nav')
    <p class="admin-note">هذه الصفحة محفوظة داخل المسودة فقط. لا تظهر للقراء ما دام الكتاب غير منشور.</p>
    <form class="book-editor" method="post" action="{{ $page ? route('admin.books.pages.update',[$book->id,$page->id]) : route('admin.books.pages.store',$book->id) }}">
        @csrf
        @if($page) @method('PUT') @endif
        @if($errors->any())<div class="form-errors" role="alert" tabindex="-1"><strong>راجع البيانات التالية:</strong><ul>@foreach($errors->keys() as $key)<li><a href="#field-{{ $key }}">{{ $errors->first($key) }}</a></li>@endforeach</ul></div>@endif
        <label for="field-number">رقم الصفحة</label>
        <input id="field-number" name="number" type="number" inputmode="numeric" min="1" max="10000" value="{{ old('number',$page->number ?? '') }}" required @error('number') aria-invalid="true" aria-describedby="number-error" @enderror>
        @error('number')<p id="number-error" class="field-error" role="alert">{{ $message }}</p>@enderror
        <label for="field-topic">عنوان الصفحة</label>
        <input id="field-topic" name="topic" maxlength="200" value="{{ old('topic',$page->topic ?? '') }}" required @error('topic') aria-invalid="true" aria-describedby="topic-error" @enderror>
        @error('topic')<p id="topic-error" class="field-error" role="alert">{{ $message }}</p>@enderror
        <label for="field-body">نص الصفحة</label>
        <textarea id="field-body" name="body" rows="18" maxlength="12000" required @error('body') aria-invalid="true" aria-describedby="body-error" @enderror>{{ old('body',$page->body ?? '') }}</textarea>
        @error('body')<p id="body-error" class="field-error" role="alert">{{ $message }}</p>@enderror
        <button type="submit">حفظ الصفحة</button>
    </form>
</section>
@endsection
