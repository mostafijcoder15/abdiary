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

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12">
            <!-- jquery validation -->
            <div class="card card-primary">
              <div class="card-header" style="background-color: #16183f69;">
                <h3 class="card-title" style="padding-top:7px;"> <!--Case Registration--> Case Entry Information <small> <!--Information--> </small></h3>
                <a style="float:right;" class="btn btn2" href="{{ route('case.index') }}"> Back </a>
              </div>
              <!-- /.card-header -->
              <!-- form start -->

                <div class="card-body">
                <table class="table table-bordered mb-3 list_table">
                <thead>
                    <tr class="">
                     <th scope="col"> <!--Case Date--> Date </th>
                     <th width="8%"> <!--Case Number--> Case No. </th>
                      <th scope="col"> <!--Plaintiff's Name--> Claimants </th>
                      <th scope="col"> <!--Defendant's Name--> Respondents </th>
                      <th scope="col"> <!--Secretary --> Sectary</th>
                      <th width="10%"> <!--Complainant--> Arbitrator-1 </th>
                      <th width="10%"> <!--Second Complainant--> Arbitrator-2 </th>
                      <th width="10%"> <!--Third Complainant--> Arbitrator-3 </th>
                      <th width="10%"> <!--Third Complainant--> Arbitrator-4 </th>
                      <th scope="col"> <!--Third Complainant--> Chairman  </th>
                      <th scope="col"> <!--Mobile No.-->  Mobile No  </th>
                      {{-- <th scope="col"> <!--Amount.-->  পেমেন্ট  </th> --}}
                      {{-- <th scope="col"> <!--Status--> স্ট্যাটাস </th> --}}
                    </tr>
                </thead>
                <tbody>

                    <tr>
                      <td>{{$datas[0]->case_date}}</td>
                       <td>{{$datas[0]->case_number}}</td>
                      <td scope="row"> {{$datas[0]->plaintiff_name}}</td>
                      <!-- <td>{{$datas[0]->plaintiff_lawer}}</td> -->
                      <td>{{$datas[0]->defendant_name}}</td>
                      <td>{{$datas[0]->secretary_info?$datas[0]->secretary_info->name:''}}</td>
                      <td>{{$datas[0]->complainant_info?$datas[0]->complainant_info->name:''}}</td>
                      <td>{{$datas[0]->second_complainant_info?$datas[0]->second_complainant_info->name:''}}</td>
                     <td>{{$datas[0]->third_complainant_info?$datas[0]->third_complainant_info->name:""}}</td>
                      <td>{{$datas[0]->four_complainant_info?$datas[0]->four_complainant_info->name:""}}</td>
                      <td>{{$datas[0]->five_complainant_info?$datas[0]->five_complainant_info->name:""}}</td>
                      <td>{{$datas[0]->mobile_no}}</td>
                      {{-- <td>{{$datas[0]->case_amount}}</td> --}}

                        {{-- <td>
                            @if($datas[0]->status == 1)
                                Running
                            @elseif($datas[0]->status == 2)
                                Pendign
                            @elseif($datas[0]->status == 3)
                                Solve
                            @endif
                        </td>  --}}
                    </tr>

                </tbody>
                </table>
                <table class="table mt-4 table-bordered list_table">
                <thead>
                    <tr class="">
                    <th scope="col"> Sl No.</th>
                    <th scope="col"> <!--Date--> Next Date</th>
                    <th scope="col"> <!--Cae Rejon-->Fixed For/Step </th>
                    {{-- <th scope="col"> <!--Payment--> পেমেন্ট </th> --}}
                    <th scope="col"> <!--Remark--> Remarks </th>
                    <th scope="col"> <!--Remark--> Document </th>
                    <th scope="col"> <!--Remark--> Download </th>
                    <th scope="col"> <!--Status--> Status </th>
                    <th scope="col"> <!--Action--> Action </th>
                    </tr>
                </thead>
                <tbody>
                {{-- @php $sum = 0 + $datas[0]->case_amount?$datas[0]->case_amount:0; @endphp --}}
                @php $sum = 0 ; @endphp
                    @foreach($datas[0]['next_case'] as $key => $item)
                    {{-- @php $sum +=$item->payment; @endphp --}}
                    <tr>
                        <th scope="row">{{$key+1}}</th>
                        <td>@if(!empty($item->next_date)) {{date('d-m-Y h:i A', strtotime($item->next_date))}} @endif</td>
                        <td>{{$item->case_rejon}}</td>
                        {{-- <td style="text-align:right;padding-right:30px;">{{$item->payment}}{{$item->payment? '.00':'00'}}</td> --}}
                        <td>{{$item->remark}}</td>
                        <td>
                          @if($item->file_extention === "csv")
                            <img src="{{asset('casedoc/csv.webp')}}" class="elevation-2" style="width:30px;height:30px;" alt="Case Document">
                          @elseif($item->file_extention === "pdf")
                            <img src="{{asset('casedoc/pdf.png')}}" class="elevation-2" style="width:30px;height:30px;" alt="Case Document">
                          @elseif($item->file_extention === "docx" || $item->file_extention === "doc" )
                            <img src="{{asset('casedoc/w.jpg')}}" class="elevation-2" style="width:30px;height:30px;" alt="Case Document">
                          @elseif($item->file_extention === "xlx" || $item->file_extention === "xls"  || $item->file_extention === "xlsx")
                            <img src="{{asset('casedoc/xl.png')}}" class="elevation-2" style="width:30px;height:30px;" alt="Case Document">
                          @elseif($item->case_document)
                            <img src="{{asset($item->case_document)}}" class="elevation-2" style="width:30px;height:30px;" alt="Case Document">
                          @else
                          @endif
                        </td>

                        <td style="text-align:center;">
                         @if($item->case_document)
                        <a href="{{ route('case.download',$item->id) }}" class="btn btn-success btn-xs"><i class="fa fa-download" aria-hidden="true"></i>
                        </a>
                         @else
                        @endif
                        </td>

                        <td>
                            @if($item->status_name)
                            {{ $item->status_name->name }}
                            @endif
                        </td>
                        <td>
                        {{-- <a href="{{route('nextdate.edit', $item->id)}}" class="btn btn-info btn-sm" title="Edit Case" style="margin-bottom:3px;"> <i class="fa fa-edit"></i> </a> --}}
                        <span  class="btn btn-info btn-sm open_modal_page" data-url="{{ route('modal-get',['name'=>'edit_next_date','id'=>$item->id]) }}" data-title="Edit Case Next Date" title="Edit Case" style="margin-bottom:3px;"> <i class="fa fa-edit"></i> </span>
                        </td>
                    </tr>
                    @endforeach
                    {{-- <tr>
                      <td colspan="3">
                      <!--Total Payment Amount --> সর্বমোট পরিশোধ কৃত টাকা :
                      </td>
                      <td style="text-align:right;padding-right:30px;">
                        {{$sum?$sum:''}}{{$sum ? '.00':'00'}}
                      </td>
                     <td colspan="5"></td>
                    </tr> --}}
                </tbody>
                </table>

                </div>
                <!-- /.card-body -->

            </div>
            <!-- /.card -->
          </div>
          <!--/.col (left) -->
          <!-- right column -->
          <div class="col-md-6">

          </div>
          <!--/.col (right) -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>

    @endsection
