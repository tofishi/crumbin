<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    

    public function showLoginForm() {
    return view('admin.auth.login');
}

 
public function logout(Request $request) {
    Auth::logout();
    return redirect('/login');
}
 
 
 


public function verifyUser(Request $request)
    {
         $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

         if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422); 
        }

        
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
        
            $request->session()->regenerate();

             return response()->json([
                'message' => 'Login successful!',
                'user' => Auth::user(), 
                'redirect' => true
            ], 200);  

        } else {
            
            return response()->json([
                'message' => 'Invalid credentials. Please check your email and password.',
                'errors' => [
                    'email' => ['The provided credentials do not match our records.'],
                    'password' => ['The provided credentials do not match our records.'],
                ]
            ], 401); 
        }
    }

}
