<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\StatusSetting;
use App\Models\CaseRegistration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Http\Traits\fileUploadTrait;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Image;
use PDF;

class UserController extends Controller
{

    use fileUploadTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function arbitrators_list(Request $request){

        $request->flash();
        $carbon=new \Carbon\Carbon;
        $user_ref_id = Auth()->user()->id;

        $arbitrators = User::latest()->where('ref_id',$user_ref_id)->where('user_type',3);

        if($request->from && $request->to){
            $from = date('Y-m-d', strtotime($request->from));
            $to = date('Y-m-d', strtotime($request->to));
            $arbitrators->whereDate('reg_date','>=',$from)->whereDate('reg_date','<=', $to);
        }

        $total = (clone $arbitrators)->count();

        $arbitrators = $arbitrators->paginate(50);

        $page_sl=new \App\Helpers\PageSL($arbitrators);

        $data =[
            'arbitrators'=>$arbitrators,
            'page_sl' =>$page_sl,
            'total' =>$total,
        ];


        return view('admin.user.index',$data);
    }


    public function pdf_download_arbitrators (Request $request){
        $carbon=new \Carbon\Carbon;
        $user_ref_id = Auth()->user()->id;

        $arbitrators = User::latest()->where('ref_id',$user_ref_id)->where('user_type',3);

        if($request->from && $request->to){
            $from = date('Y-m-d', strtotime($request->from));
            $to = date('Y-m-d', strtotime($request->to));
            $arbitrators->whereDate('reg_date','>=',$from)->whereDate('reg_date','<=', $to);
        }

        $arbitrators = $arbitrators->get();

        $data =[
            'arbitrators'=>$arbitrators
        ];

        $pdf = PDF::loadView('admin.pdf_viewer.pdf_arbitrators',$data);
        // $pdf = PDF::loadView('admin.pdf_viewer.pdf_arbitrators',$data,[
        //     'mode' => 'utf-8', 'format' => 'A4','L' =>'landscape'
        // ]);
        // $dom_pdf =$pdf->setPaper('a4', 'landscape');
        return $pdf->download('arbitrators.pdf');


    }

    public function index()
    {
        $user_ref_id = Auth()->user()->id;
        $users = User::latest()->where('ref_id',$user_ref_id)->where('user_type',3)->paginate(30);
        return view('admin.user.index', ['users' => $users]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.user.create');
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
            'phone' => 'required',
            'reg_date' => 'required',
        ],[
            'name.required' => 'Name field is required.',
            'name.min' => 'Name field is minimun 3 characters.',
            'email.required' => 'Email field is required.',
            'email.unique' => 'This Email field is already exist.',
            'phone.required' => 'Phone field is required.',
            'reg_date.required' => 'Register field is required.',
        ]);
        if($validate->fails()){
        return back()->withErrors($validate->errors())->withInput();
        }
        $user_info = Auth()->user();  // user type 1 = advocate , user type 2 = admin, user type 3=mamlakari, user type 4 = admin refarence user
        if($user_info->user_type == 1){
            $user_type = 3;
        }
        if($user_info->user_type == 2){
            $user_type = 4;
        }
        $user            = new User();
        if($request->designation){
            $user->designation = $request->designation;
        }
        $user->ref_id    = $user_info->id;
        $user->name      = $request->name;
        $user->email     = $request->email;
        $user->reg_date     = $request->reg_date;
        $user->phone     = $request->phone;
        $user->address   = $request->address;
        $user->user_type = $user_type;
        $user->status    = 1;
        $user->save();
        $notification   = ['message' => 'User has been created successfully', 'alert-type' => 'success'];
        return Redirect()->route('user.index')->with($notification);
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
        return view('admin.user.edit',compact('userinfo'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'name' => 'required|min:3',
            'email' => 'required|email',
            'phone' => 'required',
            'user_image' => 'nullable|mimes:jpeg,png,jpg,gif|max:1024|dimensions:min_width=100,min_height=100,max_width=500,max_height=500',
        ]);
        if($validate->fails()){
        return back()->withErrors($validate->errors())->withInput();
        }

        $user = User::where('id', $request->id)->first();
        if($request->designation){
            $user->designation = $request->designation;
        }

        if($request->status !=null){
            $status = $request->status;
        }else{
            $status =  1;
        }
        $img = null;
        if ($request->user_image) {

            //  $thumb_image = $request->file('user_image');
            // $name_gen = hexdec(uniqid()) . '.' . $thumb_image->getClientOriginalExtension();
            // Image::make($thumb_image)->resize(200, 200)->save('uploads/users/' . $name_gen);
            // $img = 'uploads/users/' . $name_gen;

            $image = $request->file('user_image');
			$filename  = time() . '.' . $image->getClientOriginalExtension();
			$path = public_path('uploads/users/' . $filename);
			Image::make($image->getRealPath())->resize(468, 249)->save($path);
			$img = 'uploads/users/'.$filename;


            // if ($request->hasFile('user_image')) {
            //     $this->folderName = 'users';
            //     $attachmentPaths  = $this->saveFiles($request->user_image);

            //     $img = $attachmentPaths[0] ?? null;
            //     // $img = substr(strstr($imges,"/"), 1);

            // }
        } else {
            $img = $user->user_image;
        }

        $user->name         = $request->name;
        $user->email        = $request->email;
        $user->phone        = $request->phone;
        $user->address      = $request->address;
        $user->status       = $status;
        $user->user_image   = $img;
        $user->save();
        $notification   = ['message' => 'User Profile updated successfully', 'alert-type' => 'success'];

        // if($user->user_type == 2){
            return Redirect()->route('user.profile-view')->with($notification);
        // }else{
        //     return Redirect()->route('user.index')->with($notification);
        // }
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

    public function userDelete($id)
    {
        User::find($id)->delete();
        //return redirect()->route('user.index');
        return redirect()->route('user.arbitrators');
    }

    public function details($id)
    {
        $user = User::where('id',$id)->first();
        return view('admin.user.detail',compact('user'));
    }

    public function userProfile()
    {

        $user = Auth()->user();

        return view('admin.user.profile',compact('user'));
    }

    public function userProfileView(){
        $user = Auth()->user();

        return view('admin.user.profile_view',compact('user'));
    }

    public function complainantReport(Request $request)
    {
        $request->flash();
        $user_ref_id = Auth()->user()->id;
        $complainants = User::where('user_type',3)->where('ref_id',$user_ref_id)->where('status',1)->get();
        $statuses = StatusSetting::where('status',1)->orderBy('name','ASC')->get();
        return view('admin.complainantreport.index',compact('complainants','statuses'));

    }
}
