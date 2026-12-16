<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Yajra\DataTables\DataTables;
use App\Models\CaseRegistration;

class DateRangeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function index(Request $request)
    {
        $user_id = Auth()->user()->id;
        if(request()->ajax()) {

            if(!empty($request->from_date)) {
                $data = CaseRegistration::latest()->where('user_id',$user_id)
                    ->whereBetween('next_date', array($request->from_date, $request->to_date))
                    ->get();

            } else {

                $data = CaseRegistration::latest()->where('user_id',$user_id)->get();

            }

            // $alldata =  datatables()->of($data)->make(true);
            $alldata =  DataTables::of($data)->addIndexColumn()
            ->addColumn('action', function ($row) {
                   
                $btn = '<a href="'. route('case.edit', $row->id) .'" class="btn btn-info btn-sm" title="Edit Case" style="margin-bottom:3px;"> <i class="fa fa-edit"></i> </a> &nbsp';
                $btn .= '<a href="'.route('case.delete',$row->id).'" class="btn btn-danger btn-sm" id="delete" style="margin-bottom:3px;" title="Delete Case"> <i class="fa fa-trash"></i> </a> &nbsp';
                if($row->status == "Stay" || $row->status == "Pending" || $row->status == "Award" ){
                $btn .= ' <a href="'.route('case.next_date',$row->id).'" class="btn btn-success btn-sm" title="Next Date"> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right-circle-fill" viewBox="0 0 16 16">
                    <path d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0zM4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H4.5z"/> 
                    </svg>
                </a>&nbsp';
                }else {
                    $btn .= ' <a href="'.route('case.next_date',$row->id).'" class="btn btn-success btn-sm disabled-link" title="Next Date" > <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right-circle-fill" viewBox="0 0 16 16">
                        <path d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0zM4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H4.5z"/> 
                        </svg>
                    </a>&nbsp';
                }
                $btn .= ' <a href="'.route('case.details',$row->id).'" class="btn btn-primary btn-sm"  title="Details"> <i class="fa fa-info-circle" aria-hidden="true"></i>
                </a> &nbsp';
                $btn .= '<a href="'. route('clientreportpdf.download', $row->id) .'" id="pdfdownload" class="btn btn-info btn-sm pdfdownload" style="margin-top:3px; title="PDF"> <i class="fa fa-download"></i> </a> &nbsp';
                return $btn;
            })->rawColumns(['action'])->make(true);
            return $alldata;
        }

        // if ($request->ajax()) {
        //     $users = User::where('user_id', Auth()->id())->get();
        //     $allData  = DataTables::of($users)->addIndexColumn()
        //         ->addColumn('action', function ($row) {
        //             $btn = '<a href="javascript:void(0)" data-toggle="tooltip" data-id="' . $row->id . '" data-orginal-title="Edit" class="edit btn btn-primary btn-sm editUser">Edit</a> &nbsp';
        //             $btn .= '<a href="javascript:void(0)" data-toggle="tooltip" data-id="' . $row->id . '" data-original-title="Delete" class="delete btn btn-danger btn-sm deleteUser">Delete</a>';
        //             return $btn;
        //         })->rawColumns(['action'])->make(true);
        //     return $allData;
        // }
        // return view('admin.index');


        // return view('daterange');
        return view('admin.case.index');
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
}
