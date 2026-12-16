<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCaseRegistrationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $rules = [];
        $rules['plaintiff_name']       = 'required|string|min:3|max:150';
        $rules['plaintiff_lawer']      = 'required|string|min:3|max:150';
        $rules['defendant_name']       = 'required|string|min:3|max:150';
        $rules['defendant_lawer']      = 'required|string|min:3|max:150';
        $rules['complainant']          = 'required';
        $rules['second_complainant']   = 'required';
        // $rules['third_complainant']    = 'required';
        // $rules['four_complainant']     = 'required';
        $rules['five_complainant']     = 'required';
        $rules['secretary']            = 'required';
        $rules['mobile_no']            = 'required|string|min:10|max:250';
        $rules['case_number']          = 'required|min:3|max:150|regex:/^[0-9]+(\/[0-9]+)*$/';
        $rules['case_date']            = 'required';

        return $rules;
    }
}
