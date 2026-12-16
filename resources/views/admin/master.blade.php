<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title> AB Diray </title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css')}}">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="{{asset('plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css')}}">
  <!-- iCheck -->
  <link rel="stylesheet" href="{{asset('plugins/icheck-bootstrap/icheck-bootstrap.min.css')}}">

  <!-- Theme style -->
  <link rel="stylesheet" href="{{asset('dist/css/adminlte.min.css')}}">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="{{asset('plugins/overlayScrollbars/css/OverlayScrollbars.min.css')}}">

  <!--datatabel -->

  <link rel="stylesheet" href="{{asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')}}">
  <link rel="stylesheet" href="{{asset('plugins/datatables-responsive/css/responsive.bootstrap4.min.css')}}">
  <link rel="stylesheet" href="{{asset('plugins/datatables-buttons/css/buttons.bootstrap4.min.css')}}">

  <!-- toaster css -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>


    <!--custom -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/css/bootstrap-datepicker.css" />

    <link rel="stylesheet" href="{{asset('dist/css/custom.css')}}">
    <style>
        .error {
            color: red;
        }
    </style>
    <link rel="stylesheet" href="{{asset('admin/css/advocate.css')}}">
    <!--new-->
    <link href="{{ asset('admin/noty/lib/noty.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('admin/noty/lib/themes/sunset.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('admin/flatpickr/dist/flatpickr.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('admin/wait-me/waitMe.min.css')}}"  rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="{{ asset('/admin/pretty-checkbox/pretty-checkbox.min.css')  }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- jQuery -->
    <script src="{{asset('plugins/jquery/jquery.min.js')}}"></script>
    <!-- jQuery UI 1.11.4 -->
    <script src="{{asset('plugins/jquery-ui/jquery-ui.min.js')}}"></script>
    <style>
        .case-card {
        background: #fff;
        border: 2px solid #ddd;
        border-radius: 14px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        text-align: center;
        padding: 25px 15px;
        margin-bottom: 20px;
        transition: all 0.3s ease-in-out;
        display: block;
        text-decoration: none !important;
        color: inherit;
    }

    .case-card:hover {
        border-color: #1a2a6c; /* navy shade */
        box-shadow: 0 6px 16px rgba(0,0,0,0.1);
        transform: translateY(-3px);
    }

    .case-card .count-badge {
        display: inline-block;
        background: #1a2a6c; /* navy blue */
        color: #fff;
        font-size: 22px;
        font-weight: 800;
        padding: 8px 20px;
        border-radius: 30px;
        margin-bottom: 12px;
    }

    .case-card .label {
        font-size: 18px;
        font-weight: 800;
        color: #1a2a6c; /* navy blue */
    }
    .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link.active{
        background-color: #5b6291 !important;
    }

    .sidebar-dark-primary {
      background-color: #1c3472 !important;
    }

    .page_title h4 {
        font-size: 1.25rem !important;
        font-weight: 500;
        padding-bottom: .65rem;
        position: relative;
        color: #50519e;
        margin-bottom: 0;
    }

    .page_title h4:before {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        height: 0.313rem;
        width: 4rem;
        background-color: #372580;
    }

    .page_title h4:after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0.125rem;
        height: 0.063rem;
        width: 80%;
        max-width: 15rem;
        background-color: #372580;
    }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <!-- <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="{{asset('dist/img/AdminLTELogo.png')}}" alt="AdminLTELogo" height="60" width="60">
  </div> -->

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>

    </ul>

  @php
     $user_img = Auth()->user()->user_image;
  @endphp
    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
    <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="{{url('/dashboard')}}">
        <img src="{{asset($user_img?$user_img:'dist/img/user2-160x160.jpg')}}" class="img-circle elevation-2" style="width:30px;height:30px;" alt="User Image">
        {{-- <img src="{{asset('dist/img/user2-160x160.jpg')}}" class="img-circle elevation-2" style="width:30px;height:30px;" alt="User Image"> --}}
       @if(Auth()->user()->user_type == 2)
         &nbsp; <span style="color:#000;"> {{Auth()->user()?Auth()->user()->name:''}}</span>
        @else
         &nbsp; <span style="color:#000;"> {{Auth()->user()?Auth()->user()->house_name:''}}</span>
        @endif
        </a>
        <input type="hidden" id="house_name" value="{{Auth()->user()?Auth()->user()->house_name:''}}"/>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <div class="dropdown-divider"></div>
          <a href="{{route('user.logout')}}" class="dropdown-item">
            <i class="fas fa-envelope mr-2"></i>
            <span class="float-right text-muted text-sm" style="color:#000;">Logout</span>
          </a>
          {{-- @if(Auth()->user()->user_type == 1)
            <a href="{{route('user.profile')}}" class="dropdown-item">
                <i class="fas fa-user mr-2"></i>
                <span class="float-right text-muted text-sm" style="color:#000;">Profile</span>
            </a>
          @else --}}
              <a href="{{route('user.profile-view')}}" class="dropdown-item">
                <i class="fas fa-user mr-2"></i>
                <span class="float-right text-muted text-sm" style="color:#000;">Profile</span>
            </a>
          {{-- @endif --}}
          <a href="{{route('change.password')}}" class="dropdown-item">
            <i class="fas fa-lock mr-2"></i>
            <span class="float-right text-muted text-sm" style="color:#000;">Change Password</span>
          </a>
          <a href="{{route('faq-support')}}" class="dropdown-item">
            <i class="fas fa-file mr-2"></i>
            <span class="float-right text-muted text-sm" style="color:#000;">FAQ & Support</span>
          </a>


        </div>
      </li>
      <!-- Navbar Search -->
      <li class="nav-item">
        <!-- <a class="nav-link" data-widget="navbar-search" href="#" role="button">
          <i class="fas fa-search"></i>
        </a> -->
        <div class="navbar-search-block">
          <form class="form-inline">
            <div class="input-group input-group-sm">
              <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
              <div class="input-group-append">
                <button class="btn btn-navbar" type="submit">
                  <i class="fas fa-search"></i>
                </button>
                <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                  <i class="fas fa-times"></i>
                </button>
              </div>
            </div>
          </form>
        </div>
      </li>


      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>

    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->

  @include('admin.body.sidebar')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    @yield('admin')
  </div>
  <!-- /.content-wrapper -->
 @include('admin.body.footer')
 @include('admin.body.modal')

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="{{asset('plugins/jquery/jquery.min.js')}}"></script>
<!-- jQuery UI 1.11.4 -->
<script src="{{asset('plugins/jquery-ui/jquery-ui.min.js')}}"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="{{asset('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

<!-- Tempusdominus Bootstrap 4 -->
<script src="{{asset('plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js')}}"></script>

<!-- overlayScrollbars -->
<script src="{{asset('plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js')}}"></script>
<!-- AdminLTE App -->
<script src="{{asset('dist/js/adminlte.js')}}"></script>

<script src="{{asset('dist/js/pages/dashboard.js')}}"></script>

<!--datatable -->
<script src="{{asset('plugins/datatables/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
    <script src="{{asset('plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
    <script src="{{asset('plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
    <script src="{{asset('plugins/datatables-buttons/js/dataTables.buttons.min.js')}}"></script>
    <script src="{{asset('plugins/datatables-buttons/js/buttons.bootstrap4.min.js')}}"></script>
    <script src="{{asset('plugins/jszip/jszip.min.js')}}"></script>
    <script src="{{asset('plugins/pdfmake/pdfmake.min.js')}}"></script>
    <script src="{{asset('plugins/pdfmake/vfs_fonts.js')}}"></script>
    <script src="{{asset('plugins/datatables-buttons/js/buttons.html5.min.js')}}"></script>
    <script src="{{asset('plugins/datatables-buttons/js/buttons.print.min.js')}}"></script>
    <script src="{{asset('plugins/datatables-buttons/js/buttons.colVis.min.js')}}"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/js/bootstrap-datepicker.js"></script>

<!--New-->
<script src="{{ asset('admin/jquery-form/dist/jquery.form.min.js') }}"></script>
<script src="{{ asset('admin/noty/lib/noty.min.js') }}"></script>
<script src="{{ asset('admin/flatpickr/dist/flatpickr.min.js') }}"></script>
<script src="{{ asset('admin/wait-me/waitMe.min.js')}}"></script>
    <!-- <script>
        $(function () {
            $("#example1").DataTable({
            "responsive": true, "lengthChange": false, "autoWidth": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
            }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
            $('#example2').DataTable({
            "paging": true,
            "lengthChange": false,
            "searching": false,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            });
        });
   </script> -->

<!-- toaster js -->
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    @if(Session::has('message'))
    var type = "{{Session::get('alert-type','info')}}"
    switch(type)
    {
        case 'info':
        toastr.info(" {{Session::get('message')}} ");
        break;

        case 'success':
        toastr.success(" {{Session::get('message')}} ");
        break;

        case 'warning':
        toastr.warning(" {{Session::get('message')}} ");
        break;

        case 'error':
        toastr.error(" {{Session::get('message')}} ");
        break;
    }
    @endif
</script>
<!-- sweet alert --->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


<script src="{{asset('customeDelete.js')}}"></script>

<script>
    function fetch_sub_content(selector, url, args=null){

        var config={
        spinner: true
        }

        if(typeof args=='object'){
        config=Object.assign(config, args);
        }

        if(config.spinner){

        $(selector).waitMe({
            effect: 'facebook',
            text: 'Please! Wait ...'
        });

        }

        $(selector).load(url, null, function(){
        $(selector).waitMe('hide');
        if(typeof args=='function') args();
        });

    }

    function wait_me(selector, config=null){

    if(config){

        selector.waitMe(config);

    }else{

        selector.waitMe({
            effect: 'facebook',
            //color: '#000',
            text: 'Please! Wait ...'
        });
    }
    }


    function pop_up_msg(msg='No message specified', type='success', callback=null){
    new Noty({
    theme:'sunset',
    text: msg,
    type: type,
    timeout:1500,
    callbacks:{
        afterClose: callback
    }
    }).show();
    }

    function err_msg(err){

    var msg="Request failed to process, try again later.";

    if(err.responseJSON && err.responseJSON.msg){
    msg=err.responseJSON.msg;
    }

    return msg;

    }

    function ajax_form(form, cllback=null, config={spinner: true}){

    $('.btn-submit').prop('disabled', true);
    var redirect=$(form).data('redirect');

    if(typeof config=='object'){

    if(config.spinner) wait_me($(form));

    }

    $(form).ajaxSubmit({
    success:function(res){

        wait_me($(form), 'hide');

        if(res.msg){

        pop_up_msg(res.msg, 'success', function(){

            $('.btn-submit').prop('disabled', false);

            if(redirect) window.location.replace(redirect);
            else if(typeof cllback=='function'){
            cllback(form, res);
            }

        });

        }

        //$.notify(res.msg, 'success');
    },
    error:function(res){

        wait_me($(form), 'hide');

        var msg="Request failed to process, try again later.";

        if(res.responseJSON && res.responseJSON.msg){
        msg=res.responseJSON.msg;
        }

        pop_up_msg(msg, 'error');
        $('.btn-submit').prop('disabled', false);

    }

    });

    } //End of ajax form definition
</script>
@stack('scripts')
</body>
</html>
