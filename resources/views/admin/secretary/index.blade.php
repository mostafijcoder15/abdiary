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
            <h4 class="mb-3" style="font-weight:bold !important; margin: 0px; color: #141639c4;">Secretary List</h4>
        </div>

        <div class="card mt-0">
        <div class="card-header">
            <h3 class="card-title btn btn2"> Total ({{count($secretarys)}})</h3>
            <a href="{{route('secretary.create')}}" class="btn btn2 btn-sm" style="float:right; padding:6px 14px;">Add Secretary</a>
        </div>
        <div class="card-body">

        <table class="table table-bordered table-striped list_table"  id="secretary_table">
            <thead>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Register Date</th>
                <th>Status</th>
                <th style="width:20%">Action</th>
            </thead>
            {{-- <tfoot>
                <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Register Date</th>
                <th>Status</th>
                <th>Action</th>
                </tr>
            </tfoot> --}}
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
            $('.input-daterange').datepicker({
                todayBtn:'linked',
                format:'dd-mm-yyyy',
                autoclose:true
            });

            //  user
            secretary_load_data();

            function secretary_load_data(from_date = '', to_date = ''){
               var t =  $('#secretary_table').DataTable({
                    processing: true,
                    serverSide: true,
                    pageLength: 100,
                    ajax: {
                        url:'{{ route("secretaryajax.index") }}',
                        data:{from_date:from_date, to_date:to_date}
                    },
                    dom: 'Blfrtip',
                    buttons: [
                        {
                            extend: 'pdf',
                            title: function() {
                                         return $("#house_name").val();
                                        },
                            filename: "Secretary List",

                            messageTop: function() {
                                         return "Secretary List";
                                        },
                            exportOptions: {
                                columns: [0,1,2,3,4] // Column index which needs to export
                            },
                            customize: function(doc) {
                                    doc.defaultStyle.font = "nikosh";
                                    doc.defaultStyle.alignment = "center";
                                    doc.content[1].margin = [ 10, 0, 0, 10 ];
                                }
                        },

                        {
                            extend: 'print',
                            title: function() {
                                         return $("#house_name").val();
                                        },
                            filename: "Secretary List",

                            messageTop: function() {
                                         return "Secretary List";
                                        },
                            exportOptions: {
                                columns: [0,1,2,3,4] // Column index which needs to export
                            }
                        },
                        {
                            extend: 'excel',
                            title: function() {
                                         return $("#house_name").val();
                                        },
                            filename: "Secretary List",

                            messageTop: function() {
                                         return "Secretary List";
                                        },
                            exportOptions: {
                                columns: [0,1,2,3,4] // Column index which needs to export
                            }
                        },
                        {
                            extend: 'colvis',
                        }
                    ],
                    "columnDefs": [ {
                        "searchable": false,
                        "orderable": false,
                        "targets": 0
                    } ],
                    "order": [[ 1, 'asc' ]],
                    columns: [
                        {
                            data :"id"
                        },
                        {
                            data:'name',
                            name:'name'
                        },
                        {
                            data:'email',
                            name:'email'
                        },
                        {
                            data:'reg_date',
                            name:'reg_date'
                        },
                         {
                            data:'status',
                            data:'status',
                            render : function(data)
                            {
                                if (data == 1) { return "Active" }
                                else if(data == 0){return "Inactive"}

                            }
                        },
                        {
                            data: 'action',
                            name: 'action'
                        },

                    ],
                    createdRow: function(row, data, index) {
                            if (data.status == 1) {
                            $('td:eq(4)', row).css('background-color', 'Yellow');  //Original Date
                            }else if (data.status == 0) {
                            $('td:eq(4)', row).css('background-color', 'Orange'); // Behind of Original Date

                        }
                    },
                });
                 t.on( 'order.dt search.dt', function () {
                    t.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                        cell.innerHTML = i+1;
                t.cell(cell).invalidate('dom');
                    } );
                } ).draw();
            }

            $('#submit_button').click(function(){
                var from_date = $('#from_date').val();
                var to_date = $('#to_date').val();

                if(from_date != '' &&  to_date != ''){
                    $('#secretary_table').DataTable().destroy();
                    secretary_load_data(from_date, to_date);
                } else{
                    alert('Both Date is required');
                }

            });

            $('#btncl').click(function(){
                $('#from_date').val('');
                $('#to_date').val('');
                $('#secretary_table').DataTable().destroy();
                secretary_load_data();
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
