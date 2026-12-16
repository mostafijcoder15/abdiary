@extends('admin.sub_contents.base')
@section('main')
<style>
    #department .pagination .page-item .page-link {
        padding: 4px 8px !important;
       font-size: 12px !important;
    }
</style>

{{-- <div class="card-header">
    <h3 class="card-title btn btn2"> <!--Case List--> Total Cases ({{count($case_infos)}})</h3>
</div> --}} 

<div class="col-md-12 d-flex mt-3">
    <div class="col-md-6">
        <h3 class="card-title btn btn2"> <!--Case List--> Total ({{count($case_infos)}})</h3>
    </div>
    <div class="col-md-6 text-right">
        <a href="{{url("dashboard/complainant/report/pdf-arbitrators-report/?complainant_id={$client_id}&status_id={$status_id}") }}" class="btn btn-danger btn-sm"   title="Download" >PDF Download</a>

    </div>
</div>

<div class="table-responsive mt-3">
    <table class="table table-bordered list_table"  id="order_table">
        <thead>
            <th>#</th>
            <th> <!--Case Date-->  Date </th>
            <th> <!--Case Number--> Case No. </th>
            <th> <!--Plaintiff Name--> Claimants </th>
            <th> <!--Plaintiff Lawer--> Claimants Lawyer </th>
            <th> <!--Defendant Name--> Respondents </th>
            <th> <!--Defendant Lawer--> Respondents Lawyer </th>
            <th> <!--Next Date--> Next Date </th>
            <th> <!--Status--> Status </th>
        </thead>
        <tbody>
            @if(count($case_infos) > 0)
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
            @else
            <tr><td colspan="9" class="text-center text-danger">No data found!.</td></tr>
            @endif
        </tbody>
    </table>

</div>
<div class="text-center pagination float-left ml-3" id="client_pagination">
    {{ $case_infos->appends(request()->all())->links() }}
 </div>


@endsection

<script>
    $(function(){
        //$('.page-link').on('click',function(ev) {

        $('#client_pagination .page-link').on('click',function(ev) {
            ev.preventDefault();
            $('#arbitrators_report_load').load($(this).attr('href'));
        });

    });
</script>
