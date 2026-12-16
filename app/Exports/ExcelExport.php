<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ExcelExport implements FromView
{
    private $data;

    public function __construct($data)
    {
        $this->data = $data;
    }


    public function view(): View
    {
        $data = $this->data;
        $template = "clientreportexcel";
        $title =  "ClientExcel" . '(' . date('Y-m-d') . ')' . '.xlsx';
       
        return view($template, [
            'data' => $data,
            'title' => $title,
        ]);
    
    }
}
