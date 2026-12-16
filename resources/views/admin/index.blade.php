@extends('admin.master')
@section('admin')

     <!-- Content Header (Page header) -->
     <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
            <div class="col-sm-6 page_title">
                <h4 class="m-0"> Dashboard </h4>
            </div><!-- /.col -->
            <div class="col-sm-6">

            </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Small boxes (Stat box) -->
            @if(Auth()->user()->user_type == 1)
            <div class="row">
                <div class="col-lg-3 col-6">
                    <a href="{{ url('dashboard/case') }}" class="case-card">
                        <div class="count-badge">{{$total}}</div>
                        <div class="label">Total Case</div>
                    </a>
                </div>

                <div class="col-lg-3 col-6">
                    <a href="{{ url('dashboard/case') }}" class="case-card">
                        <div class="count-badge">{{$award}}</div>
                        <div class="label">Award</div>
                    </a>
                </div>
                <div class="col-lg-3 col-6">
                    <a href="{{ url('dashboard/case') }}" class="case-card">
                        <div class="count-badge">{{$pending}}</div>
                        <div class="label">Pending</div>
                    </a>
                </div>
                <div class="col-lg-3 col-6">
                    <a href="{{ url('dashboard/case') }}" class="case-card">
                        <div class="count-badge">{{$stay}}</div>
                        <div class="label">Stay</div>
                    </a>
                </div>
                <div class="col-lg-3 col-6">
                    <a href="{{ url('dashboard/case') }}" class="case-card">
                        <div class="count-badge">{{$compromise}}</div>
                        <div class="label">Compromised</div>
                    </a>
                </div>
                <div class="col-lg-3 col-6">
                    <a href="{{ url('dashboard/case') }}" class="case-card">
                        <div class="count-badge">{{$reject}}</div>
                        <div class="label">Dismissed</div>
                    </a>
                </div>
            </div>
            @endif
             @if(Auth()->user()->user_type == 2)
            <div class="row">
                <div class="col-lg-4 col-6">
                    <!-- small box -->
                    <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{$total_client}}</h3>

                        <p> <!--Total Case--> Total Clients/House </p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-bag"></i>
                    </div>
                    <a href="#" class="small-box-footer"> <!--More Info--> Details <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-4 col-6">
                    <!-- small box -->
                    <div class="small-box bg-success">
                    <div class="inner">

                        <h3>{{$approve_client}}<sup style="font-size: 20px"></sup></h3>

                        <p> <!--Solve Case--> Total Authorized Clients/House </p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-stats-bars"></i>
                    </div>
                    <a href="#" class="small-box-footer"> <!--More info--> Details <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-4 col-6">
                    <!-- small box -->
                    <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{$pending_client}}</h3>

                        <p><!--Pending Case--> Awaiting Clients/House </p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-person-add"></i>
                    </div>
                    <a href="#" class="small-box-footer"> <!--More info--> Details <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>

                <!-- ./col -->
            </div>
            @endif
            <!-- /.row -->

        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->

  @endsection

