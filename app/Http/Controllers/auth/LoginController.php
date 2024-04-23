<?php

namespace App\Http\Controllers\auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller; 
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    function index()
    {
        return view('auth.login');
    }

    public function loginPost(Request $request)
    {
        try {
            $request->validate([
                'username' => 'required',
                'password' => 'required',
            ], [
                'username.required' => 'Username wajib diisi!',
                'password.required' => 'Password wajib diisi!'
            ]);
    
            $login = [
                'username' => $request->username,
                'password' => $request->password,
            ];
    
            if(Auth::attempt($login)){
                $user = Auth::user();
                if (!$user->is_enable) {
                    Auth::logout();
                    return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk masuk ke dashboard!');
                }elseif($user->roles->role == 'member'){
                    Auth::logout();
                    return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk masuk ke dashboard!');
                }
                return redirect('home')->with('success', 'Berhasil login, welcome ' . $user->username . '!');
            } else {
                return redirect()->back()->with('error', 'Username atau password salah!')->withInput();
            }
        } catch (\Exception $e) {
            \Log::error('An error occurred: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile());
            \Log::error('Line: ' . $e->getLine());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat melakukan login. Silakan coba lagi.');
        }
    }

    function logout() {
        Auth::logout();
        return redirect('');
    }
}
