<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
class AccountController {
    private function afterLogin(Request $request) {
        $slug = $request->input('book');
        if (is_string($slug) && preg_match('/^[a-z0-9-]{1,100}$/D', $slug)) {
            return redirect()->route('book',$slug);
        }
        return redirect()->intended(route('library'));
    }
    public function register(Request $request) {
        $request->merge(['email'=>mb_strtolower(trim((string)$request->input('email')))]);
        $data = $request->validate(['name'=>'required|string|max:100','email'=>'required|email|max:254|unique:users','password'=>'required|string|min:8|max:72|confirmed']);
        $data['password'] = Hash::make($data['password']);
        Auth::login(User::create($data));
        $request->session()->regenerate();
        return $this->afterLogin($request);
    }
    public function login(Request $request) {
        $data = $request->validate(['email'=>'required|email','password'=>'required|string']);
        $data['email'] = mb_strtolower(trim($data['email']));
        if (!Auth::attempt($data)) throw ValidationException::withMessages(['email'=>'تحقّق من البريد الإلكتروني وكلمة المرور.']);
        $request->session()->regenerate();
        return $this->afterLogin($request);
    }
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('catalog');
    }
}
