<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\User;

class UserProfileController extends Controller
{
    public function login_page()
    {
        return Inertia::render('user/Login');
    }

    public function login(Request $req){
        $data = $req->validate([
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:6',
        ]);
        if(auth()->attempt($data)){
            return redirect()->route('home');
        }else{
            return redirect()->back()->with('error', 'Invalid credentials');
        }
    }

    public function logout(){
        auth()->logout();
        return redirect()->route('home')->with('success',"Logged out");
    }

    public function create_candidate_page()
    {
        return Inertia::render('user/CreateCandidate');
    }

    public function create_candidate(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'job' => 'required|string|max:255',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'email' => $data['email'],
            'password' => $data['password'],
            'name'=> $data['name'],
        ])->profile()->create([
            'name' => $data['name'],
            'job_title' => $data['job'],
            'email' => $data['email'],
        ]);
        
        return redirect()->route('user/login');
    }
}
