<!DOCTYPE html>
<html lang="bn">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>


    <style>
        body {
            font-family: 'Roboto, sans-serif';
            line-height: 1.5;
        }

        .langEn {
            font-family: 'Roboto, sans-serif';
            line-height: 1.5;
        }

        .langBn {
            font-family: 'nikosh, sans-serif' !important;
            line-height: 1.55;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table tr th,
        .table tr td {
            padding: 8px;
            border: 1px solid #bbdda5;
        }

        .text-center {
            text-align: center !important;
        }

        .text-left {
            text-align: left !important;
        }

        .text-right {
            text-align: right !important;
        }

        .m-0 {
            margin: 0 !important;
        }

        .mt-0 {
            margin-top: 0 !important;
        }

        .mb-0 {
            margin-bottom: 0 !important;
        }
    </style>
</head>


<body>
    @php


        $h_style = 'style="width:150px;text-align:center;font-size:50px;word-wrap: break-word;border: 1px solid #222;"';
        $h2nd_style = 'style="width:120px;text-align:center;font-size:12px;word-wrap: break-word;border: 1px solid #222;"';
        $td_style = 'style="width:120px; border: 1px solid #222; text-align:center;font-size:50px; word-wrap: break-word;"';
        $td2nd_style = 'style="width:120px; border: 1px solid #222; text-align:center;font-size:12px; word-wrap: break-word;"';
        $tdsum_style = 'style="width:120px;  text-align:center;font-size:20px; word-wrap: break-word;"';
    @endphp

    <h3 class="langBn" style="text-align:center;margin:0;">
         Client : {{$datas[0]->client->house_name}}

    </h3>


    <br><br>

    <table>
        <thead>
            <tr>
                <th colspan="15" {!! $h_style !!} class="langEn">Case Details</th>
            </tr>
            <tr>
                <th {!! $h_style !!} class="langEn">Date</th>
                <th {!! $h_style !!} class="langEn">Case No.</th>
                <th {!! $h_style !!} class="langEn">Claimants</th>
                <th {!! $h_style !!} class="langEn">Claimants Lawyer</th>
                <th {!! $h_style !!} class="langEn">Respondents</th>
                <th {!! $h_style !!} class="langEn">Respondents Lawyer</th>
                <th {!! $h_style !!} class="langEn">Mobile No. </th>
                <th {!! $h_style !!} class="langEn">Secretary</th>
                <th {!! $h_style !!} class="langEn">Arbitrator - 1</th>
                <th {!! $h_style !!} class="langEn">Arbitrator - 2</th>
                @if($datas[0]->third_complainant_info)
                <th {!! $h_style !!} class="langEn">Arbitrator - 3</th>
                @endif
                 @if($datas[0]->four_complainant_info)
                <th {!! $h_style !!} class="langEn">Arbitrator - 4</th>
                @endif
                <th {!! $h_style !!} class="langEn">Chairman</th>
                <th {!! $h_style !!} class="langEn">Next Date</th>
                <th {!! $h_style !!} class="langEn">Status</th>

            </tr>
        </thead>
        <tbody>
            <tr>
                <td {!! $td_style !!}>{{$datas[0]->case_date}}</td>
                <td {!! $td_style !!}>{{$datas[0]->case_number}}</td>
                <td {!! $td_style !!}>{{$datas[0]->plaintiff_name}}</td>
                <td {!! $td_style !!}>{{$datas[0]->plaintiff_lawer}}</td>
                <td {!! $td_style !!}>{{$datas[0]->defendant_name}}</td>
                <td {!! $td_style !!}>{{$datas[0]->defendant_lawer}}</td>
                <td {!! $td_style !!}>{{$datas[0]->mobile_no}}</td>
                <td {!! $td_style !!}>{{$datas[0]->secretary_info?$datas[0]->secretary_info->name:''}}</td>
                <td {!! $td_style !!}>{{$datas[0]->complainant_info?$datas[0]->complainant_info->name:''}}</td>
                <td {!! $td_style !!}>{{$datas[0]->second_complainant_info?$datas[0]->second_complainant_info->name:''}}</td>
                 @if($datas[0]->third_complainant_info)
                <td {!! $td_style !!}>{{$datas[0]->third_complainant_info?$datas[0]->third_complainant_info->name:""}}</td>
                 @endif
                @if($datas[0]->four_complainant_info)
                <td {!! $td_style !!}>{{$datas[0]->four_complainant_info?$datas[0]->four_complainant_info->name:""}}</td>
                @endif

                <td {!! $td_style !!}>{{$datas[0]->five_complainant_info?$datas[0]->five_complainant_info->name:""}}</td>

                <td {!! $td_style !!}>{{$datas[0]->next_date?date('d-m-Y', strtotime($datas[0]->next_date)):""}} </td>
                <td {!! $td_style !!}>{{$datas[0]->status_name->name ?? ""}} </td>
            </tr>

        </tbody>
    </table>

    <br><br>

    <table>
        <thead>
            <tr>
                <th colspan="5" {!! $h2nd_style !!} class="langBn">Next date case info</th>
            </tr>

            <tr>
                <th {!! $h2nd_style !!} class="langEn">SL No.</th>
                <th {!! $h2nd_style !!} class="langEn">Date</th>
                <th {!! $h2nd_style !!} class="langEn">For</th>
                {{-- <th {!! $h2nd_style !!} class="langEn">Payment</th> --}}
                <th {!! $h2nd_style !!} class="langEn">Remarks</th>
                <th {!! $h2nd_style !!} class="langEn">Status</th>
            </tr>
        </thead>
        <tbody>
            @php $sum = 0 ; @endphp
            @foreach($datas[0]['next_case'] as $key => $item)
                @php $sum +=$item->payment; @endphp

                <tr>
                    <td {!! $td2nd_style !!} class="langEn">{{ $key + 1 }}</td>
                    <td {!! $td2nd_style !!} class="langEn">@if(!empty($item['next_date'])) {{ date('d-m-Y', strtotime($item['next_date'])) }} @endif</td>
                    <td {!! $td2nd_style !!} class="langEn">{{ $item['case_rejon'] }}</td>
                    {{-- <td {!! $td2nd_style !!} class="langEn">{{$item->payment}}{{$item->payment? '.00':'00'}}</td> --}}
                    <td {!! $td2nd_style !!} class="langEn">{{$item->remark?$item->remark:''}}</td>
                    <td {!! $td2nd_style !!} class="langEn">
                        @if ($item->status_name)
                            {{ $item->status_name->name  }}
                        @endif
                    </td>
                </tr>
            @endforeach
            {{-- <tr>
                <td colspan="6"  {!! $tdsum_style !!} class="langEn"></td>
            </tr> --}}
                {{-- <tr>
                    <td colspan="3"  {!! $tdsum_style !!} class="langBn">
                    Total paid amoun :
                    </td>
                    <td {!! $tdsum_style !!} class="langBn">
                    {{$sum?$sum:''}}{{$sum ? '.00':'00'}}
                    </td>
                    <td colspan="2"></td>
                </tr> --}}
        </tbody>
    </table>

</body>

</html>
