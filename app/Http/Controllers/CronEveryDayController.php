<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CaseRegistration;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class CronEveryDayController2w23 extends Controller
{
    public function index()
    {
        // return view('admin.cron.everyday');
    }
    

    //public function cronGenerate(Request $request)
    //{
        // $msg = "";
        // $current_date = Date('d-m-Y');
        // $user_id = Auth::user()->id;
        // if($request->sms =="day"){
        //     $next_Date=Date('d-m-Y', strtotime('+1 days'));

        //     $result = CaseRegistration::where('next_date','>',$current_date)->where('next_date','=',$next_Date)->where('user_id',$user_id)->select('mobile_no')->get();
        //     $mobile_numbers = $result->pluck('mobile_no')->toArray();
        //     $send_mobile_numbers = explode(",",implode(",",$mobile_numbers));
        //     $msg = "Sir, The next date of your Arbitration Misc. case ". " on " .$next_Date . " Thank you, Secretary, Arbitration Tribunal, Dhaka. Any Query- 01732526008";

        // }else{
        //     $next_Date=Date('d-m-Y', strtotime('+2 days'));
           
        //     $result = CaseRegistration::where('next_date','>',$current_date)->where('next_date','=',$next_Date)
        //                                 ->where('user_id',$user_id)->select('mobile_no')->get();
        //     $mobile_numbers = $result->pluck('mobile_no')->toArray();
            
        //     $send_mobile_numbers = explode(",",implode(",",$mobile_numbers));
        //     $msg = "Sir, The next date of your Arbitration Misc. case on " . $next_Date . " Thank you, Secretary, Arbitration Tribunal. Dhaka, Any Query- 01732526008";
            
        // }
       
        // if($send_mobile_numbers[0]){
        //     $to = implode(",",$mobile_numbers);
        //     $token = "9101215325169444760566954a2db706208a2004831df023a5fa";
        //     $message = $msg;

        //     $url = "http://api.greenweb.com.bd/api.php?json";


        //     $data= array(
        //     'to'=>"$to",
        //     'message'=>"$message",
        //     'token'=>"$token"
        //     ); 
        //     $ch = curl_init(); 
        //     curl_setopt($ch, CURLOPT_URL,$url);
        //     curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        //     curl_setopt($ch, CURLOPT_ENCODING, '');
        //     curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        //     $smsresult = curl_exec($ch);

        //     $notification   = ['message' => 'Message Send successfully', 'alert-type' => 'success'];
        //     return Redirect()->back()->with($notification);
        // }else{
        //     $notification   = ['message' => 'Client Not Found', 'alert-type' => 'info'];
        //     return Redirect()->back()->with($notification);
        // }

   // }
}
