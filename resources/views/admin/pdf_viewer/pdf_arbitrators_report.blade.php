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
            font-size:12px;
            /* word-wrap: break-word; */
            /* page-break-after: always; */
        }

        #customers td, #customers th {
            border: 1px solid #ddd;
            padding: 8px;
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
        Arbitrator's Report
   </h4>
   <h3 style="text-align:center;margin:0;">{{ $user->name ?? '' }}</h5>
   <br><br>

    <table class="table" id="customers" autosize="1" style="overflow: wrap">>
        <thead>
            <tr>
                <th>#</th>
                <th> <!--Case Date-->  Date </th>
                <th> <!--Case Number--> Case No. </th>
                <th> <!--Plaintiff Name--> Claimants </th>
                <th> <!--Plaintiff Lawer--> Claimants Lawyer </th>
                <th> <!--Defendant Name--> Respondents </th>
                <th> <!--Defendant Lawer--> Respondents Lawyer </th>
                <th> <!--Next Date--> Next Date </th>
                <th> <!--Status--> Status </th>
            </tr>
        </thead>
        <tbody>
            @foreach($case_infos as $key=>$row)
            <tr>
            {{-- <td>{{ $page_sl->sl($key) }}</td> --}}
                <td>{{ $key+1 }}</td>
                <td style="font-size: 11px; width:8%;" >{{ $row->case_date }}</td>
                <td>{{ $row->case_number }}</td>
                <td>{{ $row->plaintiff_name }}</td>
                <td>{{ $row->plaintiff_lawer }}</td>
                <td>{{ $row->defendant_name }}</td>
                <td>{{ $row->defendant_lawer }}</td>
                <td style="font-size: 11px; width:8%;">@if(!empty($row->next_date)){{ date('d-m-Y', strtotime($row->next_date))}} @endif</td>
                <td>{{ $row->status_name->name ?? "" }}</td>
                </tr>
            @endforeach

        </tbody>

    </table>

</body>

</html>
