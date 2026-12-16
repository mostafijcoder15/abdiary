@extends('admin.sub_contents.base')
@section('main')
<style>
    #department .pagination .page-item .page-link {
        padding: 4px 8px !important;
       font-size: 12px !important;
    }
</style>
<div class="col-md-12 d-flex mt-3">
    <div class="col-md-6">
        <h3 class="card-title btn btn2"> <!--Case List--> Total ({{count($case_infos)}})</h3>
    </div>
    <div class="col-md-6 text-right">
        <a href="{{url("dashboard/client/report/pdf-download-client-report-list?client_id={$client_id}&status_id={$status_id}") }}" class="btn btn-danger btn-sm"  title="Download" >PDF Download</a>
    </div>
</div>
<div class="table-responsive mt-3">
    <table class="table table-bordered list_table"  id="user_table">
        <thead>
           <th>#</th>
           <th> <!--তারিখ--> Date </th>
           <th> <!-- মামলা নং -->  Case No. </th>
           <th> <!--বাদীর নাম --> Claimants </th>
           <th> <!--বাদীর উকিল --> Claimants Lawyer  </th>
           <th> <!-- বিবাদীর নাম --> Respondents </th>
           <th> <!--বিবাদীর উকিল --> Respondents Lawyer </th>
           <th> <!--পরবর্তী তারিখ --> Next Date </th>
           <th> <!--স্ট্যাটাস --> Status </th>
           <th style="width:2%"> <!--একশন --> Action </th>
        </thead>

        <tbody>
            @if(count($case_infos) > 0)
            @foreach($case_infos as $key=>$row)
            <tr>
            <td>{{ $page_sl->sl($key) }}</td>
            <td style="font-size: 11px; width:8%;" >{{ $row->case_date }}</td>
            <td>{{ $row->case_number }}</td>
            <td>{{ $row->plaintiff_name }}</td>
            <td>{{ $row->plaintiff_lawer }}</td>
            <td>{{ $row->defendant_name }}</td>
            <td style="font-size: 11px; width:8%;">{{ $row->defendant_lawer }}</td>
            <td style="font-size: 11px; width:8%;">@if(!empty($row->next_date)) {{ date('d-m-Y', strtotime($row->next_date)) }} @endif </td>
            <td style="font-size: 11px; width:12%;">
                @if(Auth()->user()->user_type == 2)
                <select class="form-control form-control-sm case_status" name="case_status" id="assigned_to" data-id="{{$row->id}}" >
                    <option value="" selected="" disabled="">Select</option>
                    @foreach($case_status as $cs)
                    <option value="{{ $cs->id }}"  @if($cs->id ==$row->status){{'selected'}}@endif >{{ $cs->name }}</option>
                    @endforeach
                </select>
                @else
                {{ $row->status_name->name ?? "" }}
                @endif
            </td>
            <td>
                <a href="{{ route('clientreportpdf.download', $row->id) }}" id="pdfdownload" class="btn btn-info btn-sm pdfdownload" title="PDF"> <i class="fa fa-download"></i> </a>
            </td>
            </tr>
            @endforeach
            @else
            <tr><td colspan="10" class="text-center text-danger">No data found!.</td></tr>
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
            $('#client_report_load').load($(this).attr('href'));
        });


        $('.case_status').on('change', function(){
            var id = $(this).attr("data-id");
            var case_status =$(this).val();

            var form_data={
                _token: "{{ csrf_token() }}",
                id: id,
                case_status: case_status,
            }
            Swal.fire({
                title: "Are you sure?",
                text: "Do you want to change this status",
                icon: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                cancelButtonClass: "btn-info",
                confirmButtonText: "Yes",
                cancelButtonText: "No",

            }).then((result) => {

                if(result.isConfirmed){
                    $.post("{{ route('modal-post', ['name'=>'case_status_update']) }}",form_data
                    ).done(function(res){
                        pop_up_msg(res.msg);
                        //window.location.reload();
                    }).fail(function(err){
                        pop_up_msg(err_msg(err), 'error');
                    });
                }
            });

        });

    });
</script>
