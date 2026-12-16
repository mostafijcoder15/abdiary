@extends('admin.master')
<style>
    .btn2{
        background-color: #141639c4 !important;
        color:white !important;
        border-radius: 20px;
        box-shadow:none !important;
    }
    .btn2:hover{
        background: #ffff !important;
        color: #141639c4 !important;

        border: 1px solid #141639c4;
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
                <h3 class="card-title" style="padding-top:7px;"> <!--Case Registration--> Case Entry Information <small><!--Information--> </small></h3>
                <a style="float:right;" class="btn btn2" href="{{ route('case.index') }}"> Back </a>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form  action="{{route('case.store')}}" method="post">
              @csrf
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="case_date"> <!--Case Date--> Date <span style="color:red;"> &nbsp; * </span> </label>
                        <input type="text" name="case_date" value="{{ old('case_date') }}" class="form-control" id="case_date" placeholder="dd-mm-yyyy" autocomplete="off">
                        @if($errors->has('case_date'))
                            <div class="error star text-red">{{ $errors->first('case_date') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="case_number"> <!--Case Number--> Case No. <span style="color:red;"> &nbsp;(Ex:100/2024) * </span> </label>
                        <input type="text" name="case_number" class="form-control" id="case_number" value="{{ old('case_number') }}" placeholder="500/103">
                        @if($errors->has('case_number'))
                            <div class="error star text-red">{{ $errors->first('case_number') }}</div>
                        @endif
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="plaintiff_name"> <!--Plaintiff's Name--> Claimants <span style="color:red;"> &nbsp; * </span> </label>
                        <input type="text" name="plaintiff_name" class="form-control" id="plaintiff_name" autocomplete="off" value="{{ old('plaintiff_name') }}">
                        @if($errors->has('plaintiff_name'))
                            <div class="error star text-red">{{ $errors->first('plaintiff_name') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="plaintiff_lawer"> <!--Plaintiff's Lawer--> Claimants Lawyer <span style="color:red;"> &nbsp; * </span> </label>
                        <input type="text" name="plaintiff_lawer" value="{{ old('plaintiff_lawer') }}" class="form-control" id="plaintiff_lawer">
                        @if($errors->has('plaintiff_lawer'))
                            <div class="error star text-red">{{ $errors->first('plaintiff_lawer') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="defendant_name"> <!--Defendant's Name--> Respondents <span style="color:red;"> &nbsp; * </span> </label>
                        <input type="text" name="defendant_name" value="{{ old('defendant_name') }}" class="form-control" id="defendant_name">
                        @if($errors->has('defendant_name'))
                            <div class="error star text-red">{{ $errors->first('defendant_name') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="defendant_lawer"> <!--Defendant's Lawer-->  Respondents Lawyer <span style="color:red;"> &nbsp; * </span> </label>
                        <input type="text" name="defendant_lawer" value="{{ old('defendant_lawer') }}" class="form-control" id="defendant_lawer">
                        @if($errors->has('defendant_lawer'))
                            <div class="error star text-red">{{ $errors->first('defendant_lawer') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="mobile_no"> <!--Mobile No.--> Mobile No. <span style="color:red;"> &nbsp; * </span> </label>
                        <input type="text" name="mobile_no" value="{{ old('mobile_no') }}"  class="form-control" id="mobile_no" autocomplete="off">
                        @if($errors->has('mobile_no'))
                            <div class="error star text-red">{{ $errors->first('mobile_no') }}</div>
                        @endif
                      </div>
                    </div>
                    {{-- <div class="col-md-6">
                      <div class="form-group">
                        <label for="case_amount">  পেমেন্ট </label>
                        <input type="text" name="case_amount" class="form-control" id="case_amount">
                        @if($errors->has('case_amount'))
                            <div class="error star text-red">{{ $errors->first('case_amount') }}</div>
                        @endif
                      </div>
                    </div> --}}
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="secretary"> <!--Secretary--> Secretary <span style="color:red;"> &nbsp; * </span> </label>
                        <select class="form-control" name="secretary">
                          <option disabled selected>Select the Secretary </option>
                          @foreach($secretary_lists as $seckey=>$item)
                            <option value="{{ $item->id }}" @selected(old('secretary') == $item->id)>{{ $item->name }}</option>

                          @endforeach
                        </select>
                        @if($errors->has('secretary'))
                            <div class="error star text-red">{{ $errors->first('secretary') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="complainant"> <!--First Complainant--> Arbitrator - 1 <span style="color:red;"> &nbsp; * </span> </label>
                        <select class="form-control" name="complainant">
                          <option disabled selected> Select the Arbitrator </option>
                          @foreach($complinment_lists as $fkey=>$fitem)
                           <option value="{{ $fitem->id }}" @selected(old('complainant') == $fitem->id)>{{ $fitem->name }}</option>

                          @endforeach
                        </select>
                        @if($errors->has('complainant'))
                            <div class="error star text-red">{{ $errors->first('complainant') }}</div>
                        @endif
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="second_complainant"> <!--First Complainant--> Arbitrator - 2 <span style="color:red;"> &nbsp; * </span> </label>
                        <select class="form-control" name="second_complainant">
                          <option disabled selected> Select the Arbitrator </option>
                          @foreach($complinment_lists as $skey=>$sitem)
                           <option value="{{ $sitem->id }}" @selected(old('second_complainant') == $sitem->id)>{{ $sitem->name }}</option>

                          @endforeach
                        </select>
                        @if($errors->has('second_complainant'))
                            <div class="error star text-red">{{ $errors->first('second_complainant') }}</div>
                        @endif
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="third_complainant"> <!--First Complainant--> Arbitrator - 3 </label>
                        <select class="form-control" name="third_complainant">
                          <option value="">Select the Arbitrator </option>
                          @foreach($complinment_lists as $tkey=>$titem)
                             <option value="{{ $titem->id }}" @selected(old('third_complainant') == $titem->id)>{{ $titem->name }}</option>

                          @endforeach
                        </select>
                        {{-- @if($errors->has('third_complainant'))
                            <div class="error star text-red">{{ $errors->first('third_complainant') }}</div>
                        @endif --}}
                      </div>
                    </div>

                     <div class="col-md-6">
                      <div class="form-group">
                        <label for="four_complainant"> <!--First Complainant--> Arbitrator - 4 </label>
                        <select class="form-control" name="four_complainant">
                          <option value="">Select the Arbitrator</option>
                          @foreach($complinment_lists as $fokey=>$foitem)
                            <option value="{{ $foitem->id }}" @selected(old('four_complainant') == $foitem->id)>{{ $foitem->name }}</option>

                          @endforeach
                        </select>
                        {{-- @if($errors->has('four_complainant'))
                            <div class="error star text-red">{{ $errors->first('four_complainant') }}</div>
                        @endif --}}
                      </div>
                    </div>

                     <div class="col-md-6">
                      <div class="form-group">
                        <label for="five_complainant"> <!--First Complainant--> Chairman  <span style="color:red;"> &nbsp; * </span> </label>
                        <select class="form-control" name="five_complainant">
                          <option disabled selected> Select the Arbitrator </option>
                          @foreach($complinment_lists as $fikey=>$fiitem)
                            <option value="{{ $fiitem->id }}" @selected(old('five_complainant') == $fiitem->id)>{{ $fiitem->name }}</option>

                          @endforeach
                        </select>
                        @if($errors->has('five_complainant'))
                            <div class="error star text-red">{{ $errors->first('five_complainant') }}</div>
                        @endif
                      </div>
                    </div>



                  </div>
                  <div class="form-group mb-0">
                    <div class="custom-control custom-checkbox">
                      <!-- <input type="checkbox" name="terms" class="custom-control-input" id="exampleCheck1">
                      <label class="custom-control-label" for="exampleCheck1">I agree to the <a href="#">terms of service</a>.</label> -->
                    </div>
                  </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <button type="submit" class="btn btn2" style="float:right;"> Save </button>
                </div>
              </form>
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

    @push('scripts')
    <script>
      $(document).ready(function(){
        //   $('.input-daterange').datepicker({
        //       todayBtn:'linked',
        //       format:'dd-mm-yyyy',
        //       autoclose:true
        //   });

          $('#case_date').flatpickr({
            dateFormat:'d-m-Y',
          });
      });
    </script>
   @endpush
