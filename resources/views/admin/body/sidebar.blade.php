@php
    $prefix = Request::route()->getPrefix();
    $route = Route::current()->getName();
    $convertroute = explode('.',$route);


@endphp
<style>
   .brand-text {
    padding-left: 20px;
    display: inline-block;
    animation: fadeOpacity 2s infinite alternate;
    font-size: 1.6rem;
    color:navy;
}

@keyframes fadeOpacity {
    from { opacity: 0.5; }
    to { opacity: 1; }
}
</style>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{url('/dashboard')}}" class="brand-link" style="background-color: #f8f9fa; color: #141639;">
      {{-- <img src="{{asset('dist/img/AdminLTELogo.png')}}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8"> --}}
      <span class="brand-text font-weight-bold animated-bounce" style="padding-left:20px;">Arbitrator's Diary</span>
    </a>
    @php
     $user_img = Auth()->user()->user_image;
    @endphp
    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      {{-- <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{asset($user_img?$user_img:'dist/img/user2-160x160.jpg')}}" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="{{url('/dashboard')}}" class="d-block">
             @if(Auth()->user()->user_type == 2)
              &nbsp; <span> {{Auth()->user()?Auth()->user()->name:''}}</span>
              @else
              &nbsp; <span> {{Auth()->user()?Auth()->user()->house_name:''}}</span>
              @endif
          </a>
        </div>
      </div> --}}

      <!-- SidebarSearch Form -->
      {{-- <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search here..." aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div> --}}

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->

            <li class="nav-item">
              <a href="{{url('/dashboard')}}" class="nav-link {{$convertroute[0] == 'dashboard' ? 'active' : '' }}">
                <i class="nav-icon fas fa-home"></i>
                <p>
                  Dashboard
                </p>
              </a>

            </li>

          @if(Auth()->user()->user_type == 1)
            <li class="nav-item">
            <a href="{{route('case.index')}}" class="nav-link {{$convertroute[0] == 'case' ? 'active' : '' }}">
                <i class="nav-icon fas fa-balance-scale"></i>
                <p>
                  <!--Case--> Misc. Cases
                </p>
              </a>

            </li>


          {{-- <li class="nav-item">
          <a href="{{route('user.index')}}" class="nav-link {{$convertroute[0] == 'user' ? 'active' : '' }}">
              <i class="nav-icon fas fa-edit"></i>
              <p>
                <!--User--> Arbitrators
              </p>
            </a>
          </li> --}}
          <li class="nav-item">
          <a href="{{route('user.arbitrators')}}" class="nav-link {{$convertroute[0] == 'user' ? 'active' : '' }}">
              <i class="nav-icon fas fa-users"></i>
              <p>
                <!--User--> Arbitrators
              </p>
            </a>
          </li>

          <li class="nav-item">
          <a href="{{route('secretary.index')}}" class="nav-link {{$convertroute[0] == 'secretary' ? 'active' : '' }}">
              <i class="nav-icon fas fa-user-tie"></i>
              <p>
                <!--Secratary--> Secretary
              </p>
            </a>
          </li>

           <li class="nav-item">
          <a href="{{route('complainant.report')}}" class="nav-link {{$route == 'complainant.report' ? 'active' : '' }}">
              <i class="nav-icon fas fa-list"></i>
              <p>
                <!--User--> Arbitrator's Report
              </p>
            </a>
          </li>

          <li class="nav-item">
              <a href="{{route('payment-report')}}" class="nav-link {{$route == 'payment-report' ? 'active' : '' }}">
                  <i class="nav-icon fas fa-money-bill"></i>
                  <p>
                    Payment Report
                  </p>
              </a>
          </li>
           {{-- <li class="nav-item">
            <a href="{{route('cron.perday')}}" class="nav-link {{$route == 'cron.perday' ? 'active' : '' }}">
                <i class="nav-icon fas fa-edit"></i>
                <p>
                  <!--Case--> Send SMS
                </p>
              </a>

            </li> --}}
          @endif


          @if(Auth()->user()->user_type == 2)
            <li class="nav-item">
            <a href="{{route('advocate.index')}}" class="nav-link {{$convertroute[0] == 'advocate' ? 'active' : '' }}">
                <i class="nav-icon fas fa-edit"></i>
                <p>
                  <!--Advocate--> House/Client
                </p>
              </a>
            </li>
             <li class="nav-item">
              <a href="{{route('client.report')}}" class="nav-link {{$route == 'client.report' ? 'active' : '' }}">
                  <i class="nav-icon fas fa-edit"></i>
                  <p>
                    <!--User--> Client Report
                  </p>
                </a>
              </li>
            <li class="nav-item">
            <a href="{{route('case.status-setting')}}" class="nav-link {{$route == 'case.status-setting' ? 'active' : '' }}">
                <i class="nav-icon fas fa-cog"></i>
                <p>
                    <!--ক্লায়েন্ট রিপোর্ট-->  Status Setting
                </p>
                </a>
            </li>

             <li class="nav-item">
              <a href="{{route('payment-report')}}" class="nav-link {{$route == 'payment-report' ? 'active' : '' }}">
                  <i class="nav-icon fas fa-money-bill"></i>
                  <p>
                    Payment Report
                  </p>
              </a>
          </li>

          @endif

          <li class="nav-item">
              <a href="{{route('faq-support')}}" class="nav-link {{$route == 'faq-support' ? 'active' : '' }}">
                <i class="nav-icon fas fa-file"></i>
                <p>
                  FAQ & Support
                </p>
              </a>
            </li>

            <li class="nav-item">
              <a href="{{route('terms-and-condition')}}" class="nav-link {{ request()->routeIs('terms-and-condition') ? 'active'  : '' }}">
                <i class="nav-icon fas fa-lock"></i>
                <p>
                  Terms & Condition
                </p>
              </a>
            </li>


          <!-- <li class="nav-item">
            <a href="#" class="nav-link {{$convertroute[0] == 'case' ? 'active' : '' }}">
              <i class="nav-icon fas fa-edit"></i>
              <p>
                Case
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview menu_open">

              <li class="nav-item">
                <a href="{{route('case.index')}}" class="nav-link {{$convertroute[0] == 'case' ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Case</p>
                </a>
              </li>
            </ul>
          </li> -->



        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
