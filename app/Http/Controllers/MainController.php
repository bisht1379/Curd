<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Validator;
use Auth;
use App\User;
use Hash;
use Illuminate\Support\Facades\Session;

class MainController extends Controller
{

    public function login(Request $request)
    {
		$value = Auth::user();
		if($value == null){
		if($request->post()){
			
			$validator = \Validator::make($request->all(), [   
            'email' => 'required|email',
            'password' => 'required', 
			]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
			$user_data=[
				'email'=>$request->email,
				'password'=>$request->password,
			];
			if(Auth::attempt($user_data)){
				Session::flash('msg-success', 'Successfully login.'); 
				return redirect('/user-dashboard');
			}else{
				Session::flash('msg-error', 'Credential Error.'); 
				return redirect('/login');
			}
		}
        return view('login');
		}
		return redirect('/user-dashboard');
    }
	public function register(Request $request)
    {
		if($request->post()){
			
			$validator = \Validator::make($request->all(), [   
			'name' => 'required|max:25',
            'email' => 'required|email|unique:users',
            'password' => 'min:6|required_with:confirm_password|same:confirm_password', 
            'confirm_password' => 'min:6', 
			]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
			$data=[
				'email'=>$request->email,
				'password'=>$request->password,
				'name'=>$request->name,
			];
			
		$user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'token' => str_random(40) . time(),
        ]);
		
		Session::flash('msg-success', 'Successfully register.'); 
		return redirect('/register');
		}
		return view('register');
	}
	
	public function user_dashboard(Request $request){
		return view('userdashboard');
	}
	public function logout(Request $request){
		
		Auth::logout();
		return redirect('/login');
	}
}
