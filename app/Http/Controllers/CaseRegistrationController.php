<?php

namespace App\Http\Controllers;

use App\Models\CaseRegistration;
use App\Http\Requests\StoreCaseRegistrationRequest;
use App\Http\Requests\UpdateCaseRegistrationRequest;
use App\Interface\CaseRegistrationInterface;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\StatusSetting;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CaseExport;
use PDF;
use Carbon\Carbon;

class CaseRegistrationController extends Controller
{
    protected $casereg;
    public function __construct(CaseRegistrationInterface $caseregobj)
    {
        $this->casereg = $caseregobj;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $request->flash();
        $user_id = Auth()->user()->id;

        $carbon=new \Carbon\Carbon;

        // $categories = CaseCategory::where('status',1)->orderBy('case_category','ASC')->get();
        $statuses = StatusSetting::where('status',1)->orderBy('name','ASC')->get();

        $case_infos = CaseRegistration::where('user_id',$user_id)->latest();

        if($request->search_text){
            $text = $request->search_text;
            $case_infos->where(function($q) use($text){
                $q->where('case_number','like','%'. $text .'%');
                $q->orWhere('mobile_no','like','%'. $text .'%');
            });
        }

        // if($request->category_id){
        //     $case_infos->where('category_id', $request->category_id);
        // }

        if($request->status_id){
            $case_infos->where('status', $request->status_id);
        }


        if($request->from && $request->to){
            $from = date('Y-m-d', strtotime($request->from));
            $to = date('Y-m-d', strtotime($request->to));
            $case_infos->whereDate('next_date','>=',$from)->whereDate('next_date','<=', $to);
        }

        $total_case = $case_infos->count();


        $case_infos = $case_infos->paginate(100);


        $page_sl=new \App\Helpers\PageSL($case_infos);

        $user = Auth()->user();
        //$monthly_fees = $user->package_amount;

        $packageAmount = $user->package_amount;

        $now = Carbon::now()->startOfMonth();

        // default values
        $monthsDiff = 1;
        $totalAmount = $packageAmount;

        if ($user->last_monthly_payment_date) {

            $lastPayment = Carbon::parse($user->last_monthly_payment_date)->startOfMonth();

            $monthsDiff = $lastPayment->diffInMonths($now);

            if ($monthsDiff == 0) {
                $monthsDiff = 0;
                $totalAmount = 0;
            } else {
                $totalAmount = $monthsDiff * $packageAmount;
            }
        }

        $data=[
            'case_infos' =>$case_infos,
            'monthly_fees' =>$totalAmount,
            'statuses' =>$statuses,
            'page_sl' =>$page_sl,
            'user' =>$user,
            'total_case' =>$total_case,
        ];
        return view('admin.case.index',$data);
    }

    public function pdf_download_case(Request $request){

        $user_id = Auth()->user()->id;

        $carbon=new \Carbon\Carbon;

        $case_infos = CaseRegistration::where('user_id',$user_id)->latest();

        if($request->search_text){
            $text = $request->search_text;
            $case_infos->where(function($q) use($text){
                $q->where('case_number','like','%'. $text .'%');
                $q->orWhere('mobile_no','like','%'. $text .'%');
            });
        }

        if($request->status_id){
            $case_infos->where('status', $request->status_id);
        }

        if($request->from && $request->to){
            $from = date('Y-m-d', strtotime($request->from));
            $to = date('Y-m-d', strtotime($request->to));
            $case_infos->whereDate('next_date','>=',$from)->whereDate('next_date','<=', $to);
        }

        $case_infos = $case_infos->get();

        $data =[
            'case_infos'=>$case_infos
        ];

        $pdf = PDF::loadView('admin.pdf_viewer.pdf_client_case_list',$data);
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download('client_case_list.pdf');
    }

    public function pdf_download_client_case_details($id){

        $client_case_details = CaseRegistration::with([
            'next_case','complainant_info','second_complainant_info','third_complainant_info','secretary_info','client'
            ])->where('id',$id)->get();

        $clientName = User::where('id',$id)->get();

        $data =[
            'client_case_details'=>$client_case_details,
            //'clientName'=>$clientName
        ];

        $pdf = PDF::loadView('admin.pdf_viewer.pdf_client_case_details',$data);
        //$pdf->setPaper('A4', 'landscape');
        return $pdf->download('client_case_details.pdf');

        // return view('admin.pdf_viewer.pdf_client_case_details',$data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $advocate_id            = Auth()->user()->id;
        $complinment_lists      = User::where('ref_id',$advocate_id)->where('status',1)->where('user_type',3)->get();
        $secretary_lists        = User::where('ref_id',$advocate_id)->where('status',1)->where('user_type',5)->get();

        return view('admin.case.create',compact('complinment_lists','secretary_lists'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreCaseRegistrationRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreCaseRegistrationRequest $request)
    {
       $user = Auth()->user();
       if($user->monthly_payment_status == 0 && Carbon::now()->day >= 10){
            $notification = ['message' => 'Keep your case submissions active! Complete your monthly payment now and continue without interruption.', 'alert-type' => 'error'];
            return Redirect()->back()->with($notification);
       }
       $this->casereg->store($request);

       $notification = ['message' => 'Case has been created successfully', 'alert-type' => 'success'];
       return Redirect()->route('case.index')->with($notification);

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\CaseRegistration  $caseRegistration
     * @return \Illuminate\Http\Response
     */
    public function show(CaseRegistration $caseRegistration)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\CaseRegistration  $caseRegistration
     * @return \Illuminate\Http\Response
     */
    public function edit(CaseRegistration $caseRegistration,$id)
    {
        $advocate_id            = Auth()->user()->id;

        $complinment_lists      = User::where('ref_id',$advocate_id)->where('status',1)->where('user_type',3)->get();
        $secretary_lists        = User::where('ref_id',$advocate_id)->where('status',1)->where('user_type',5)->get();
        $caseinfo               = CaseRegistration::findOrFail($id);

        return view('admin.case.edit',compact('caseinfo','complinment_lists','secretary_lists'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateCaseRegistrationRequest  $request
     * @param  \App\Models\CaseRegistration  $caseRegistration
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateCaseRegistrationRequest $request, CaseRegistration $caseRegistration)
    {
        // $caseRegistration->fill($request->post())->save();
        $this->casereg->update($request);

        $notification = ['message' => 'Case Has Been updated successfully', 'alert-type' => 'info'];
        return Redirect()->route('case.index')->with($notification);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\CaseRegistration  $caseRegistration
     * @return \Illuminate\Http\Response
     */
    public function destroy(CaseRegistration $caseRegistration)
    {
        return back()->with('success','dd');
    }
    public function caseDelete($id)
    {
        CaseRegistration::find($id)->delete();
        return redirect()->route('case.index');
    }

    public function nextDate($id)
    {

        $case = CaseRegistration::where('id',$id)->first();
        $status_setting = StatusSetting::where(
            'status',1
        )->orderBy('name','ASC')->get();
        return view('admin.case.next_date',compact('id','case','status_setting'));
    }

    public function exportCases(Request $request){
        $userId = \Auth::user()->id();

        $query = CaseRegistration::where('user_id', $userId)
            ->with(['next_case','complainant_info','second_complainant_info','third_complainant_info','four_complainant_info','five_complainant_info','secretary_info','client'])
            ->orderBy('id', 'ASC');

        // === Filters ===
        if($request->search_text){
            $text = $request->search_text;
            $query->where(function($q) use($text){
                $q->where('case_number','like','%'. $text .'%');
                $q->orWhere('mobile_no','like','%'. $text .'%');
            });
        }

        if($request->status_id){
            $query->where('status', $request->status_id);
        }

        if($request->from && $request->to){
            $from = date('Y-m-d', strtotime($request->from));
            $to = date('Y-m-d', strtotime($request->to));
            $query->whereDate('next_date','>=',$from)->whereDate('next_date','<=', $to);
        }

        $cases = $query->get();

        $caseList = $cases->map(function ($row) {
            return [
                'case_date'=>$row->case_date,
                'case_number'=>$row->case_number,
                'next_date'=>$row->next_date ? date('d-m-Y', strtotime($row->next_date)) : '',
                'plaintiff_name'=>$row->plaintiff_name,
                'plaintiff_lawer'=>$row->plaintiff_lawer,
                'defendant_name'=>$row->defendant_name,
                'defendant_lawer'=>$row->defendant_lawer,
                'secretary_info'=>$row->secretary_info->name ?? '',
                'complainant_info'=>$row->complainant_info->name ?? '',
                'second_complainant_info'=>$row->second_complainant_info->name ?? '',
                'third_complainant_info'=>$row->third_complainant_info->name ?? '',
                'four_complainant_info'=>$row->four_complainant_info->name ?? '',
                'five_complainant_info'=>$row->five_complainant_info->name ?? '',
                'mobile_no'=>$row->mobile_no,
                'status_name'=> $row->status_name->name ?? 'No Status',
            ];

        });

        return Excel::download(new CaseExport($caseList), 'cases.xlsx');
    }
}
