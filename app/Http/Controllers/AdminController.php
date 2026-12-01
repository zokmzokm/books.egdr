<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
class AdminController {
    public function dashboard(Request $request) {
        abort_unless($request->user()->is_admin, 403);
        $purchases=DB::table('purchases');
        return view('admin.dashboard', [
            'bookCount'=>DB::table('books')->count(),
            'readerCount'=>DB::table('users')->where('is_admin', false)->count(),
            'purchaseCount'=>$purchases->count(),
            'revenuePiastres'=>(clone $purchases)->where('channel','!=','demo')->sum('amount_piastres'),
            'demoCount'=>(clone $purchases)->where('channel','demo')->count(),
            'latest'=>(clone $purchases)->join('books','books.id','=','purchases.book_id')
                ->select('purchases.reference','purchases.created_at','purchases.channel','purchases.amount_piastres','books.title')
                ->orderByDesc('purchases.created_at')->limit(8)->get(),
        ]);
    }
    public function purchases(Request $request) {
        abort_unless($request->user()->is_admin, 403);
        $filters=$request->validate([
            'from'=>'nullable|date_format:Y-m-d', 'to'=>'nullable|date_format:Y-m-d|after_or_equal:from',
            'channel'=>'nullable|string|max:30', 'book'=>'nullable|integer|exists:books,id',
        ]);
        $query=DB::table('purchases')->join('books','books.id','=','purchases.book_id')
            ->join('users','users.id','=','purchases.user_id')
            ->select('purchases.reference','purchases.created_at','purchases.amount_piastres','purchases.channel',
                'books.title','users.name','users.email');
        if (!empty($filters['from'])) $query->whereDate('purchases.created_at','>=',$filters['from']);
        if (!empty($filters['to'])) $query->whereDate('purchases.created_at','<=',$filters['to']);
        if (!empty($filters['channel'])) $query->where('purchases.channel',$filters['channel']);
        if (!empty($filters['book'])) $query->where('purchases.book_id',$filters['book']);
        $count=(clone $query)->count();
        $revenuePiastres=(clone $query)->where('purchases.channel','!=','demo')->sum('purchases.amount_piastres');
        $demoCount=(clone $query)->where('purchases.channel','demo')->count();
        $rows=$query->orderByDesc('purchases.created_at')->paginate(20)->withQueryString();
        return view('admin.purchases',compact('rows','count','revenuePiastres','demoCount','filters'));
    }
    public function books(Request $request) {
        abort_unless($request->user()->is_admin, 403);
        $books=DB::table('books')->leftJoin('purchases','purchases.book_id','=','books.id')
            ->select('books.id','books.title','books.slug','books.category','books.price_piastres','books.is_published')
            ->selectRaw('COUNT(purchases.id) AS purchase_count')
            ->selectRaw("COALESCE(SUM(CASE WHEN purchases.channel != 'demo' THEN purchases.amount_piastres ELSE 0 END),0) AS revenue_piastres")
            ->groupBy('books.id','books.title','books.slug','books.category','books.price_piastres','books.is_published')
            ->orderBy('books.id')->paginate(20);
        return view('admin.books',compact('books'));
    }
    public function readers(Request $request) {
        abort_unless($request->user()->is_admin, 403);
        $readers=DB::table('users')->leftJoin('purchases','purchases.user_id','=','users.id')
            ->where('users.is_admin',false)->select('users.id','users.name','users.email','users.created_at')
            ->selectRaw('COUNT(purchases.id) AS purchase_count')
            ->groupBy('users.id','users.name','users.email','users.created_at')
            ->orderByDesc('users.created_at')->paginate(20);
        return view('admin.readers',compact('readers'));
    }
    public function passwordForm(Request $request) {
        abort_unless($request->user()->is_admin, 403);
        return view('admin.password');
    }
    public function changePassword(Request $request) {
        abort_unless($request->user()->is_admin, 403);
        $data=$request->validate([
            'current_password'=>['required','current_password'],
            'password'=>['required','confirmed',Password::min(6)],
        ]);
        $request->user()->forceFill([
            'password'=>Hash::make($data['password']),
            'must_change_password'=>false,
            'remember_token'=>null,
        ])->save();
        $request->session()->regenerate();
        return redirect()->route('admin')->with('notice','تم تغيير كلمة المرور.');
    }
}
