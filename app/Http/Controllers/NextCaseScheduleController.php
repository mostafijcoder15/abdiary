<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreNexCaseScheduleRequest;
use App\Models\CaseRegistration;
use App\Models\CaseNextSchedule;
use App\Models\StatusSetting;
use App\Http\Traits\fileUploadTrait;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class NextCaseScheduleController extends Controller
{
    use fileUploadTrait;

    public function nextCaseStore(StoreNexCaseScheduleRequest $request)
    {

        $carbon = new \Carbon\Carbon;
        $time =$carbon->now()->setTimezone('Asia/Dhaka')->toTimeString();

        $next_date_data =CaseRegistration::find($request->caseid);
        $next_date_data->status = $request->status_id;
        $next_date_data->next_date = $carbon->parse($request->next_date)->format('Y-m-d').' '.$time;
        $next_date_data->update();


        $Data = new CaseNextSchedule();

        if ($request->case_document) {


            if ($request->hasFile('case_document')) {
                $this->folderName           = 'casedocument';
                $attachmentPaths            = $this->saveFiles($request->case_document);
                $fileInfo                   = $request->case_document->getClientOriginalName();
                $file_name                  = preg_replace('/\s+/', '-', time() . '-' . $request->case_document->getClientOriginalName());;
                $file_extention             = explode('.', $fileInfo)[1];

                if($file_extention != "png" || $file_extention != "jpg" || $file_extention != "jpeg"){
                    $fileName = preg_replace('/\s+/', '-', time() . '-' . $request->case_document->getClientOriginalName());
                    $request->case_document->move(public_path('uploads/casedocument'), $fileName);

                }
                $imges = $attachmentPaths[0] ?? null;
                $casedocument = substr(strstr($imges,"/"), 1);

                $Data->case_document        = $casedocument?$casedocument:'';
                $Data->file_name            = $file_name?$file_name:'';
                $Data->file_extention       = $file_extention?$file_extention:'';

            }
        }
        $Data->case_registration_id = $request->caseid;
        $Data->next_date            = $carbon->parse($request->next_date)->format('Y-m-d').' '.$time;
        $Data->status               = $request->status_id;
        $Data->case_rejon           = $request->case_rejon;
        // $Data->payment              = $request->payment;
        $Data->remark               = $request->remark;

        $Data->save();

        $notification = ['message' => 'Next date has been added successfully', 'alert-type' => 'success'];
        return Redirect()->route('case.index')->with($notification);
    }

    public function nextCaseUpdate(StoreNexCaseScheduleRequest $request)
    {
        $carbon = new \Carbon\Carbon;
        $time =$carbon->now()->setTimezone('Asia/Dhaka')->toTimeString();

        $next_date_data =CaseRegistration::find($request->caseregid);
        $next_date_data->next_date = $carbon->parse($request->next_date)->format('Y-m-d').' '.$time;
        $next_date_data->update();

        $schedule_update = CaseNextSchedule::find($request->id);
        $schedule_update->next_date = $carbon->parse($request->next_date)->format('Y-m-d').' '.$time;
        $schedule_update->case_rejon = $request->case_rejon;
        $schedule_update->payment = $request->payment;
        $schedule_update->remark = $request->remark;
        $schedule_update->status = $request->status_id;
        $schedule_update->update();


        $notification = ['message' => 'Next date has been update successfully', 'alert-type' => 'success'];
        return Redirect()->route('case.details',$request->caseregid)->with($notification);
    }

    public function nextdateEdit($id)
    {
        $nextdatecase = CaseNextSchedule::find($id);
        $status_setting =StatusSetting::where(
            'status',1
        )->orderBy('name','ASC')->get();
        return view('admin.case.nextdate_edit',compact('nextdatecase','status_setting'));
    }

    public function details($id)
    {
        $datas = CaseRegistration::with('next_case','complainant_info','second_complainant_info','third_complainant_info','secretary_info')->where('id',$id)->get();

        return view('admin.case.detail',compact('datas'));
    }

    public function caseDownload($id)
    {
        $nextdatecase = CaseNextSchedule::find($id);
        $filePath = $nextdatecase->case_document;
    	$headers = ['Content-Type: application/'.$nextdatecase->file_extention];
    	$fileName = $nextdatecase->file_name.'.'.$nextdatecase->file_extention;

    	return response()->download($filePath, $fileName, $headers);
    }
}
