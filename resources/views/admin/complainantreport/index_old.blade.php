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
                {{-- <h3 class="card-title btn btn-primary">User List ({{count($users)}})</h3> --}}


                  <div class="row input-daterange">
                  <div class="col-md-3">
                      <div class="form-group">
                        <select class="form-control" name="complainant" id="complainant">
                          <option disabled selected> Select the Arbitrator </option>
                          @foreach($complainants as $key=>$item)
                            <option value="{{$item->id}}">{{$item->name}}</option>
                          @endforeach
                        </select>
                      </div>
                    </div>
                    {{-- <div class="col-md-3">
                        <input type="text" name="from_date" id="from_date" class="form-control" placeholder="From Date" readonly />
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="to_date" id="to_date" class="form-control" placeholder="To Date" readonly />
                    </div> --}}
                    <div class="col-md-3">
                        <button type="button" name="filter" id="userfilter" class="btn btn-primary">Filter</button>
                        {{-- <button type="button" name="refresh" id="userrefresh" class="btn btn-default">Refresh</button> --}}
                    </div>
                  </div>
              </div>

              <!-- /.card-header -->
              <div class="card-body">

                <table class="table table-bordered table-striped"  id="user_table">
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
                {{-- <th style="width:12%">  একশন </th> --}}
            </thead>
            <tfoot>
                <tr>
                <th>#</th>
                  <th> <!--Case Date-->  Date </th>
                <th> <!--Case Number--> Case No. </th>
                <th> <!--Plaintiff Name--> Claimants </th>
                <th> <!--Plaintiff Lawer--> Claimants Lawyer </th>
                <th> <!--Defendant Name--> Respondents </th>
                <th> <!--Defendant Lawer--> Respondents Lawyer </th>
                <th> <!--Next Date--> Next Date </th>
                <th> <!--Status--> Status </th>
                {{-- <th>  একশন </th> --}}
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

            //  user
            var complainant_id = $('#complainant').val();
            if(complainant_id){

            user_load_data();
            }

            function user_load_data(complainant_id=''){

               var t= $('#user_table').DataTable({
                    processing: true,
                    serverSide: true,
                    pageLength: 100,
                    ajax: {
                        url:'{{ route("userajax.report") }}',
                        data:{complainant_id:complainant_id}
                    },
                    dom: 'Blfrtip',
                    buttons: [
                        {
                            extend: 'pdf',
                            title:function() {
                                        return $('#house_name').val();

                                        },
                            filename: "Arbitrator's Report",

                            messageTop: function() {
                                         return $("#complainant option:selected").text();
                                        },
                            exportOptions: {
                                columns: [0,1,2,3,4,5,6,7,8] // Column index which needs to export
                            },
                            customize: function(doc) {
                                    //doc.defaultStyle.font = "nikosh";
                                    doc.defaultStyle.alignment = "center";
                                    doc.content[1].margin = [ 10, 0, 0, 10 ];
                                    //doc.content[1].table.widths = ['8%','11%','11%','11%','11%','11%','11%','12%','11%' ];
                                    //var col = doc.content[1].table.body;
                                    //for (i = 1; i < col.length; i++) {
                                    //col[i][0]["text"] = i;
                                    //}

                                },

                        },

                        {
                            extend: 'print',
                            title:function() {
                                        return $('#house_name').val();
                                        },
                            filename: "Arbitrator's Report",

                            messageTop: function() {
                                        return $("#complainant option:selected").text();
                                        },
                            exportOptions: {
                                columns: [0,1,2,3,4,5,6,7,8] // Column index which needs to export
                            }
                        },
                        {
                            extend: 'excel',
                            title:function() {
                                        return $('#house_name').val()

                                        },
                            filename: "Arbitrator's Report",

                            messageTop: function() {
                                        return $("#complainant option:selected").text();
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
                            data:"id",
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
                            data:'next_date',
                            name:'next_date'
                        },
                        {
                            data:'status',
                            data:'status',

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

            $('#userfilter').click(function(){

                var complainant_id = $('#complainant').val();

                if(complainant_id !=null){
                    $('#user_table').DataTable().destroy();
                    user_load_data(complainant_id);
                } else{
                    alert('Complainant Field is required');
                }

            });

            $('#userrefresh').click(function(){

                $('#complainant').val('');
                $('#user_table').DataTable().destroy();
                user_load_data();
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
