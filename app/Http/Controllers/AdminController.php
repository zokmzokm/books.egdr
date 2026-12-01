<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
class AdminController {
    public function dashboard(Request $request) {
        abort_unless($request->user()->is_admin, 403);
        return view('admin.dashboard', [
            'bookCount'=>DB::table('books')->count(),
            'readerCount'=>DB::table('users')->where('is_admin', false)->count(),
            'purchaseCount'=>DB::table('purchases')->count(),
        ]);
    }
    public function passwordForm(Request $request) {
        abort_unless($request->user()->is_admin, 403);
        return view('admin.password');
    }
    public function changePassword(Request $request) {
        abort_unless($request->user()->is_admin, 403);
        $data=$request->validate([
            'current_password'=>['required','current_password'],
            'password'=>['required','confirmed',Password::min(12)->mixedCase()->numbers()->symbols()],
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
