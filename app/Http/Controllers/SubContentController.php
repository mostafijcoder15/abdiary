<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use \App\Helpers\PageSL;
use App\Models\User;
use App\Models\StatusSetting;
use App\Models\CaseRegistration;
use Auth;

class SubContentController extends Controller
{
    public function get(Request $request, $name){


		$carbon=new \Carbon\Carbon;

		$data=[
			'carbon'=>$carbon,
			'name'=>$name
		];

		if($name=="client_report_load"){

            $user_ref_id = Auth()->user()->id;
            $clients = User::where('user_type',1)->where('status',1)->get();
            $case_status = StatusSetting::where('status',1)->orderBy('name','ASC')->get();

            $case_infos = CaseRegistration::latest();

            if($request->client_id) {
                $client_id =$request->client_id;
                $case_infos->where('user_id',$client_id);
            }
            if($request->client_id && $request->status_id !=0){
                $case_infos->where('user_id',$request->client_id)->where('status',$request->status_id);
            }

            $case_infos = $case_infos->paginate(100);
            $page_sl=new PageSL($case_infos);

            $data =[
                'case_infos'=>$case_infos,
                'clients'=>$clients,
                'case_status'=>$case_status,
                'page_sl'=>$page_sl,
                'client_id'=>$request->client_id,
                'status_id'=>$request->status_id
            ];

		}elseif($name=="arbitrators_report_load"){
            // info($request->status_id);
            $user_ref_id = Auth()->user()->id;
            $complainants = User::where('user_type',3)->where('ref_id',$user_ref_id)->where('status',1)->get();
            $statuses = StatusSetting::where('status',1)->orderBy('name','ASC')->get();

            $case_infos = CaseRegistration::where('user_id',$user_ref_id)->latest();

            if($request->complainant_id){
                $keyword = $request->complainant_id;
                $case_infos->where(function($q) use($keyword){
                    $q->where('complainant', $keyword);
                    $q->orWhere('second_complainant', $keyword);
                    $q->orWhere('third_complainant',  $keyword);
                    $q->orWhere('four_complainant',  $keyword);
                    $q->orWhere('five_complainant',  $keyword);
                });
            }

            if($request->complainant_id && $request->status_id !=0){
                $keyword = $request->complainant_id;
                $case_infos->where(function($q) use($keyword){
                    $q->where('complainant', $keyword);
                    $q->orWhere('second_complainant', $keyword);
                    $q->orWhere('third_complainant',  $keyword);
                    $q->orWhere('four_complainant',  $keyword);
                    $q->orWhere('five_complainant',  $keyword);
                })->where('status',$request->status_id);

            }

            $case_infos = $case_infos->paginate(100);
            $page_sl=new PageSL($case_infos);

            $data =[
                'case_infos'=>$case_infos,
                'complainants'=>$complainants,
                'statuses'=>$statuses,
                'page_sl'=>$page_sl,
                'client_id'=>$request->complainant_id,
                'status_id'=>$request->status_id,
            ];


        }else $name='default';
		//$data['page_sl']=new PageSL($data['chapter_details']);
		return view("admin.sub_contents.{$name}", $data);

	}
}
