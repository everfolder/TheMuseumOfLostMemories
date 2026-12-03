<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function register(Request $request){

        $request->validate([
            'login' => 'required|unique:users|max:255|min:3',
            'email' => 'required',
            'password' => 'required|min:8',
            'fio' => '', // чото я не знаю как сделать под такое валидацию
            'check'=> 'required',
        ]);

        $user = new User();
        $user->login = $request->login;
        $user->fio = $request->fio;
        $user->email = $request->email;
        $user->password = md5($request->password);

        $user->save();
        return redirect()->route('auth');
    }
    public function login(Request $request){
        $user = User::where('login', $request->login)->first();
        if($user && $user->password == md5($request->password)){
            Auth::login($user);
            return redirect()->route('welcome');
        } else {
            return redirect()->back()->with('error', 'Такого пользователя не существует');
        }
    }
    public function logout(Request $request){
        Auth::logout();
        return redirect()->route('registration');
    }
    public function user_profile(Request $request){
        return view('user.userProfile');
    }
    public function update_profile(Request $request){
        //
    }
    public function destroy(Request $request){
        //
    }
}
