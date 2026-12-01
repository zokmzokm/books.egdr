<?php
namespace App\Http\Controllers;

use App\Support\Arabic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

final class AdminBookPageController
{
    private function editableBook(Request $request, int $bookId): object
    {
        abort_unless($request->user()->is_admin, 403);
        $book = DB::table('books')->where('id', $bookId)->firstOrFail();
        abort_if($book->is_published || DB::table('purchases')->where('book_id', $bookId)->exists(), 403);
        return $book;
    }

    public function index(Request $request, int $book): mixed
    {
        $book = $this->editableBook($request, $book);
        $pages = DB::table('pages')->where('book_id', $book->id)->orderBy('number')->paginate(25);
        return view('admin.book-pages', compact('book', 'pages'));
    }

    public function create(Request $request, int $book): mixed
    {
        $book = $this->editableBook($request, $book);
        return view('admin.page-form', ['book' => $book, 'page' => null]);
    }

    public function store(Request $request, int $book): mixed
    {
        $book = $this->editableBook($request, $book);
        DB::table('pages')->insert($this->pageData($request, $book->id) + ['book_id' => $book->id]);
        return redirect()->route('admin.books.pages', $book->id)->with('notice', 'تم حفظ الصفحة داخل المسودة الخاصة.');
    }

    public function edit(Request $request, int $book, int $page): mixed
    {
        $book = $this->editableBook($request, $book);
        $page = DB::table('pages')->where('book_id', $book->id)->where('id', $page)->firstOrFail();
        return view('admin.page-form', compact('book', 'page'));
    }

    public function update(Request $request, int $book, int $page): mixed
    {
        $book = $this->editableBook($request, $book);
        DB::table('pages')->where('book_id', $book->id)->where('id', $page)->firstOrFail();
        DB::table('pages')->where('book_id', $book->id)->where('id', $page)
            ->update($this->pageData($request, $book->id, $page));
        return redirect()->route('admin.books.pages', $book->id)->with('notice', 'تم تحديث الصفحة والفهرس القابل للبحث.');
    }

    private function pageData(Request $request, int $bookId, ?int $pageId = null): array
    {
        $data = $request->validate([
            'number' => ['required', 'integer', 'min:1', 'max:10000',
                Rule::unique('pages', 'number')->where('book_id', $bookId)->ignore($pageId)],
            'topic' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:12000'],
        ]);
        $topic = trim($data['topic']);
        $body = trim($data['body']);
        return [
            'number' => (int) $data['number'],
            'topic' => $topic,
            'body' => $body,
            'search_text' => Arabic::normalize($topic.' '.$body),
        ];
    }
}
