<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\CaseRegistration;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Exports\ExcelExport;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
class AdvocateAjaxController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

       if(request()->ajax()) {

            if(!empty($request->from_date)) {

                $data = User::latest()->where('user_type',1)
                    ->whereBetween('reg_date', array($request->from_date, $request->to_date))
                    ->get();

            } else {

                $data = User::latest()->where('user_type',1)->get();

            }

            // $alldata =  datatables()->of($data)->make(true);
            $alldata =  DataTables::of($data)->addIndexColumn()
            ->addColumn('action', function ($row) {

                $btn = '<a href="'. route('advocate.edit', $row->id) .'" class="btn btn-info btn-sm" title="Edit User"> <i class="fa fa-edit"></i> </a> &nbsp';
                $btn .= '<a href="'.route('advocate.delete',$row->id).'" class="btn btn-danger btn-sm" id="userdelete" title="Delete User"> <i class="fa fa-trash"></i> </a> &nbsp';

                $btn .= ' <a href="'.route('advocate.details',$row->id).'" class="btn btn-primary btn-sm"  title="Details"> <i class="fa fa-info-circle" aria-hidden="true"></i>
                </a>';

                return $btn;
            })->rawColumns(['action'])->make(true);
            return $alldata;
        }

        return view('admin.advocate.index');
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
        //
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

    public function clientReport(Request $request)
    {
        // return $request->complainant;
        $user_ref_id = Auth()->user()->id;
        if(request()->ajax()) {

             if(!empty($request->client_id)) {
                    $keyword = $request->client_id;
                 $data = CaseRegistration::latest()->where('user_id',$request->client_id)
                     ->get();

             } else {

                 $data = null;

             }

             // $alldata =  datatables()->of($data)->make(true);
             $alldata =  DataTables::of($data)->addIndexColumn()
             ->addColumn('action', function ($row) {

                 $btn = '<a href="'. route('clientreportpdf.download', $row->id) .'" id="pdfdownload" class="btn btn-info btn-sm pdfdownload" title="PDF"> <i class="fa fa-download"></i> </a> &nbsp';
                //  $btn .= '<a href="'. route('clientreportexcel.download', $row->id) .'" id="exceldownload" class="btn btn-success btn-sm exceldownload" title="Excel"> <i class="fa fa-download"></i> </a> &nbsp';

                 return $btn;
             })->rawColumns(['action'])->make(true);
             return $alldata;
         }

         return view('admin.clientreport.index');
    }

    public function clientPdfReportDownload($id)
    {
        $datas = CaseRegistration::with(
            'next_case','complainant_info','second_complainant_info','third_complainant_info','secretary_info','client','next_case.status_name'
        )->where('id',$id)->get();

        $clientName = User::where('id',$id)->get();

        view()->share('datas',$datas);
        //$pdf = PDF::loadView('pdfclientreport');
        $pdf = PDF::loadView('admin.pdf_viewer.pdf_client_report');
        return $pdf->download('client_report.pdf');

    }

    public function pdf_download_client_report_list(Request $request){

        $user_id = Auth()->user()->id;

        $carbon=new \Carbon\Carbon;

        $case_infos = CaseRegistration::latest();

        if($request->client_id) {
            $client_id =$request->client_id;
            $case_infos->where('user_id',$client_id);
        }

        if($request->client_id && $request->status_id !=0){
            $case_infos->where('user_id',$request->client_id)->where('status',$request->status_id);
        }

        $case_infos = $case_infos->get();

        // $data =[
        //     'case_infos'=>$case_infos
        // ];

        view()->share('case_infos',$case_infos);

        // $pdf = PDF::loadView('admin.pdf_viewer.pdf_client_case_list',$data);
        $pdf = PDF::loadView('admin.pdf_viewer.pdf_client_list_report');
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download('client_list_report.pdf');
    }

    public function pdf_arbitrators_report(Request $request){


        $user_ref_id = Auth()->user()->id;
        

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

        $case_infos = $case_infos->get();
        $user =User::find($request->complainant_id);
        //dd($case_infos);
        $data =[
            'case_infos'=>$case_infos,
            'user'=>$user
        ];

        // view()->share('case_infos',$case_infos);
        view()->share($data);

        $pdf = PDF::loadView('admin.pdf_viewer.pdf_arbitrators_report');
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download('arbitrators_report.pdf');

    }

    public function clientExcelReportDownload($id)
    {


    $request_data   = CaseRegistration::where('id',$id)->get();


    $fileName = "ClientExcel" . '(' . date('Y-m-d') . ')' . '.xlsx';

    return Excel::download(new ExcelExport($request_data),$fileName);

    }

}
