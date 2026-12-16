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
        Arbitrators List
   </h4>
   <br><br>

    <table class="table" id="customers" autosize="1" style="overflow: wrap">>
        <thead>
            <tr>
                <th style="width: 10px;">#</th>
                <th style="width: 32px;"> Name</th>
                <th style="width: 15px;">Designation</th>
                <th style="width: 27px;">Email</th>
                <th style="width: 10px;">Register Date</th>
                <th style="width: 6px; text-align:center;">Status</th>
            </tr>
        </thead>
        <tbody>
            @if(count($arbitrators) > 0)
            @foreach($arbitrators as $key=>$row)
            <tr>
                <td style="width: 10px;">{{ $key+1 }}</td>
                <td style="width: 32px;">{{ $row->name }}</td>
                <td style="width: 15px;">{{ $row->designation }}</td>
                <td style="width: 27px;">{{ $row->email }}</td>
                <td style="width: 10px;"> @if(!empty($row->reg_date)){{ date('d-m-Y', strtotime($row->reg_date))}} @endif</td>
                <td style="width: 6px; text-align:center;">
                    @if($row->status==1)
                        <span>Active</span>
                    @else
                        <span>Inactive</span>
                    @endif
                </td>
            </tr>
            @endforeach
            @else
            <tr><td colspan="6" class="text-center text-danger">No data found!.</td></tr>
            @endif
        </tbody>

    </table>

</body>

</html>
