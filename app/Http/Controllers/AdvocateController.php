<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\CaseRegistration;
use App\Models\StatusSetting;

class AdvocateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $advocates = User::latest()->where('user_type',1)->get();
        return view('admin.advocate.index', ['advocates' => $advocates]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.advocate.create');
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
        ],[
            'name.required' => 'Name field is required.',
            'name.min' => 'Name field is minimun 3 characters.',
            'email.required' => 'Email field is required.',
            'email.unique' => 'This Email field is already exist.',
            'password.required' => 'Password field is required.',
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
        $notification = ['message' => 'House Has Been added successfully', 'alert-type' => 'success'];
        return Redirect()->route('advocate.index')->with($notification);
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
        $userinfo            = User::findOrFail($id);
        return view('admin.advocate.edit',compact('userinfo'));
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
        $user = User::where('id', $request->id)->first();
        $user->status     = $request->status;

        $user->save();
        $notification   = ['message' => 'Advocate has been Approved successfully', 'alert-type' => 'success'];
        return Redirect()->route('advocate.index')->with($notification);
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

    public function advocateDelete($id)
    {
        User::find($id)->delete();
        return redirect()->route('advocate.index');
    }

    public function details($id)
    {
        $user = User::where('id',$id)->first();

        return view('admin.advocate.detail',compact('user'));
    }


    public function clientReport(Request $request)
    {   $request->flash();
        $user_ref_id = Auth()->user()->id;
        $clients = User::where('user_type',1)->where('status',1)->get();
        $case_status = StatusSetting::where('status',1)->orderBy('name','ASC')->get();

        $case_infos = CaseRegistration::latest();

        if($request->client_id) {
            $client_id =$request->client_id;
            $case_infos->where('user_id',$client_id);
        }

        $case_infos = $case_infos->paginate(100);
        $page_sl=new \App\Helpers\PageSL($case_infos);

        $data =[
            'case_infos'=>$case_infos,
            'clients'=>$clients,
            'case_status'=>$case_status,
            'page_sl'=>$page_sl
        ];

        return view('admin.clientreport.index',$data);

    }
}
