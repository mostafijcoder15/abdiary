<?php
namespace App\Repository;
use App\Interface\CaseRegistrationInterface;
use App\Models\CaseRegistration;
class CaseRegistrationRepository implements CaseRegistrationInterface
{
    public function index()
    {
        $user_id                = Auth()->user()->id;
        $caseinfos              = CaseRegistration::latest()->where('user_id',$user_id)->get();
        return $caseinfos;
    }

    public function store($request)
    {
       $all_complainant_id =  ($request->complainant?$request->complainant.',':'') . ($request->second_complainant?$request->second_complainant.',':'') . ($request->third_complainant?$request->third_complainant.',':'') . ($request->four_complainant?$request->four_complainant.',':'') . ($request->five_complainant?$request->five_complainant:'');

       $user_id                    = Auth()->user()->id;
        $Data                       = new CaseRegistration();
        $Data->all_complainant_id   = $all_complainant_id?$all_complainant_id:'';
        $Data->plaintiff_name       = $request->plaintiff_name;
        $Data->plaintiff_lawer      = $request->plaintiff_lawer;
        $Data->defendant_name       = $request->defendant_name;
        $Data->defendant_lawer      = $request->defendant_lawer;
        $Data->complainant          = $request->complainant;
        $Data->second_complainant   = $request->second_complainant;
        $Data->third_complainant    = $request->third_complainant;
        $Data->four_complainant     = $request->four_complainant;
        $Data->five_complainant     = $request->five_complainant;
        $Data->mobile_no            = $request->mobile_no;
        $Data->case_number          = $request->case_number;
        // $Data->case_amount          = $request->case_amount;
        $Data->case_date            = $request->case_date;
        $Data->user_id              = $user_id;
        $Data->secretary            = $request->secretary;
        $Data->status               = 1;
        $Data->save();
        return $Data;
    }

    // public function edit()
    // {
    //     //
    // }

    public function update($request)
    {
        $Data                       = CaseRegistration::where('id', $request->id)->first();
        $Data->plaintiff_name       = $request->plaintiff_name;
        $Data->plaintiff_lawer      = $request->plaintiff_lawer;
        $Data->defendant_name       = $request->defendant_name;
        $Data->defendant_lawer      = $request->defendant_lawer;
        $Data->complainant          = $request->complainant;
        $Data->second_complainant   = $request->second_complainant;
        $Data->third_complainant    = $request->third_complainant;
        $Data->four_complainant     = $request->four_complainant;
        $Data->five_complainant     = $request->five_complainant;
        $Data->mobile_no            = $request->mobile_no;
        $Data->case_number          = $request->case_number;
        // $Data->case_amount          = $request->case_amount;
        $Data->case_date            = $request->case_date;
        $Data->secretary            = $request->secretary;
        $Data->save();
        return $Data;
    }

    // public function delete()
    // {
    //     // $category = Category::where('id', $category->id)->delete();
    //     // return $category;
    // }

}
