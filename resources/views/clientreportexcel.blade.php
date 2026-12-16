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
        
        
        $h_style = 'style="width:150px;text-align:center;font-size:45px;word-wrap: break-word;border: 1px solid #222;"';
        $td_style = 'style="width:120px; border: 1px solid #222; text-align:center;font-size:35px; word-wrap: break-word;"';
    @endphp

    <h3 class="langBn" style="text-align:center;margin:0;">
        সাসটেইনেবল এন্টারপ্রাইজ প্রজেক্ট (এসইপি)
    </h3>
    <h4 class="langBn" style="text-align:center;margin-top:0;">
        মাসিক অগ্রগতি প্রতিবেদন
    </h4>
    {{-- <table class="table">
        <thead>
            <tr>
                <td class="text-center langEn">PO Code</td>
                <td> {{ $poinfo['po'][0]['po_code'] }}</td>
                <td class="text-center langEn">Month/Year</td>
                <td class="langEn"> {{ $poinfo['month'] }}</td>
                <td class="langEn"> {{ $poinfo['year'] }}</td>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center langEn">PO Name</td>
                <td class="text-left langEn" colspan="4"> {{ $poinfo['po'][0]['po_name_en'] }} </td>
            </tr>

        </tbody>
    </table> --}}

    <br><br>

    <table>
        <thead>
            <tr>
                <th colspan="14" {!! $h_style !!} class="langBn">১২ । পরিবেশ উন্নয়নে লক্ষ্যমাত্রা ও অর্জন</th>
            </tr>
            <tr>
                <th rowspan="3" {!! $h_style !!} class="langBn">ক্রঃ নং</th>
                <th rowspan="3" {!! $h_style !!} class="langBn">
                    শাখার নাম
                </th>
                <th colspan="12" {!! $h_style !!} class="langBn">
                    পরিবেশ উন্নয়নে উদ্যোক্তার অঙ্গীকার মোতাবেক লক্ষ্যমাত্রা অর্জন</th>
            </tr>
            <tr>
                <th colspan="2" {!! $h_style !!} class="langBn">বিগত সকল মাসের অবাস্তবায়িত লক্ষ্যমাত্রা</th>
                <th colspan="2" {!! $h_style !!} class="langBn">চলতি মাসের নতুন লক্ষ্যমাত্রা</th>
                <th colspan="2" {!! $h_style !!} class="langBn">চলতি মাসের মোট অর্জন</th>
                <th colspan="2" {!! $h_style !!} class="langBn">ক্রমপুঞ্জিভুত লক্ষ্যমাত্রা</th>
                <th colspan="2" {!! $h_style !!} class="langBn">ক্রমপুঞ্জিভুত অর্জন</th>
                <th colspan="2" {!! $h_style !!} class="langBn">মাস শেষে অবাস্তবায়িত লক্ষ্যমাত্রা</th>
            </tr>
            <tr>
                <th {!! $h_style !!} class="langBn">উদ্যোক্তার সংখ্যা</th>
                <th {!! $h_style !!} class="langBn">পরিবেশ সংশিষ্ট উন্নয়নমূলক কর্মকান্ডের সংখ্যা</th>
                <th {!! $h_style !!} class="langBn">উদ্যোক্তার সংখ্যা</th>
                <th {!! $h_style !!} class="langBn">পরিবেশ সংশিষ্ট উন্নয়নমূলক কর্মকান্ডের সংখ্যা</th>
                <th {!! $h_style !!} class="langBn">উদ্যোক্তার সংখ্যা</th>
                <th {!! $h_style !!} class="langBn">পরিবেশ সংশিষ্ট উন্নয়নমূলক কর্মকান্ডের সংখ্যা</th>
                <th {!! $h_style !!} class="langBn">উদ্যোক্তার সংখ্যা</th>
                <th {!! $h_style !!} class="langBn">পরিবেশ সংশিষ্ট উন্নয়নমূলক কর্মকান্ডের সংখ্যা</th>
                <th {!! $h_style !!} class="langBn">উদ্যোক্তার সংখ্যা</th>
                <th {!! $h_style !!} class="langBn">পরিবেশ সংশিষ্ট উন্নয়নমূলক কর্মকান্ডের সংখ্যা</th>
                <th {!! $h_style !!} class="langBn">উদ্যোক্তার সংখ্যা</th>
                <th {!! $h_style !!} class="langBn">পরিবেশ সংশিষ্ট উন্নয়নমূলক কর্মকান্ডের সংখ্যা</th>
            </tr>
        </thead>
        <tbody>
            {{-- @foreach ($environmentalDevelopmentData as $key => $item)
                <tr>
                    <td {!! $td_style !!}>{{ $key + 1 }}</td>
                    <td {!! $td_style !!}>{{ $item['branch_name'] }}</td>
                    <td {!! $td_style !!}>{{ $item['lm_unachieved_me_num'] }}</td>
                    <td {!! $td_style !!}>{{ $item['lm_unachieved_work_num'] }}</td>
                    <td {!! $td_style !!}>{{ $item['cm_target_me_num'] }}</td>
                    <td {!! $td_style !!}>{{ $item['cm_target_work_num'] }}</td>
                    <td {!! $td_style !!}>{{ $item['cm_total_achieved_me_num'] }}</td>
                    <td {!! $td_style !!}>{{ $item['cm_total_achieved_work_num'] }}</td>
                    <td {!! $td_style !!}>{{ $item['cumulative_target_me_num'] }}</td>
                    <td {!! $td_style !!}>{{ $item['cumulative_target_work_num'] }}</td>
                    <td {!! $td_style !!}>{{ $item['cumulative_achieved_me_num'] }}</td>
                    <td {!! $td_style !!}>{{ $item['cumulative_achieved_work_num'] }}</td>
                    <td {!! $td_style !!}>{{ $item['month_end_unachieved_me_num'] }}</td>
                    <td {!! $td_style !!}>{{ $item['month_end_unachieved_work_num'] }}</td>
                </tr>
            @endforeach --}}
        </tbody>
    </table>

    <br><br>

    <table>
        <thead>
            <tr>
                <th colspan="14" {!! $h_style !!} class="langBn">পরিবেশ উন্নয়নের প্র্যাকটিস সমূহ সার্বিক
                    লক্ষ্যমাত্রা</th>
            </tr>
            <tr>
                <td rowspan="3" {!! $h_style !!} class="langBn">ক্রঃ নং</td>
                <td rowspan="3" {!! $h_style !!} class="langBn">প্র্যাকটিস</td>
                <td colspan="12" {!! $h_style !!} class="langBn">পরিবেশ উন্নয়নে উদ্যোক্তার অঙ্গীকার মোতাবেক
                    লক্ষ্যমাত্রা
                    অর্জন
                </td>
            </tr>
            <tr>
                <td colspan="2" {!! $h_style !!} class="langBn">বিগত সকল মাসের অবাস্তবায়িত লক্ষ্যমাত্রা</td>
                <td colspan="2" {!! $h_style !!} class="langBn">চলতি মাসের নতুন লক্ষ্যমাত্রা</td>
                <td colspan="2" {!! $h_style !!} class="langBn">চলতি মাসের মোট অর্জন</td>
                <td colspan="2" {!! $h_style !!} class="langBn">ক্রমপুঞ্জিভুত লক্ষ্যমাত্রা</td>
                <td colspan="2" {!! $h_style !!} class="langBn">ক্রমপুঞ্জিভুত অর্জন</td>
                <td colspan="2" {!! $h_style !!} class="langBn">মাস শেষে অবাস্তবায়িত লক্ষ্যমাত্রা</td>
            </tr>
            <tr>
                <th {!! $h_style !!} class="langBn">উদ্যোক্তার সংখ্যা</th>
                <th {!! $h_style !!} class="langBn">পরিবেশ সংশিষ্ট উন্নয়নমূলক কর্মকান্ডের সংখ্যা</th>
                <th {!! $h_style !!} class="langBn">উদ্যোক্তার সংখ্যা</th>
                <th {!! $h_style !!} class="langBn">পরিবেশ সংশিষ্ট উন্নয়নমূলক কর্মকান্ডের সংখ্যা</th>
                <th {!! $h_style !!} class="langBn">উদ্যোক্তার সংখ্যা</th>
                <th {!! $h_style !!} class="langBn">পরিবেশ সংশিষ্ট উন্নয়নমূলক কর্মকান্ডের সংখ্যা</th>
                <th {!! $h_style !!} class="langBn">উদ্যোক্তার সংখ্যা</th>
                <th {!! $h_style !!} class="langBn">পরিবেশ সংশিষ্ট উন্নয়নমূলক কর্মকান্ডের সংখ্যা</th>
                <th {!! $h_style !!} class="langBn">উদ্যোক্তার সংখ্যা</th>
                <th {!! $h_style !!} class="langBn">পরিবেশ সংশিষ্ট উন্নয়নমূলক কর্মকান্ডের সংখ্যা</th>
                <th {!! $h_style !!} class="langBn">উদ্যোক্তার সংখ্যা</th>
                <th {!! $h_style !!} class="langBn">পরিবেশ সংশিষ্ট উন্নয়নমূলক কর্মকান্ডের সংখ্যা</th>
            </tr>
        </thead>
        <tbody>
            {{-- @foreach ($environmentalPracticeData as $key => $item)
                <tr>
                    <td {!! $td_style !!} class="langBn">{{ $key + 1 }}</td>
                    <td {!! $td_style !!} class="langBn">{{ $item['practice_name'] }}</td>
                    <td {!! $td_style !!} class="langBn">{{ $item['lm_unachieved_me_num'] }}</td>
                    <td {!! $td_style !!} class="langBn">{{ $item['lm_unachieved_work_num'] }}</td>
                    <td {!! $td_style !!} class="langBn">{{ $item['cm_target_me_num'] }}</td>
                    <td {!! $td_style !!} class="langBn">{{ $item['cm_target_work_num'] }}</td>
                    <td {!! $td_style !!} class="langBn">{{ $item['cm_total_achieved_me_num'] }}</td>
                    <td {!! $td_style !!} class="langBn">{{ $item['cm_total_achieved_work_num'] }}</td>
                    <td {!! $td_style !!} class="langBn">{{ $item['cumulative_target_me_num'] }}</td>
                    <td {!! $td_style !!} class="langBn">{{ $item['cumulative_target_work_num'] }}</td>
                    <td {!! $td_style !!} class="langBn">{{ $item['cumulative_achieved_me_num'] }}</td>
                    <td {!! $td_style !!} class="langBn">{{ $item['cumulative_achieved_work_num'] }}</td>
                    <td {!! $td_style !!} class="langBn">{{ $item['month_end_unachieved_me_num'] }}</td>
                    <td {!! $td_style !!} class="langBn">{{ $item['month_end_unachieved_work_num'] }}</td>
                </tr>
            @endforeach --}}
        </tbody>
    </table>

</body>

</html>
