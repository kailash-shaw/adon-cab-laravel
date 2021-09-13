@extends('admin.layout.index')

@section('page_title')
Change Password
@endsection

@section('inline_css_cdn')
<link rel="stylesheet" href="//cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/gijgo/1.9.13/combined/css/gijgo.min.css">
@endsection

@push('inline_css')
<style>
    .gj-modal {
        z-index: 9999999;
    }

</style>
@endpush

@section('inline_js_cdn')
<script src="//cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap5.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gijgo/1.9.13/combined/js/gijgo.min.js"></script>
@endsection



@section('heading')
<h6 class="font-weight-bolder mb-0">Change Password</h6>
@endsection


@section('breadcrumb')

<div class="container mt-3 ">
    <div class="row">
        <nav aria-label="breadcrumb">

            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="{{ url('admin') }}">Home</a>
                </li>

                <li class="breadcrumb-item text-sm text-dark active" aria-current="page">change password</li>
            </ol>
        </nav>
    </div>
</div>
@endsection


@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>User Info</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="container">

                    {!! Form::open(['route' =>
                    ['adminChangePassword'],'method'=>'post','enctype'=>'multipart/form-data' ,'class'=>'row g-1'])
                    !!}
                    @csrf



                    {{-- <form class="row g-1"> --}}
                    <div class="form-group col-4">
                        <label for="password" class="form-control-label">New Password</label>
                        {!! Form::password('password', null, ['class'=>'form-control','id'=>'password']) !!}
                        @error('password')
                        <br>
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group col-4">
                        <label for="confirm_password" class="form-control-label">Confirm Password</label>
                        {!! Form::password('cpassword', null, ['class'=>'form-control','id'=>'confirm_password']) !!}
                        @error('cpassword')
                        <br>
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>



                    <div class="form-group">
                        <button class="btn btn-icon btn-3 btn-primary" type="submit">
                            {{-- <span class="btn-inner--icon"><i class="ni ni-button-play"></i></span> --}}
                            <span class="btn-inner--text">Chnage Password</span>
                        </button>
                        <a class="btn btn-icon btn-3 btn-dark" href="{{ route('adminDashboard') }}">
                            {{-- <span class="btn-inner--icon"><i class="fa fa-back"></i></span> --}}
                            <span class="btn-inner--text">Back</span>
                        </a>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@push('inline_js')
<script>

</script>
@endpush
