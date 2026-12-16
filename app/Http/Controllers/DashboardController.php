<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CaseRegistration;
use App\Models\User;
use DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


    public function index(){
        if (Auth::check()) {
            $user = Auth()->user();

             //Super admin
             $total_client = User::where('user_type',1)->count();
             $approve_client = User::where('user_type',1)->where('status',1)->count();
             $pending_client = User::where('user_type',1)->where('status',0)->count();

            $case_registration = CaseRegistration::where('user_id',$user->id);
            $total = (clone $case_registration)->count();
            $award = (clone $case_registration)->where('status',3)->count();
            $pending = (clone $case_registration)->where('status',1)->count();
            $stay = (clone $case_registration)->where('status',2)->count();
            $compromise = (clone $case_registration)->where('status',4)->count();
            $reject = (clone $case_registration)->where('status',6)->count();
            //$total_status_quo = (clone $case_registration)->where('status',4)->count();
            //$total_dismissed = (clone $case_registration)->where('status',5)->count();


            $data=[
                'total'=>$total,
                'award'=>$award,
                'pending'=>$pending,
                'stay'=>$stay,
                'compromise'=>$compromise,
                'reject'=>$reject,
                // 'total_status_quo'=>$total_status_quo,
                // 'total_dismissed'=>$total_dismissed,
                'total_client'=>$total_client,
                'approve_client'=>$approve_client,
                'pending_client'=>$pending_client,
            ];
            return view('admin.index',$data);
        }

        return redirect()->intended('/login');

    }


}
