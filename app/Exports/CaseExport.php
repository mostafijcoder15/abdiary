<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use App\Models\CaseRegistration;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class CaseExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected $caseList;

    public function __construct(Collection $caseList)
    {
        $this->caseList = $caseList;
    }

    public function collection()
    {
        return $this->caseList;
    }

    public function headings(): array
    {
        return [
            'Date',
            'Case Number',
            'Next Date',
            'Claimants',
            'Claimants Lawyer',
            'Respondents',
            'Respondents Lawyer',
            'Sectary',
            'Arbitrator-1',
            'Arbitrator-2',
            'Arbitrator-3',
            'Arbitrator-4',
            'Chairman',
            'Mobile No',
            'Status',
        ];
    }
}
