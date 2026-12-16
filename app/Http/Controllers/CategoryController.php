<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StatusSetting;
use App\Models\FaqSupport;

class CategoryController extends Controller
{


    public function statusSetting(){

        $data['status_setting'] =StatusSetting::orderBy(
            'name','ASC'
        )->get();

        return view('admin.status_setting.list',$data);
    }

    public function faqSupport()
    {
        $data['faqSupport'] = FaqSupport::first();
        return view('admin.faq_support.list',$data);
    }

    public function termsCondition()
    {
       $data['terms_condition'] = \DB::table('terms_conditions')->first();
       return view('admin.terms_condition.list',$data);
    }
}
