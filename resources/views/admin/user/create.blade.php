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

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12">
            <!-- jquery validation -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title" style="padding-top:7px;"> Aribitrator Registrtion information </h3>
                <a style="float:right;" class="btn btn-success" href="{{ route('user.index') }}"> Back</a>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form  action="{{route('user.store')}}" method="post">
              @csrf
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="name">Name <span style="color:red;"> &nbsp; * </span> </label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" id="name" autocomplete="off">
                        @if($errors->has('name'))
                            <div class="error star text-red">{{ $errors->first('name') }}</div>
                        @endif
                      </div>
                    </div>
                     <div class="col-md-4">
                      <div class="form-group">
                        <label for="name">Designation  </label>
                        <input type="text" name="designation" value="{{ old('designation') }}" class="form-control" id="designation" autocomplete="off">
                        @if($errors->has('designation'))
                            <div class="error star text-red">{{ $errors->first('designation') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="email">Email <span style="color:red;"> &nbsp; * </span></label>
                        <input type="text" name="email" value="{{ old('email') }}" class="form-control" id="email">
                        @if($errors->has('email'))
                            <div class="error star text-red">{{ $errors->first('email') }}</div>
                        @endif
                      </div>
                    </div>
                     <div class="col-md-4">
                      <div class="form-group input-daterange">
                        <label for="reg_date"> <!--Case Date-->  Register Date <span style="color:red;"> &nbsp; * </span> </label>
                        <input type="text" name="reg_date" value="{{ old('reg_date') }}" class="form-control" id="reg_date" placeholder="dd-mm-yy" autocomplete="off">
                        @if($errors->has('reg_date'))
                            <div class="error star text-red">{{ $errors->first('reg_date') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="phone">Phone <span style="color:red;"> &nbsp; * </span></label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" id="phone">
                        @if($errors->has('phone'))
                            <div class="error star text-red">{{ $errors->first('phone') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="address">Address</label>
                        <textarea class="form-control" name="address" value="{{ old('address') }}" rows="2"> </textarea>
                        @if($errors->has('address'))
                            <div class="error star text-red">{{ $errors->first('address') }}</div>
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
                  <button type="submit" class="btn btn-primary" style="float:right;">Save</button>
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
          $('.input-daterange').datepicker({
              todayBtn:'linked',
              format:'dd-mm-yyyy',
              autoclose:true
          });
      });
    </script>
   @endpush