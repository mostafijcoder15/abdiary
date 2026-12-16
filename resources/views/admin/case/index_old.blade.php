@extends('admin.master')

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


            <div class="card">
              <div class="card-header">
                <h3 class="card-title btn btn-primary"> <!--Case List--> Total Cases ({{count($caseinfos)}})</h3>

                <a href="{{route('case.create')}}" class="btn btn-primary btn-sm" style="float:right;"> Add </a>

                  <div class="row input-daterange">
                    <div class="col-md-4">
                        <input type="text" name="from_date" id="from_date" class="form-control" placeholder="From Date" readonly />
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="to_date" id="to_date" class="form-control" placeholder="To Date" readonly />
                    </div>
                    <div class="col-md-4">
                        <button type="button" name="filter" id="filter" class="btn btn-primary">Filter</button>
                        <button type="button" name="refresh" id="refresh" class="btn btn-default">Refresh</button>
                    </div>
                  </div>
              </div>

              <!-- /.card-header -->
              <div class="card-body">

            <table class="table table-bordered table-striped"  id="order_table">
            <thead>
                <th>#</th>
                <th> <!--তারিখ--> Date </th>
                <th> <!-- মামলা নং -->  Case No. </th>
                <th> <!--বাদীর নাম --> Claimants </th>
                <th> <!--বাদীর উকিল --> Claimants Lawyer  </th>
                <th> <!-- বিবাদীর নাম --> Respondents </th>
                <th> <!--বিবাদীর উকিল --> Respondents Lawyer </th>
                 <th>  Mobile No. </th>
                <th> <!--পরবর্তী তারিখ --> Next Date </th>
                <th> <!--স্ট্যাটাস --> Status </th>
                <th style="width:12%"> <!--একশন --> Action </th>
            </thead>
            <tfoot>
                <tr>
                <th>#</th>
                <th> <!--তারিখ--> Date </th>
                 <th> <!-- মামলা নং -->  Case No. </th>
                <th> <!--বাদীর নাম --> Claimants </th>
                <th> <!--বাদীর উকিল --> Claimants Lawyer  </th>
                <th> <!-- বিবাদীর নাম --> Respondents </th>
                <th> <!--বিবাদীর উকিল --> Respondents Lawyer </th>
                <th>  Mobile No. </th>
                <th> <!--পরবর্তী তারিখ --> Next Date </th>
                <th> <!--স্ট্যাটাস --> Status </th>
                <th style="width:12%"> <!--একশন --> Action </th>
                </tr>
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
            $('.input-daterange').datepicker({
                todayBtn:'linked',
                format:'dd-mm-yyyy',
                autoclose:true
            });

            load_data();


            function load_data(from_date = '', to_date = ''){
               var t= $('#order_table').DataTable({

                    processing: true,
                    serverSide: true,
                     paging: true,
                     pageLength: 100,
                     //lengthChange: false,
                     //searching: false,
                     //ordering: true,
                     info: true,
                     //autoWidth: false,
                     //responsive: true,
                    ajax: {
                        url:'{{ route("daterange.index") }}',
                        data:{from_date:from_date, to_date:to_date}
                    },
                    dom: 'Blfrtip',

                    buttons: [
                        {
                            extend: 'pdf',
                            title: function() {
                                         return $("#house_name").val();
                                        },
                            filename: "Case List",

                            messageTop: function() {
                                         return "Case List";
                                        },
                            exportOptions: {
                                columns: [0,1,2,3,4,5,6,7,8] // Column index which needs to export
                            },
                            customize: function(doc) {
                                    //doc.defaultStyle.font = "nikosh";
                                    doc.defaultStyle.alignment = "center";
                                    doc.content[1].margin = [ 10, 0, 0, 10 ];
                                }
                        },

                        {
                            extend: 'print',
                            title: function() {
                                         return $("#house_name").val();
                                        },
                            filename: "Case List",

                            messageTop: function() {
                                         return "Case List";
                                        },
                            exportOptions: {
                                columns: [0,1,2,3,4,5,6,7,8] // Column index which needs to export
                            }
                        },
                        {
                            extend: 'excel',
                            title: function() {
                                         return $("#house_name").val();
                                        },
                            filename: "Case List",

                            messageTop: function() {
                                         return "Case List";
                                        },
                            exportOptions: {
                                columns: [0,1,2,3,4,5,6,7,8] // Column index which needs to export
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
                            data:'id'
                        },
                        {
                            data:'case_date',
                            name:'case_date'
                        },
                        {
                            data:'case_number',
                            name:'case_number'
                        },

                        {
                            data:'plaintiff_name',
                            name:'plaintiff_name'
                        },
                        {
                            data:'plaintiff_lawer',
                            name:'plaintiff_lawer'
                        },
                        {
                            data:'defendant_name',
                            name:'defendant_name'
                        },
                        {
                            data:'defendant_lawer',
                            name:'defendant_lawer'
                        },
                        {
                            data:'mobile_no',
                            name:'mobile_no'
                        },

                        {
                            data:'next_date',
                            name:'next_date'
                        },
                        {
                            data:'status',
                            data:'status',

                        },
                        {
                            data: 'action',
                            name: 'action'
                        },
                    ],

                });
                 t.on( 'order.dt search.dt', function () {
                    t.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                        cell.innerHTML = i+1;
                t.cell(cell).invalidate('dom');
                    } );
                } ).draw();
            }

            $('#filter').click(function(){
                var from_date = $('#from_date').val();
                var to_date = $('#to_date').val();

                if(from_date != '' &&  to_date != ''){
                    $('#order_table').DataTable().destroy();
                    load_data(from_date, to_date);
                } else{
                    alert('Both Date is required');
                }

            });

            $('#refresh').click(function(){
                $('#from_date').val('');
                $('#to_date').val('');
                $('#order_table').DataTable().destroy();
                load_data();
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
