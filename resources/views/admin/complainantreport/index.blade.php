@extends('admin.master')
<style>
    body {
        font-family: 'Quicksand', sans-serif !important;
    }
    .table {
        width: 100%;
        color: black;
    }
    .list_table thead tr th {
        font-size: 12px;
        font-weight: 700;
        background-color: #46399347 !important;
        text-transform: capitalize;
        color: #463993;
    }
    .list_table tbody tr td {
        font-size: 12px;
    }
    .list_table thead tr th {
        padding: 11px 6px 10px!important;
    }

    tbody, td, tfoot, th, thead, tr {
        border-color: inherit;
        border-style: dashed;
        border-width: 0;
    }
    #submit_button {
        background-color: #141639c4;
        border-width: 1px;
        border-color: #141639c4;
        color: #fff;
        border-radius: 30px;
        padding: 6px 11px;
        height: 28px;
        font-size: 14px;
        line-height: 1;
        font-weight: 600;
    }

    #submit_button:hover {
        background-color: #fff;
        border-color: #141639c4;
        color: #141639c4;
    }

    .btn2{
        background-color: #141639c4 !important;
        color:white !important;
        border-radius: 20px;
        box-shadow:none !important;
    }
    .btn2:hover{
        background: #ffff !important;
        color: #141639c4 !important;
        border-radius: 20px;
        border: 1px solid #141639c4;
    }

    #btncl {
        background-color: #ffd30bc4;
        border-width: 1px;
        border-color: #ffd30bc4;
        color: #fff;
        border-radius: 30px;
        padding: 6px 11px;
        height: 28px;
        font-size: 14px;
        line-height: 1;
        font-weight: 600;
    }

    .input-group-addon {
        background-color: #f6f8fa;
        border-color: rgba(197, 214, 222, .7);
        font-size: 1rem;
        font-weight: 600;
        color: #6c7a86;
        padding: 0.5rem 0.75rem;
        margin-bottom: 0;
        border: 1px solid rgba(0,0,0,.15);
        line-height: 1.25;
        white-space: nowrap;
        vertical-align: middle;

    }

    .select2-container .select2-selection--single{
        height: 35px !important;
    }

</style>

    @section('admin')

    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">

          </div>
          <div class="col-sm-6">

          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
                <div class="row" style="padding: 10px; background-color: #16183f69; border-radius: 5px 5px 0px 0px;">
                    {{-- <div class="col-md-3">
                        <div class="mb-1">
                                <label class="form-label" for="search_text" style="color: white; font-size:12px;"> Mobile or Case No.</label>
                            <div class="form-icon position-relative">
                                <input type="text" for="search_text" name="search_text" value="{{ old('search_text') }}" placeholder="Please search Mobile or Case No." id="search_text" class="form-control ps-2">
                            </div>
                        </div>
                    </div> --}}
                    <div class="col-md-3">
                            <div class="mb-1">
                                <label class="form-label" for="" style="color: white; font-size:12px;">Arbitrator</label>
                            <div class="form-icon position-relative">
                                <select class="form-control select2" name="complainant_id" id="complainant_id">
                                    <option disabled selected> Select </option>
                                    @foreach($complainants as $key=>$item)
                                      <option value="{{$item->id}}" @if($item->id ==old('complainant_id')) selected @endif>{{$item->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-1">
                            <label class="form-label" for="" style="color: white; font-size:12px;">Status</label>
                        <div class="form-icon position-relative">
                            <select name="status_id" id="status_id" class="form-control frm select2">
                                <option disabled="" selected="" value="0">Choose one</option>
                                @foreach($statuses as $row)
                                <option value="{{ $row->id }}" @if($row->id ==old('status_id')) selected @endif>{{ $row->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12" style="background-color:white; border-radius: 0px 0px 5px 5px;">
                        <div class="mb-4" style="margin-top:10px;">
                            <div class="text-right">
                                <a href="{{url('/dashboard/complainant/report')}}" class="btn btncl" id="btncl"><i class="fa fa-refresh">Cancel</i></a>

                                <span class="btn btn2 submit_button" id="submit_button">search</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-8 page_title mt-3">
                    <h4 class="mb-3" style="font-weight:bold !important; margin: 0px; color: #141639c4;">Arbitrator's Report</h4>
                </div>
            <div class="card mt-2">

                <div id="arbitrators_report_load"></div>

                <div class="table-responsive mt-3" id="client_hide">
                    <table class="table table-bordered list_table"  id="user_table">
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
                            <tr><td colspan="9" class="text-center text-danger">No data found!.</td></tr>
                        </tbody>

                    </table>
                </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>

    @endsection



    @push('scripts')
    {{-- <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/rangePlugin.js"></script> --}}

    <script>
        $(function(){
            $('.select2').select2();
            $('#submit_button').on('click', function(){
                var complainant_id =$("#complainant_id option:selected").val();
                var status_id =$("#status_id option:selected").val();
                var url = "{{ route('sub-content', ['name'=>'arbitrators_report_load']) }}?complainant_id="+complainant_id+'&status_id='+status_id;
                if(complainant_id){
                    fetch_sub_content(
                        '#arbitrators_report_load',url
                    );

                    $("#client_hide").addClass('d-none');
                }
            });
        });
    </script>

    <script src="{{asset('dist/js/banglafont.js')}}"></script>


<script>
pdfMake.fonts = {
                Roboto: {
                    normal: 'Roboto-Regular.ttf',
                    bold: 'Roboto-Medium.ttf',
                    italics: 'Roboto-Italic.ttf',
                    bolditalics: 'Roboto-MediumItalic.ttf'
                },
                nikosh: {
                    normal: "NikoshBAN.ttf",
                    bold: "NikoshBAN.ttf",
                    italics: "NikoshBAN.ttf",
                    bolditalics: "NikoshBAN.ttf"
                }
            };
</script>

    @endpush
