<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserRegisterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('auth.user_register');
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
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users',
            'password' => 'required',
            'reg_date' => 'required',
        ],[
            'name.required' => 'Name field is required.',
            'name.min' => 'Name field is minimun 3 characters.',
            'email.required' => 'Email field is required.',
            'email.unique' => 'This Email field is already exist.',
            'password.required' => 'Password field is required.',
            'reg_date.required' => 'Register field is required.',
        ]);
        if($validate->fails()){
        return back()->withErrors($validate->errors())->withInput();
        }
        

        // if ($validation->fails()) {
        //     return response()->json(['errors' => $validation->errors(), 'code' => 2003], 200);
        // }

        $user = new User();
        $user->fill($request->except('password'));
        $password = Hash::make($request->password);
        $user->password = $password;
        $user->save();
        return redirect()->route('login.index')->with('success', 'You are successfully register');
       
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
}
