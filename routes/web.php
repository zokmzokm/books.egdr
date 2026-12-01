<?php
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminBookPageController;
use App\Http\Controllers\LibraryController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', [LibraryController::class,'catalog'])->name('catalog');
Route::get('/app', fn (Request $request) => redirect()->route($request->user() ? 'library' : 'login'))->name('reader.app');
Route::get('/books/{slug}', [LibraryController::class,'detail'])->name('book');
Route::middleware('guest')->group(function () {
    Route::view('/login','account',['register'=>false])->name('login');
    Route::view('/register','account',['register'=>true])->name('register');
    Route::post('/login',[AccountController::class,'login'])->middleware('throttle:8,1');
    Route::post('/register',[AccountController::class,'register'])->middleware('throttle:5,1');
});
Route::middleware('auth')->group(function () {
    Route::post('/logout',[AccountController::class,'logout'])->name('logout');
    Route::get('/admin/password',[AdminController::class,'passwordForm'])->name('admin.password');
    Route::post('/admin/password',[AdminController::class,'changePassword'])->middleware('throttle:5,1')->name('admin.password.update');
    Route::middleware('admin.password.changed')->group(function () {
    Route::get('/admin',[AdminController::class,'dashboard'])->name('admin');
    Route::get('/admin/purchases',[AdminController::class,'purchases'])->name('admin.purchases');
    Route::get('/admin/books',[AdminController::class,'books'])->name('admin.books');
    Route::get('/admin/books/new',[AdminController::class,'createBookForm'])->name('admin.books.new');
    Route::post('/admin/books',[AdminController::class,'storeBook'])->middleware('throttle:10,1')->name('admin.books.store');
    Route::get('/admin/books/{book}/edit',[AdminController::class,'editBookForm'])->whereNumber('book')->name('admin.books.edit');
    Route::put('/admin/books/{book}',[AdminController::class,'updateBook'])->whereNumber('book')->middleware('throttle:10,1')->name('admin.books.update');
    Route::get('/admin/books/{book}/pages',[AdminBookPageController::class,'index'])->whereNumber('book')->name('admin.books.pages');
    Route::get('/admin/books/{book}/pages/new',[AdminBookPageController::class,'create'])->whereNumber('book')->name('admin.books.pages.new');
    Route::post('/admin/books/{book}/pages',[AdminBookPageController::class,'store'])->whereNumber('book')->middleware('throttle:20,1')->name('admin.books.pages.store');
    Route::get('/admin/books/{book}/pages/{page}/edit',[AdminBookPageController::class,'edit'])->whereNumber('book')->whereNumber('page')->name('admin.books.pages.edit');
    Route::put('/admin/books/{book}/pages/{page}',[AdminBookPageController::class,'update'])->whereNumber('book')->whereNumber('page')->middleware('throttle:20,1')->name('admin.books.pages.update');
    Route::get('/admin/readers',[AdminController::class,'readers'])->name('admin.readers');
    Route::get('/library',[LibraryController::class,'library'])->name('library');
    Route::post('/books/{slug}/checkout',[LibraryController::class,'checkout'])->name('checkout');
    Route::post('/books/{slug}/open',[LibraryController::class,'open'])->name('open');
    Route::get('/read/{slug}/search',[LibraryController::class,'search'])->name('search');
    Route::get('/read/{slug}/{number}',[LibraryController::class,'page'])->whereNumber('number')->name('page');
    });
});
