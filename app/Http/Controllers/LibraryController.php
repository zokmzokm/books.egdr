<?php
namespace App\Http\Controllers;
use App\Support\Arabic;
use App\Support\ReaderApp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class LibraryController {
    private function book(string $slug) {
        return DB::table('books')->where('slug',$slug)->firstOrFail();
    }
    private function purchases(Request $r) {
        return DB::table('purchases')->where('user_id',$r->user()->id);
    }
    private function demoEnabled(): bool {
        return app()->environment('local','testing') && config('shop.demo_checkout');
    }
    public function catalog(Request $r) {
        abort_if(ReaderApp::is($r),404);
        $term = $r->validate(['q'=>'nullable|string|max:120'])['q'] ?? '';
        $books = DB::table('books')->where('is_published',true)->orderBy('id')->get()->filter(fn($b)=>
            str_contains(Arabic::normalize($b->title.' '.$b->category),Arabic::normalize($term)));
        return view('catalog',compact('books','term'));
    }
    public function detail(Request $r,string $slug) {
        abort_if(ReaderApp::is($r),404);
        $book = $this->book($slug);
        abort_unless($book->is_published || ($r->user()?->is_admin ?? false),404);
        $owned = $r->user() && $this->purchases($r)->where('book_id',$book->id)->exists();
        return view('detail',['book'=>$book,'owned'=>$owned,'demo'=>$this->demoEnabled()]);
    }
    public function checkout(Request $r,string $slug) {
        abort_if(ReaderApp::is($r),404);
        abort_unless($this->demoEnabled(),403);
        $book = $this->book($slug);
        abort_unless($book->is_published,404);
        DB::table('purchases')->upsert([[
            'user_id'=>$r->user()->id,'book_id'=>$book->id,'reference'=>(string)Str::uuid(),
            'amount_piastres'=>$book->price_piastres,'channel'=>'demo','created_at'=>now(),'updated_at'=>now(),
        ]],['user_id','book_id'],['book_id']);
        return redirect()->route('library')->with('notice','تمت إضافة الكتاب إلى مكتبتك.');
    }
    public function library(Request $r) {
        $books = $this->purchases($r)->join('books','books.id','=','purchases.book_id')
            ->select('books.*','purchases.last_page')->orderByDesc('purchases.created_at')->get();
        return view('library',compact('books'));
    }
    public function open(Request $r,string $slug) {
        $book = $this->book($slug);
        $purchase = $this->purchases($r)->where('book_id',$book->id)->first();
        abort_unless($purchase,403);
        DB::table('users')->where('id',$r->user()->id)->update(['reader_session'=>hash('sha256',$r->session()->getId().'|'.$slug)]);
        return redirect()->route('page',[$slug,$purchase->last_page]);
    }
    private function reader(Request $r,string $slug): array {
        $book = $this->book($slug);
        $purchase = $this->purchases($r)->where('book_id',$book->id)->first();
        abort_unless($purchase,403);
        abort_unless(hash_equals((string)$r->user()->reader_session,hash('sha256',$r->session()->getId().'|'.$slug)),403);
        return [$book,$purchase];
    }
    public function page(Request $r,string $slug,int $number) {
        [$book,$purchase] = $this->reader($r,$slug);
        $pages = DB::table('pages')->where('book_id',$book->id);
        $page = (clone $pages)->where('number',$number)->firstOrFail();
        $total = $pages->count();
        $this->purchases($r)->where('book_id',$book->id)->update(['last_page'=>$number]);
        return response()->view('reader',compact('book','purchase','page','total'))->header('Cache-Control','private, no-store');
    }
    public function search(Request $r,string $slug) {
        [$book,$purchase] = $this->reader($r,$slug);
        $value = $r->validate(['q'=>'required|string|max:120'])['q'];
        $terms = array_filter(explode(' ',Arabic::normalize($value)),fn($s)=>$s !== '');
        $pages = DB::table('pages')->where('book_id',$book->id);
        foreach ($terms as $term) $pages->where('search_text','like','%'.$term.'%');
        $matches = $terms ? $pages->orderBy('number')->paginate(15,['number','topic'])->withQueryString() : collect();
        return response()->view('results',compact('book','matches','value','purchase'))->header('Cache-Control','private, no-store');
    }
}
