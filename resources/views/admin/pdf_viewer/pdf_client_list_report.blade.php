<!DOCTYPE html>
<html lang="bn">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>


    <style>
        body {
            font-family: 'Quicksand', sans-serif !important;
            line-height: 1.5;
        }

        #customers {
            /* font-family: Arial, Helvetica, sans-serif; */
            border-collapse: collapse;
            width: 100%;
            font-size:12px !important;
            /* word-wrap: break-word; */
            /* page-break-after: always; */
        }

        #customers td, #customers th {
            border: 1px solid #ddd;
            padding: 8px;
            word-wrap: break-word;
        }

        #customers tr:nth-child(even){background-color: #f2f2f2;}

        #customers tr:hover {background-color: #ddd;}

        #customers th {
            padding-top: 12px;
            padding-bottom: 12px;
            text-align: left;
            background-color: #d7d7d7;
            color: #272727;
        }

    </style>
</head>


<body>
    <span style="text-align:left;margin:0; font-size: 10px;">
        {{ date('d-m-Y') }}
   </span>
    <h2 style="text-align:center;margin:0;">
        Arbitrators Diary
   </h2>

    <h4 style="text-align:center;margin:0;">
        Client List Report
   </h4>
   <br>

    <table class="table" id="customers" autosize="1" style="table-layout:fixed;">
        <thead>
            <tr>
                <th style="width:5%;">#</th>
                <th style="width:8%;"> <!--তারিখ--> Date </th>
                <th style="width:10%;"> <!-- মামলা নং -->  Case No. </th>
                <th style="width:12%;"> <!--বাদীর নাম --> Claimants </th>
                <th style="width:13%;"> <!--বাদীর উকিল --> Claimants Lawyer  </th>
                <th style="width:12%;"> <!-- বিবাদীর নাম --> Respondents </th>
                <th style="width:14%;"> <!--বিবাদীর উকিল --> Respondents Lawyer </th>
                {{-- <th style="width:9%;">  Mobile No. </th> --}}
                <th style="width:8%;"> <!--পরবর্তী তারিখ --> Next Date </th>
                <th style="width:9%;"> <!--স্ট্যাটাস --> Status </th>
            </tr>
        </thead>
        <tbody>
            @if(count($case_infos) > 0)
            @foreach($case_infos as $key=>$row)
            <tr>
                <td style="width: 5%;">{{ $key+1 }}</td>
                <td style="font-size: 11px; width:8%;" >{{ $row->case_date }}</td>
                <td style="width:10%;">{{ $row->case_number }}</td>
                <td style="width:12%;">{{ $row->plaintiff_name }}</td>
                <td style="width:14%;">{{ $row->plaintiff_lawer }}</td>
                <td style="width:12%;">{{ $row->defendant_name }}</td>
                <td style="width:14%;">{{ $row->defendant_lawer }}</td>
                {{-- <td style="font-size: 11px;width:9%; text-align: justify;">{{ $row->mobile_no }}</td> --}}
                <td style="font-size: 11px; width:8%; text-align: left;">@if(!empty($row->next_date)){{ date('d-m-Y h:i A', strtotime($row->next_date))}} @endif</td>
                <td style="width:9%;">{{ $row->status_name->name ?? "" }}</td>
            </tr>
            @endforeach
            @else
            <tr><td colspan="10" class="text-center text-danger">No data found!.</td></tr>
            @endif
        </tbody>

    </table>

</body>

</html>
