<!DOCTYPE html>
<html lang="en">
<head>
  <title>AB Diary Register</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/css/bootstrap-datepicker.css" />

  <link rel="stylesheet" href="{{asset('admin/css/custom.css')}}">
   <style>
        .error {
            color: red;
        }
    </style>

   <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous" />

</head>
<body>
    <div class="container">
        <div class="row">
            <div class="box-shadow">
                <div class="col-sm-4 offset-4 mt-4 registerform">
                    <h4 class="text-center" style="background-color:#1A45AC;border-radius:4px;padding:10px;color:#E09357;"> Aribitrator Diary Registration Form </h4>
                    <!-- backend validation error show -->
                    @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="padding:10px!important" id="alert-warning">
                        <ul style="margin-bottom:0px;">
                        @foreach ($errors->all() as $error)
                            <li style="list-style-type:none;">{{ $error }}</li>
                        @endforeach
                        </ul>
                    </div>
                    @endif
                    <!-- password pattern error show -->
                    <div id="message">
                        <h3>Password must contain the following:</h3>
                        <p id="letter" class="invalid">A <b>lowercase</b> letter</p>
                        <p id="capital" class="invalid">A <b>capital (uppercase)</b> letter</p>
                        <p id="number" class="invalid">A <b>number</b></p>
                        <p id="specila" class="invalid">A <b>special (!@#$%^&)</b> character</p>
                        <p id="length" class="invalid">Minimum <b>8 characters</b></p>
                    </div>
                    <form method="POST" action="{{ route('register.store') }}" name="userRegisterForm" id="userRegisterForm">
                        @csrf
                       
                         <div class="form-group mb-4">
                            <div class="input-group">
                                <span class="input-group-text" id="basic-addon1">@</span>
                                <input type="text" class="form-control" id="name" name="name" value="{{old('name')}}" autocomplete="off" placeholder="Name*" >
                            </div>
                        </div>

                         <div class="form-group mb-4">
                            <div class="input-group">
                                <span class="input-group-text" id="basic-addon1"><i class="fa fa-home" aria-hidden="true"></i></span>
                                <input type="text" class="form-control" id="house_name" name="house_name" value="{{old('name')}}" autocomplete="off" placeholder="House Name*" >
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa fa-envelope" aria-hidden="true"></i></span>
                                <input class="form-control" id="email" name="email" placeholder="Email" value="{{old('email')}}">
                            </div>
                        </div>
                      
                        <div class="form-group mb-4">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa fa-phone" aria-hidden="true"></i></span>
                                <input type="text" class="form-control" id="phone" name="phone" value="{{old('phone')}}" placeholder="Phone Number*" >
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <div class="input-group">
                                <label class="input-group-text"><i class="fa fa-user" aria-hidden="true"></i></label>
                                <select class="form-select" id="user_type" name="user_type">
                                    <option value="1" selected>Advocate</option>
                                </select>
                            </div>
                        </div>
                        
                         <div class="form-group mb-4 input-daterange">
                            <div class="input-group">
                                <label class="input-group-text"><i class="fa fa-calendar" aria-hidden="true"></i></label>
                                <input type="text" class="form-control" id="reg_date" name="reg_date" value="{{old('reg_date')}}" placeholder="dd-mm-yy*" >
                                
                            </div>
                        </div>
                       
                         <div class="form-group mb-4">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input class="form-control" type="password" id="password" name="password" placeholder="Password" value="{{old('password')}}" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&]).{8,}">
                                <span class="input-group-text"><i class="fa fa-eye-slash" id="togglePassword"></i></span>
                            </div>
                        </div>
                       

                         <div class="form-group mb-4">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input class="form-control" type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password" value="{{old('password_confirmation')}}">
                                <span class="input-group-text"><i class="fa fa-eye-slash" id="confirm_togglePassword"></i></span>
                            </div>
                        </div>
                       
                        <div>
                            
                        </div>
                            <button type="submit" class="btn btn-primary btn-block mb-4" id="signup" style="float:right;">Sign Up</button>
                           
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{asset('jqueryvalidation/register.js')}}">  </script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/js/bootstrap-datepicker.js"></script>
 <script>
    $(document).ready(function(){
        $('.input-daterange').datepicker({
            todayBtn:'linked',
            format:'dd-mm-yyyy',
            autoclose:true
        });
    });

</script>

<script>
    const togglePassword = document
        .querySelector('#togglePassword');
    const password = document.querySelector('#password');
    togglePassword.addEventListener('click', () => {
        // Toggle the type attribute using
        // getAttribure() method
       
        const type = password
            .getAttribute('type') === 'password' ?
            'text' : 'password';
        password.setAttribute('type', type);
        // Toggle the eye and bi-eye icon
        if(type ==='password'){
            $('#togglePassword').addClass( "fa-eye-slash" );
            $('#togglePassword').removeClass( "fa-eye" );
            
        }else if(type ==='text'){
           $('#togglePassword').addClass( "fa-eye" );
           $('#togglePassword').removeClass( "fa-eye-slash" );
        }
       
      
    });
</script>


<script>
    const confirm_togglePassword = document
        .querySelector('#confirm_togglePassword');
    const confirm_password = document.querySelector('#password_confirmation');
    confirm_togglePassword.addEventListener('click', () => {
        // Toggle the type attribute using
        // getAttribure() method
       
        const confirm_type = confirm_password
            .getAttribute('type') === 'password' ?
            'text' : 'password';
        confirm_password.setAttribute('type', confirm_type);
        // Toggle the eye and bi-eye icon
        if(confirm_type ==='password'){
            $('#confirm_togglePassword').addClass( "fa-eye-slash" );
            $('#confirm_togglePassword').removeClass( "fa-eye" );
            
        }else if(confirm_type ==='text'){
           $('#confirm_togglePassword').addClass( "fa-eye" );
           $('#confirm_togglePassword').removeClass( "fa-eye-slash" );
        }
       
      
    });
</script>

</html>



