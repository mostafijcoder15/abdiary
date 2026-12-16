<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ClientCategory;
use App\Models\CaseCategory;
use App\Models\StatusSetting;
use App\Models\CaseRegistration;
use App\Models\CaseNextSchedule;
use App\Models\FaqSupport;
use App\Models\User;
use App\Models\TermsCondition;
use App\Http\Traits\fileUploadTrait;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use DB;
use Auth;
Use Carbon\Carbon;

class ModalController extends Controller{
    use fileUploadTrait;

    public function get(Request $req, $name){
        //$user = Auth::guard('admin')->user();
        $carbon=new \Carbon\Carbon;

        $data=[
            'name'=>$name,
            'carbon'=>$carbon
        ];

        if($name=="add_client_category"){
            $data['category'] =new ClientCategory;
        }elseif($name=="edit_client_category"){
            $data['categories'] = ClientCategory::find($req->id);
        }elseif($name=="add_case_category"){
            $data['categories'] =new CaseCategory;
        }elseif($name=="edit_case_category"){
            $data['categories'] = CaseCategory::find($req->id);
        }elseif($name=="add_status_setting"){
            $data['status_setting'] =new StatusSetting;
        }elseif($name=="edit_status_setting"){
            $data['status_setting'] = StatusSetting::find($req->id);
        }elseif($name=="add_next_date"){
            $data['case'] = CaseRegistration::find($req->id);
            $data['status_setting'] = StatusSetting::where(
                'status',1
            )->orderBy('name','ASC')->get();
        }elseif($name=="edit_next_date"){
            $data['next_date_case'] = CaseNextSchedule::find($req->id);
            $data['status_setting'] = StatusSetting::where(
                'status',1
            )->orderBy('name','ASC')->get();
        }elseif($name=="add_arbitrators"){
             $data['user'] = new User;
        }elseif($name=="edit_arbitrators"){
             $data['user_info'] =  User::find($req->id);
        }elseif($name=="add_secretary"){
            $data['user'] = new User;
        }elseif($name=="edit_secretary"){
            $data['user_info'] =  User::find($req->id);
        }elseif($name=="add_edit_faq_support"){
            if($req->id){
                $data['faqSupport'] = FaqSupport::find($req->id);
            }else{
                $data['faqSupport'] = new FaqSupport;
            }
        }elseif($name=="create_user_wise_package_amount"){
            $data['clients'] = User::where('user_type',1)
                ->where('status',1)
                ->orderBy('name','ASC')
                ->get();
       }elseif($name=="edit_user_wise_package_amount"){
            $data['user'] = User::find($req->id);
            $data['clients'] = User::where('user_type',1)
                ->where('status',1)
                ->orderBy('name','ASC')
                ->get();

        }elseif($name=="add_edit_terms_condition"){
            if($req->id){
                $data['terms_condition'] = TermsCondition::find($req->id);
            }else{
                $data['terms_condition'] = new TermsCondition;
            }
        }else $name='default';


        return view("admin.modal_pages.{$name}", $data);
    }

    public function post(Request $req, $name){

        //$user=Auth::guard('admin')->user();
        $carbon=new \Carbon\Carbon;

        if($name=="add_client_category"){
            $validator=\Validator::make($req->all(), [
                'client_category'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }
            $category =new ClientCategory;
            $category->client_category = $req->client_category;
            $category->status = 1;
            $category->save();

            return response(['msg'=>"Saved Successfully"]);

        }elseif($name=="edit_client_category"){
            $validator=\Validator::make($req->all(), [
                'client_category'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }
            $category = ClientCategory::find($req->id);
            $category->client_category = $req->client_category;
            $category->update();
            return response(['msg'=>"Updated Successfully"]);
        }elseif($name=="delete_client_category"){
            $categories =ClientCategory::find($req->delete_id);
            $categories->delete();
            return response(['msg'=>"Deleted Successfully"]);
        }elseif($name=="add_case_category"){
            $validator=\Validator::make($req->all(), [
                'case_category'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }
            $category =new CaseCategory;
            $category->case_category = $req->case_category;
            $category->status = 1;
            $category->save();

            return response(['msg'=>"Saved Successfully"]);

        }elseif($name=="edit_case_category"){
            $validator=\Validator::make($req->all(), [
                'case_category'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }
            $category = CaseCategory::find($req->id);
            $category->case_category = $req->case_category;
            $category->update();
            return response(['msg'=>"Updated Successfully"]);
        }elseif($name=="delete_case_category"){
            $categories =CaseCategory::find($req->delete_id);
            $categories->delete();
            return response(['msg'=>"Deleted Successfully"]);

        }elseif($name=="add_status_setting"){
            $validator=\Validator::make($req->all(), [
                'status_name'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }
            $status_setting =new StatusSetting;
            $status_setting->name = $req->status_name;
            $status_setting->status = 1;
            $status_setting->save();

            return response(['msg'=>"Saved Successfully"]);

        }elseif($name=="edit_status_setting"){
            $validator=\Validator::make($req->all(), [
                'status_name'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }
            $status_setting = StatusSetting::find($req->id);
            $status_setting->name = $req->status_name;
            $status_setting->update();
            return response(['msg'=>"Updated Successfully"]);

        }elseif($name=="delete_status_setting"){
            $status_setting =StatusSetting::find($req->delete_id);
            $status_setting->delete();
            return response(['msg'=>"Deleted Successfully"]);
        }elseif($name=="case_status_update"){
            $update_date = CaseRegistration::find($req->id);
            $update_date->status =$req->case_status;
            $update_date->update();

            return response(['msg'=>"Case status change successfully"]);

        }elseif($name=="add_next_date"){
            $validator=\Validator::make($req->all(), [
                'next_date'=>'required',
                'case_rejon'=>'required',
                'status_id'=>'required',
                'case_document'=>'nullable|mimes:png,jpg,jpeg,csv,xlx,xls,xlsx,docx,pdf|max:20480',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $case_next_date =CaseRegistration::find($req->case_id);
            $case_next_date->status = $req->status_id;
            $case_next_date->next_date = $carbon->parse($req->next_date)->format('Y-m-d H:i');
            $case_next_date->update();

            $next_schedule = new CaseNextSchedule;

            if($req->case_document){
                if ($req->hasFile('case_document')) {
                    $this->folderName  = 'casedocument';
                    $attachmentPaths   = $this->saveFiles($req->case_document);
                    $fileInfo          = $req->case_document->getClientOriginalName();
                    $file_name         = preg_replace('/\s+/', '-', time() . '-' . $req->case_document->getClientOriginalName());;
                    $file_extention    = explode('.', $fileInfo)[1];

                    if($file_extention != "png" || $file_extention != "jpg" || $file_extention != "jpeg"){
                        $fileName = preg_replace('/\s+/', '-', time() . '-' . $req->case_document->getClientOriginalName());
                        $req->case_document->move(public_path('uploads/casedocument'), $fileName);

                    }
                    $imges = $attachmentPaths[0] ?? null;
                    $casedocument = substr(strstr($imges,"/"), 1);

                    $next_schedule->case_document        = $casedocument?$casedocument:'';
                    $next_schedule->file_name            = $file_name?$file_name:'';
                    $next_schedule->file_extention       = $file_extention?$file_extention:'';

                }
            }
            $next_schedule->case_registration_id = $req->case_id;
            $next_schedule->next_date            = $carbon->parse($req->next_date)->format('Y-m-d H:i');
            $next_schedule->status               = $req->status_id;
            $next_schedule->case_rejon           = $req->case_rejon;
            $next_schedule->remark               = $req->remark;
            $next_schedule->save();

            return response(['msg'=>"Next date has been added successfully"]);
        }elseif($name=="edit_next_date"){
            $validator=\Validator::make($req->all(), [
                'next_date'=>'required',
                'case_rejon'=>'required',
                'status_id'=>'required',
                //'case_document'=>'nullable|mimes:png,jpg,jpeg,csv,xlx,xls,xlsx,docx,pdf|max:20480',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $case_next_date =CaseRegistration::find($req->case_id);
            $case_next_date->status = $req->status_id;
            $case_next_date->next_date = $carbon->parse($req->next_date)->format('Y-m-d H:i');
            $case_next_date->update();

            $schedule_update = CaseNextSchedule::find($req->id);
            $schedule_update->next_date = $carbon->parse($req->next_date)->format('Y-m-d H:i');
            $schedule_update->case_rejon = $req->case_rejon;
            $schedule_update->remark = $req->remark;
            $schedule_update->status = $req->status_id;

            $casedocument = null;
            $file_name = null;
            $file_extention = null;

            if($req->case_document){
                if ($req->hasFile('case_document')) {
                    $oldFilePath = $schedule_update->case_document;
                    // $destinationPath =   public_path('/uploads/casedocument');
                    $this->folderName  = 'casedocument';
                    $attachmentPaths   = $this->saveFiles($req->case_document);
                    $fileInfo          = $req->case_document->getClientOriginalName();
                    $file_name         = preg_replace('/\s+/', '-', time() . '-' . $req->case_document->getClientOriginalName());;
                    $file_extention    = explode('.', $fileInfo)[1];

                    // if(file_exists($destinationPath.'/'.$file_name)){
                    //     @unlink($destinationPath.'/'.$file_name);
                    // }

                    if($file_extention != "png" || $file_extention != "jpg" || $file_extention != "jpeg"){
                        $fileName = preg_replace('/\s+/', '-', time() . '-' . $req->case_document->getClientOriginalName());
                        $req->case_document->move(public_path('uploads/casedocument'), $fileName);

                    }
                    $imges = $attachmentPaths[0] ?? null;
                    $casedocument = substr(strstr($imges,"/"), 1);

                    // Delete the old file if it exists
                   // $oldFilePath = public_path('uploads/casedocument') . '/' . $oldFileName;
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }

                }
            }
            $schedule_update->case_document = $casedocument?$casedocument:'';
            $schedule_update->update();


            return response(['msg'=>"Next date has been update successfully"]);
        }elseif($name=="add_arbitrators"){
            $validator=\Validator::make($req->all(), [
                'name' => 'required|min:3',
               // 'email' => 'required|email|unique:users',
                'phone' => 'required',
                'reg_date' => 'required',
            ],[
                'name.required' => 'Name field is required.',
                'name.min' => 'Name field is minimum 3 characters.',
                //'email.required' => 'Email field is required.',
                'email.unique' => 'This Email field is already exist.',
                'phone.required' => 'Phone field is required.',
                'reg_date.required' => 'Register field is required.',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $user_info = Auth()->user();  // user type 1 = advocate , user type 2 = admin, user type 3=mamlakari, user type 4 = admin refarence user
            if($user_info->user_type == 1){
                $user_type = 3;
            }
            if($user_info->user_type == 2){
                $user_type = 4;
            }
            $user = new User();
            if($req->designation){
                $user->designation = $req->designation;
            }
            $user->ref_id    = $user_info->id;
            $user->name      = $req->name;
            $user->email     = $req->email;
            $user->reg_date  = $carbon->parse($req->reg_date)->format('Y-m-d');
            $user->phone     = $req->phone;
            $user->address   = $req->address;
            $user->user_type = $user_type;
            $user->status    = 1;
            $user->save();

            return response(['msg'=>"User has been created successfully"]);
        }elseif($name=="edit_arbitrators"){

            $validator=\Validator::make($req->all(), [
                'name' => 'required|min:3',
                'email' => 'required|email',
                'phone' => 'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }
            $user =  User::find($req->id);



            $user->name         = $req->name;
            $user->designation  = $req->designation;
            $user->email        = $req->email;
            $user->phone        = $req->phone;
            $user->address      = $req->address;
            $user->status       = $req->status;;
            $user->update();

            return response(['msg'=>"User has been updated successfully"]);
        }elseif($name=="add_secretary"){
            $validator=\Validator::make($req->all(), [
                'name' => 'required|min:3',
                'email' => 'required|email|unique:users',
                'phone' => 'required',
                'reg_date' => 'required',
            ],[
                'name.required' => 'Name field is required.',
                'name.min' => 'Name field is minimum 3 characters.',
                'email.required' => 'Email field is required.',
                'email.unique' => 'This Email field is already exist.',
                'phone.required' => 'Phone field is required.',
                'reg_date.required' => 'Register field is required.',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $user_info = Auth()->user();  // user type 5 = secretary ,user type 1 = advocate , user type 2 = admin, user type 3=mamlakari, user type 4 = admin refarence user
            $user            = new User();
            $user->ref_id    = $user_info->id;
            $user->name      = $req->name;
            $user->email     = $req->email;
            $user->reg_date  = $carbon->parse($req->reg_date)->format('Y-m-d');
            $user->phone     = $req->phone;
            $user->address   = $req->address;
            $user->user_type = 5;
            $user->status    = 1;
            $user->save();

            return response(['msg'=>"Secretary has been created successfully"]);

        }elseif($name=="edit_secretary"){

            $validator=\Validator::make($req->all(), [
                'name' => 'required|min:3',
                'email' => 'required|email',
                'phone' => 'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $user =  User::find($req->id);

            $user->name         = $req->name;
            $user->designation  = $req->designation;
            $user->email        = $req->email;
            $user->phone        = $req->phone;
            $user->address      = $req->address;
            $user->status       = $req->status;;
            $user->update();

            return response(['msg'=>"Secretary has been updated successfully"]);

        }elseif($name=="add_edit_faq_support"){

            $validator=\Validator::make($req->all(), [
                'faq_file'=> 'required|mimes:pdf',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            if($req->id){

                $faqSupport = FaqSupport::find($req->id);
                $data = $req->all();

                if($req->hasFile('faq_file')) {
                    // Get the old file name
                    $oldFileName = $faqSupport->faq_file;

                    $originName = $req->file('faq_file')->getClientOriginalName();
                    $fileName = pathinfo($originName, PATHINFO_FILENAME);
                    $extension = $req->file('faq_file')->getClientOriginalExtension();
                    $newFileName = $fileName . time() . '.' . $extension;
                    $req->file('faq_file')->move(public_path('faq_support'), $newFileName);

                    $data['faq_file'] = $newFileName;

                    // Delete the old file if it exists
                    $oldFilePath = public_path('faq_support') . '/' . $oldFileName;
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                }
                $faqSupport->update($data);

            }else{

                $data = $req->all();

                if($req->hasFile('faq_file')) {
                    $originName = $req->file('faq_file')->getClientOriginalName();
                    $fileName = pathinfo($originName, PATHINFO_FILENAME);
                    $extension = $req->file('faq_file')->getClientOriginalExtension();
                    $fileName =$fileName.time().'.'.$extension;

                    $req->file('faq_file')->move(public_path('faq_support'), $fileName);
                    $data['faq_file']=$fileName;
                }

                FaqSupport::create($data);

            }
            return response(['msg'=>"Saved Successfully"]);

        }elseif($name=="create_user_wise_package_amount"){

            $validator=\Validator::make($req->all(), [
                'client_id' => 'required',
                'package_amount' => 'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $client =  User::find($req->client_id);
            $client->package_amount = $req->package_amount;
            $client->update();

            return response(['msg'=>"User package amount has been updated successfully"]);

        }elseif($name=="edit_user_wise_package_amount"){

            $validator=\Validator::make($req->all(), [
                'package_amount' => 'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $client =  User::find($req->id);
            $client->package_amount = $req->package_amount;
            $client->update();

            return response(['msg'=>"User package amount has been updated successfully"]);

        }elseif($name=="add_edit_terms_condition"){

            $validator=\Validator::make($req->all(), [
                'upload_file'=> 'required|mimes:pdf',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            if($req->id){

                $terms_condition = TermsCondition::find($req->id);
                $data = $req->all();

                if($req->hasFile('upload_file')) {
                    // Get the old file name
                    $oldFileName = $terms_condition->upload_file;

                    $originName = $req->file('upload_file')->getClientOriginalName();
                    $fileName = pathinfo($originName, PATHINFO_FILENAME);
                    $extension = $req->file('upload_file')->getClientOriginalExtension();
                    $newFileName = $fileName . time() . '.' . $extension;
                    $req->file('upload_file')->move(public_path('terms_condition'), $newFileName);

                    $data['upload_file'] = $newFileName;

                    // Delete the old file if it exists
                    $oldFilePath = public_path('terms_condition') . '/' . $oldFileName;
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                }
                $terms_condition->update($data);

            }else{

                $data = $req->all();

                if($req->hasFile('upload_file')) {
                    $originName = $req->file('upload_file')->getClientOriginalName();
                    $fileName = pathinfo($originName, PATHINFO_FILENAME);
                    $extension = $req->file('upload_file')->getClientOriginalExtension();
                    $fileName =$fileName.time().'.'.$extension;

                    $req->file('upload_file')->move(public_path('terms_condition'), $fileName);
                    $data['upload_file']=$fileName;
                }

                TermsCondition::create($data);

            }
            return response(['msg'=>"Saved Successfully"]);

        }

        return response(['msg'=>'No name argument found.'], 403);

    }

}
