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

    .select2-container .select2-selection--single {
        height: 34px !important;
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
                    <form method="GET" action="{{ url()->current() }}" >
                        <div class="row" style="padding: 10px; background-color: #16183f69; border-radius: 5px 5px 0px 0px;">
                            <div class="col-md-6">
                                <div class="mb-1">
                                    <label class="form-label" for="cort_name" style="color: white; font-size:12px;">Client Name</label>
                                    <div class="form-icon position-relative">
                                        @if(\Auth::user()->user_type == 2)
                                            <select name="client_id" id="client_id" class="form-control frm select2">
                                                <option disabled="" selected="" value="">Choose one</option>
                                                @foreach($users as $row)
                                                    <option value="{{$row->id}}" {{ (request('client_id') == $row->id) ? 'selected' : '' }}>{{$row->name}}</option>
                                                @endforeach
                                            </select>
                                        @elseif(\Auth::user()->user_type == 1)
                                            <select name="client_id" id="client_id" class="form-control frm select2" disabled>
                                                @foreach($users as $row)
                                                    <option value="{{$row->id}}" {{ (\Auth::user()->id == $row->id) ? 'selected' : '' }}>{{$row->name}}</option>
                                                @endforeach
                                            </select>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                    <div class="mb-1">
                                    <label class="form-label" for="" style="color: white; font-size:12px;">Payment Date</label>
                                    <div class="input-group input-daterange" style="height: 33px;">
                                        <input type="text" name="from" value="{{ request('from')}}" placeholder="From Date.." class="form-control flatpickr flatpickr-input">
                                        <div class="input-group-addon">to</div>
                                        <input type="text" name="to" value="{{request('to')}}" placeholder="To Date.." class="form-control" id="secondRangeInput">
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-12" style="background-color:white; border-radius: 0px 0px 5px 5px;">
                                <div id="msg_alert" style="color:rgb(255, 0, 0);"></div>
                                <div class="mb-4" style="margin-top:10px;">
                                    <div class="text-right">
                                        <a href="{{url('/dashboard/payment-report')}}" class="btn btncl" id="btncl"><i class="fa fa-refresh">Cancel</i></a>
                                        <button type="submit" class="btn btn2" id="submit_button">search</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    <div class="row d-flex">
                        <div class="col-md-8 page_title">
                            <h4 class=" mb-3" style="font-weight:bold !important; margin: 0px; color: #141639c4;">Payment List</h4>
                        </div>
                        <div class="col-md-4 text-right">
                            <h5 class="text-right mb-2">
                                <strong>Total Paid Amount:</strong> <strong class="text-danger">{{ number_format($totalAmount, 2) }} ৳</strong>
                            </h5>
                        </div>
                    </div>


                    <!-- /.card-header -->
                    {{-- <div class="card-body"> --}}
                    <div class="table-responsive mt-3">
                        <table class="table table-bordered list_table"  id="advocate_table">
                            <thead>
                                <th>#</th>
                                <th>Name</th>
                                <th>Payment Type</th>
                                <th>Invoice No</th>
                                <th>Bkash Payment ID</th>
                                <th>Payment Date</th>
                                <th>Paid Amount</th>

                            </thead>
                            <tbody>
                                @if($paymentReport->isNotEmpty())
                                @foreach($paymentReport as $key=>$row)
                                <tr>
                                    <td>{{ $page_sl->sl($key) }}</td>
                                    <td>{{ optional($row->user_info)->name }}</td>
                                    <td>
                                        Monthly Payment
                                    </td>
                                    <td>{{ $row->invoice_no }}</td>
                                    <td>{{ $row->bkash_payment_id }}</td>
                                    <td>{{ date('d-m-Y h:i A', strtotime($row->payment_date)) }}</td>
                                    <td class="text-right">{{ $row->paid_amount }}</td>

                                </tr>
                                @endforeach
                                @else
                                <tr><td colspan="7" class="text-center text-danger">No data found!.</td></tr>
                                @endif
                            </tbody>
                        </table>

                        <div class="text-center pagaination float-left ml-3">
                            {{ $paymentReport->appends(request()->all())->links() }}
                        </div>
                    </div>

                    {{-- </div> --}}
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      <!-- /.container-fluid -->
    </section>

    @endsection

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/rangePlugin.js"></script>
    <script src="{{asset('dist/js/banglafont.js')}}"></script>
    <script>
        $(document).ready(function() {
            $('.select2').select2();

            $('.input-daterange input').flatpickr({
                dateFormat:'d-m-Y',
                disableMobile: "true",
                maxDate: "today",
                "plugins": [new rangePlugin({ input: "#secondRangeInput"})]
            });
        });


    </script>

@endpush
