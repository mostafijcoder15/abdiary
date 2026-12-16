<!DOCTYPE html>
<html lang="bn">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>

    <!-- Bootstrap CSS -->
    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css"> --}}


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


        #case_details{
            border-collapse: collapse;
            width: 100%;
            font-size: 11px;
            table-layout:fixed;
            word-wrap: break-word;
        }

        #case_details th  {
            padding-top:5px;
            padding-bottom: 6px;
            padding-left: 2px;
            text-align: left;
            /* background-color: #d7d7d7; */
            color: #272727;
            font-weight: 700;
            /* border: 1px solid #ddd; */
        }

        #case_details td  {
            /* border: 1px solid #ddd; */
            padding: 5px;
            word-wrap: break-word;
        }

        #case_details tr:nth-child(even){background-color: #f2f2f2;}

        .table-cell {
            /* border: 1px solid #ddd; */
            padding: 5px;
            max-width: 100%;
            display: flex;
            flex-flow: row wrap;
            /* flex: 1 100%; */
        }

    </style>
</head>


<body>
    <span style="text-align:left;margin:0; font-size: 10px;">
        {{ date('d-m-Y') }}
   </span>

    <h3 style="text-align:center;margin:0;">
         {{$client_case_details[0]->client->house_name}}
   </h3>

    <h4 style="text-align:center;margin:0;font-size:12px;font-weight: bold;">
        Case No: {{$client_case_details[0]->case_number}}
    </h4>

    <h4 style="text-align:center;margin:0;font-size:12px;font-weight: bold;">
        Status: {{$client_case_details[0]->status_name->name ?? ''}}
   </h4>

   <br>
   <div class="table-cell" style="font-size: 13px;">
        <h4 style="text-align:center;margin:0;">
         Case Details
        </h4>
   </div>
   <hr>
    <table class="table" id="case_details">
        <tr>
            <th width="20%" style="font-weight: 700;">Reg. Date</th>
            <td width="30%">{{$client_case_details[0]->case_date}}</td>
            <th width="20%" style="font-weight: 700;">Next Date</th>
            <td width="30%">{{$client_case_details[0]->next_date?date('d-m-Y', strtotime($client_case_details[0]->next_date)):""}}</td>
        </tr>
        <tr>
            <th width="20%" style="font-weight: 700;">Claimants</th>
            <td width="30%">{{$client_case_details[0]->plaintiff_name}}</td>
            <th width="20%" style="font-weight: 700;">Claimants Lawyer</th>
            <td width="30%">{{$client_case_details[0]->plaintiff_lawer}}</td>
        </tr>
        <tr>
            <th width="20%" style="font-weight: 700;">Respondents</th>
            <td width="30%">{{$client_case_details[0]->defendant_name}}</td>
            <th width="20%" style="font-weight: 700;">Respondents Lawyer</th>
            <td width="30%">{{$client_case_details[0]->defendant_lawer}}</td>
        </tr>

        <tr>
            <th width="20%" style="font-weight: 700;">Secretary</th>
            <td width="30%">{{$client_case_details[0]->secretary_info?$client_case_details[0]->secretary_info->name:''}}</td>
            <th width="20%" style="font-weight: 700;">Chairman</th>
            <td width="30%">{{$client_case_details[0]->five_complainant_info?$client_case_details[0]->five_complainant_info->name:""}}</td>
        </tr>

        <tr>
            <th width="20%" style="font-weight: 700;">Arbitrator - 1</th>
            <td width="30%">{{$client_case_details[0]->complainant_info?$client_case_details[0]->complainant_info->name:''}}</td>
            <th width="20%" style="font-weight: 700;">Arbitrator - 2</th>
            <td width="30%">{{$client_case_details[0]->second_complainant_info?$client_case_details[0]->second_complainant_info->name:''}}</td>
        </tr>
        <tr>
            <th width="20%" style="font-weight: 700;">Arbitrator - 3</th>
            <td width="30%">{{$client_case_details[0]->third_complainant_info?$client_case_details[0]->third_complainant_info->name:""}}</td>
            <th width="20%" style="font-weight: 700;">Arbitrator - 4</th>
            <td width="30%">{{$client_case_details[0]->four_complainant_info?$client_case_details[0]->four_complainant_info->name:""}}</td>
        </tr>
    </table>

    <div class="table-cell" style="font-size: 12px; border-top:1px solid #ddd;">
        <span>Mobile No : </span>  <span style="margin-left: 5px;">{{$client_case_details[0]->mobile_no}}</span>
    </div>

    <br>

    <h4 style="text-align:center;margin:0; font-size:13px;">Next Date Case Info</h4>
    <br>

    <table class="table" id="customers" style="table-layout:fixed;word-wrap: break-word;">
        <thead>
            <tr>
                <th width="8%">SL No.</th>
                <th width="20%">Date</th>
                <th width="30%">Fixed For</th>
                <th width="30%">Remarks</th>
                <th width="13%">Status</th>
            </tr>
        </thead>
        <tbody>
            {{-- @php $sum = 0 ; @endphp --}}
            @foreach($client_case_details[0]['next_case'] as $key => $item)
                {{-- @php $sum +=$item->payment; @endphp --}}
                <tr>
                    <td width="8%">{{ $key + 1 }}</td>
                    <td width="20%">@if(!empty($item['next_date'])) {{ date('d-m-Y H:i A', strtotime($item['next_date'])) }} @endif</td>
                    <td width="30%">{{ $item['case_rejon'] }}</td>
                    <td width="30%">{{$item->remark?$item->remark:''}}</td>
                    <td width="12%">
                        @if ($item->status_name)
                            {{ $item->status_name->name  }}
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
<!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    {{-- <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js"></script> --}}

</body>

</html>
