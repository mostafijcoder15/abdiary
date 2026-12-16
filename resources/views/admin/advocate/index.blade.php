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
        background: #ffffff;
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

            {{-- <div class="row input-daterange" style="padding: 10px; background-color: #16183f69; border-radius: 5px 5px 0px 0px;">
                <div class="col-md-3">
                    <div class="mb-1">
                        <label class="form-label" for="from_date" style="color: white; font-size:12px;">From Date</label>
                        <div class="form-icon position-relative">
                            <input type="text" name="from_date" value="{{ old('from_date') }}" id="from_date" class="form-control" placeholder="From Date" readonly />
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                        <div class="mb-1">
                        <label class="form-label" for="to_date" style="color: white; font-size:12px;">To Date</label>
                        <div class="form-icon position-relative">
                            <input type="text" name="to_date" value="{{ old('to_date') }}" id="to_date" class="form-control" placeholder="To Date" readonly />
                        </div>
                    </div>
                </div>

            </div>
            <div class="row">
                <div class="col-md-12" style="background-color:white; border-radius: 0px 0px 5px 5px;">
                    <div class="mb-4" style="margin-top:10px;">
                        <div class="text-right">
                            <button class="btn btncl" type="button" name="refresh" id="btncl"><i class="fa fa-refresh">Cancel</i></button>
                            <button class="btn btn2 submit_button" type="button" name="filter" id="submit_button">search</button>
                        </div>
                    </div>
                </div>
            </div> --}}
        <div class="col-md-8 page_title">
            <h4 class="mb-3" style="font-weight:bold !important; margin: 0px; color: #141639c4;">Client List</h4>
        </div>

        <div class="card mt-0">
            <!-- /.card-header -->
        <div class="card-header">
            <div class="col-md-8">
                <h3 class="card-title btn btn2">Total ({{count($advocates)}})</h3>
            </div>
            <div class="col-md-4 float-right">
                <a href="{{route('advocate.create')}}" class="btn btn2 btn-sm float-right ml-3">Add Client</a>&nbsp;
                <span class="btn btn2 btn-sm float-right open_modal_page" data-url="{{ route('modal-get',['name'=>'create_user_wise_package_amount']) }}" data-title="Add Package Amount" style="background-color: red !important;">Add Package</span>
            </div>
        </div>
        <div class="card-body">
                <table class="table table-bordered table-striped list_table"  id="advocate_table">
                    <thead>
                        <th>SL</th>
                        <th>Name</th>
                        <th>House Name</th>
                        <th>Email</th>
                        <th>Register Date</th>
                        <th>Package Amount</th>
                        <th>Status</th>
                        <th style="width:20%">Action</th>
                    </thead>
                    <tfoot>
                        @foreach($advocates as $key=>$row)
                        <tr style="font-size: 13px;">
                            <td>{{ ++$key  }}</td>
                            <td>{{ $row->name }}</td>
                            <td>{{ $row->house_name }}</td>
                            <td>{{ $row->email }}</td>
                            <td>{{ $row->reg_date ? date('d-M-Y', strtotime($row->reg_date )) : ''}}</td>
                            <td class="text-right" style="font-size: 14px; font-weight: 600">
                                @if($row->package_amount)
                                {{ $row->package_amount }}
                                @endif
                            </td>
                            <td>
                                @if($row->status ==1)
                                    <span class="badge badge-success badge-pill">Active</span>
                                @else
                                    <span class="badge badge-danger badge-pill">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('advocate.edit', $row->id)  }}" class="btn btn-info btn-sm" title="Edit User"> <i class="fa fa-edit"></i> </a> &nbsp;
                                <a href="{{ route('advocate.delete',$row->id) }}" class="btn btn-danger btn-sm" id="userdelete" title="Delete User"> <i class="fa fa-trash"></i> </a> &nbsp;

                                <a href="{{ route('advocate.details',$row->id) }}" class="btn btn-primary btn-sm"  title="Details"> <i class="fa fa-info-circle" aria-hidden="true"></i>
                                </a>
                                <span class="btn btn-warning btn-sm open_modal_page" data-url="{{ route('modal-get',['name'=>'edit_user_wise_package_amount','id'=>$row->id]) }}"  data-title="Edit Package Amount"> <i class="fa fa-dollar-sign text-white" aria-hidden="true"></i>
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tfoot>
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
    <script>
        $(document).ready(function(){


        });
    </script>


    <script src="{{asset('dist/js/banglafont.js')}}"></script>


    @endpush
