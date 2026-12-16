<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Auth::check()) {
            // return route('admin/dashborad');
            return redirect()->intended('/dashboard');
        }
        return view('auth/admin_login');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     *
     * Store a newly created resource in storage.
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            // dd(Auth()->user()->name);
            $name = Auth()->user()->name;
            if(Auth()->user()->status == 1){
                 $request->session()->regenerate();
                return redirect()->intended('/dashboard')->with('success', 'Your are successfully logedin');
            
            }else{
                Auth::logout();
                return back()->with('info', 'Welcome '. $name .'. '. 'For accessing this site you need to approval of admin. Please Contact with admin');
                
                // withErrors([
                //     'email' => 'Welcome '. $name .'. '. 'For accessing this site you need to approval of admin. Please Contact with admin',
                // ])->onlyInput('email');
            }
        
        }
        return back()->withErrors([
            'email' => 'Your email & password does not match.',
        ])->onlyInput('email');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('login.index')->with('success', 'your are successfully logout');
        // return redirect()->route('login.index');
    }
}
