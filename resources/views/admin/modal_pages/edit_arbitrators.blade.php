@extends('admin.modal_pages.base')
<style>
    .listFlag{
        height: 20px;
        border-radius: 50%;
        width: 20px;
        margin-right: 5px;
    }

    .btn1{
        background-color: #141639c4 !important;
        color:white !important;
        border-radius: 20px;
        box-shadow:none !important;
    }
    .btn1:hover{
        background: #ffff !important;
        color: #141639c4 !important;
        border-radius: 20px;
        border: 1px solid #141639c4;
    }
    .clear-btn{
        border-radius: 18px 18px 18px 18px;
        color: white;
        font-weight: 700;
        height: 34px;
        margin-top: 5.5px;
        width: 5%;
        background-color: #ffbd59 !important;
        border: 1px solid #ffbd59;
    }
    .clear-btn:hover{
        border: 1px solid  #ffbd59;
        width: 5%;
        border-radius: 18px 18px 18px 18px;
        background-color: white !important;
        color: #ffbd59 !important;
        font-weight: 700;
        height: 34px;
        margin-top: 5.5px;
    }
</style>
@section('main')
<div class="container" style="background-color: white; border-radius: 6px;">
    <div class="row">
        <div class="col-md-12 p-3">
            <form class="modal-form" action="{{ url()->current() }}" method="POST" enctype="multipart/form-data">
            {{ csrf_field() }} 
                <div class="row">
                    <input type="hidden" name="id" value="{{$user_info->id}}" />
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Name <span style="color:red;"> &nbsp; * </span></label>
                            <div class="form-icon position-relative">
                                <input type="text" name="name" value="{{$user_info->name}}" class="form-control" id="name" autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label"> Designation <span style="color:red;"> &nbsp;  </span></label>
                            <div class="form-icon position-relative">
                                <input type="text" name="designation" value="{{$user_info->designation}}" class="form-control" id="designation" autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label"> Email <span style="color:red;"> &nbsp;  </span></label>
                            <div class="form-icon position-relative">
                                <input type="email" name="email"  value="{{$user_info->email}}" class="form-control" id="email" autocomplete="off">
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label"> Phone <span style="color:red;"> &nbsp; * </span></label>
                            <div class="form-icon position-relative">
                                <input type="text" name="phone" value="{{$user_info->phone}}" class="form-control" id="phone">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label"> Status <span style="color:red;"> &nbsp;  </span></label>
                            <div class="form-icon position-relative"> 
                                <select class="form-control" name="status">
                                    <option disabled selected> Select Status </option> 
                                      <option value="1" @if($user_info->status == 1) selected @endif>Active</option>
                                      <option value="0" @if($user_info->status == 0) selected  @endif>Inactive</option> 
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label"> Address</label>
                            <div class="form-icon position-relative">
                                <textarea type="text" name="address" rows="2" class="form-control" id="address">{{$user_info->address}} </textarea>
                            </div>
                        </div>
                    </div>
                     
                    <div class="col-md-12">
                        <div class="mt-2 text-center">
                            <button type="button" class="btn clear-btn" data-dismiss="modal" style="font-size: 13px; height: auto; width: auto; margin: 0px;">
                                Cancel
                            </button>
                            <button type="submit" class="btn btn1" style="padding: 5px 18px;">
                                {{ __('Save') }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<input type="hidden" value="{{url('/')}}" id="base">
<script>

    $(function(){
         //$('.select2').select2();
        $('#modal_page_footer').hide();

        $('#reg_date').flatpickr({
            //enableTime: true,
            disableMobile: "true",
            dateFormat:'d-m-Y',
        });
    });


    </script>
@endsection
