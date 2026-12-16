<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CronjobLog;
use App\Models\CaseRegistration;
use App\Models\CaseNextSchedule;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;


class CronJobController extends Controller
{
    public function arbitration_case_next_date_reminder(){

        $carbon =new \Carbon\Carbon;
        $current_date = date('Y-m-d');
        if($current_date){
            $next_date=date('Y-m-d', strtotime('+1 days'));

            $result = CaseRegistration::whereDate(
                'next_date','>',$current_date
            )->whereDate(
                'next_date','=',$next_date
            )->get();

            foreach($result as $row){
                $send_mobile_no = $row->mobile_no;
                if($send_mobile_no){
                    $token = "91011633391709462019d11688b8ee0d13263bd6aa98be4e7407";
                    //$token = "9101215325169444760566954a2db706208a2004831df023a5fa";
                    //$next_Date =date('d-m-Y', strtotime('+1 days'));
                    $next_case_date =date('d-m-Y', strtotime($row->next_date));
                    $next_case_time =date('h:i a', strtotime($row->next_date));
                    $case_number =$row->case_number;

                    $case_reason =CaseNextSchedule::where(
                        'case_registration_id',$row->id
                    )->whereDate(
                        'next_date','=',$next_date
                    )->orderBy('id','desc')->first();


                    $message = "Sir, The next date of arbitration Misc. Case-{$case_number} on {$next_case_date} at {$next_case_time}, for {$case_reason->case_rejon}, please attend. Thank you. Mob. 01732526008";

                    $url = "http://api.greenweb.com.bd/api.php?json";
                    $data= array(
                        'to'=>"$send_mobile_no",
                        'message'=>"$message",
                        'token'=>"$token"
                    );

                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL,$url);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
                    curl_setopt($ch, CURLOPT_ENCODING, '');
                    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    $smsresult = curl_exec($ch);
                }
            }

        }

        // End first condition




        // $user_id = Auth::user()->id;
        // if($current_date){

        //     $next_date=date('Y-m-d', strtotime('+2 days'));

        //     $result = CaseRegistration::whereDate(
        //         'next_date','>',$current_date
        //     )->whereDate(
        //         'next_date','=',$next_date
        //     )->get();

        //     foreach($result as $row){
        //         $send_mobile_no = $row->mobile_no;
        //         if($send_mobile_no){
        //             $token = "9101215325169444760566954a2db706208a2004831df023a5fa";
        //             $next_Date = date('d-m-Y', strtotime('+2 days'));
        //             $case_number = $row->case_number;
        //             $message = "Sir, The next date of your Arbitration Misc. Case-{$case_number} on {$next_Date}, Please attend in time.Thank you, Secretary, Arbitration Tribunal. Contact-01732526008";
        //             $url = "http://api.greenweb.com.bd/api.php?json";
        //             $data= array(
        //                 'to'=>"$send_mobile_no",
        //                 'message'=>"$message",
        //                 'token'=>"$token"
        //             );

        //             $ch = curl_init();
        //             curl_setopt($ch, CURLOPT_URL,$url);
        //             curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        //             curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        //             curl_setopt($ch, CURLOPT_ENCODING, '');
        //             curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        //             curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        //             $smsresult = curl_exec($ch);
        //         }
        //     }
        // }

        // End second condition [ ctrl+/ ]

        //return res_msg('Admission proposal reminder eamil send successfully.');
        return 'Arbitration Case next date send successfully.';

    }

    public function monthlyPaymentStatusUpdate(){
        try {
            $day = Carbon::now()->day; // আজকের তারিখের দিন (১-৩১)

            if ($day == 1) {
                DB::table('users')
                    ->where('status', 1)
                    ->where('user_type', 1)
                    ->update(['monthly_payment_status' => 0]);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Monthly Payment Status Update Successfully'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }


}
