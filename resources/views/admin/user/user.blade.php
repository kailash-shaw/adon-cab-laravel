@extends('admin.layout.index')
@section('page_title')
User Management
@endsection

@section('inline_css_cdn')
@endsection

@push('inline_css')
@endpush

@section('inline_js_cdn')
@endsection

@push('inline_js')
<script>

</script>
@endpush
@section('heading')
<h6 class="font-weight-bolder mb-0">User Management</h6>
@endsection



@section('breadcrumb')
<div class="container mt-3 ">
    <div class="row">
        <nav aria-label="breadcrumb">

            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="{{ url('admin') }}">Home</a>
                </li>
                <li class="breadcrumb-item text-sm text-dark active"><a class="opacity-5 text-dark"
                        href="{{ route('user.index') }}">users</a></li>
                <li class="breadcrumb-item text-sm text-dark active" aria-current="page">
                    {{ isset($pageInfo)?'Update user':'Create new' }}
                </li>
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
                    @if(isset($pageInfo))
                    {!! Form::model($pageInfo, ['route' => ['user.update',
                    encodeC($pageInfo->id)],'method'=>'post','enctype'=>'multipart/form-data' ,'class'=>'row g-1'])
                    !!}
                    @method('PUT')
                    @else
                    {!! Form::open(['route'
                    =>['user.store'],'method'=>'post','enctype'=>'multipart/form-data' ,'class'=>'row
                    g-1'])
                    !!}
                    @endif

                    {{-- <form class="row g-1"> --}}
                    <div class="form-group col-4">
                        <label for="first_name" class="form-control-label">First Name </label>
                        {!! Form::text('first_name', null, ['class'=>'form-control','id'=>'first_name']) !!}
                        @error('first_name')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group col-4">
                        <label for="last_name" class="form-control-label">Last Name</label>

                        {!! Form::text('last_name', null, ['class'=>'form-control','id'=>'last_name']) !!}
                        @error('last_name')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group col-4">
                        <label for="example-email-input" class="form-control-label">Email</label>


                        {!! Form::email('email', null, ['class'=>'form-control','id'=>'email']) !!}
                        @error('email')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror


                    </div>

                    <div class="form-group col-4">
                        <label for="phone" class="form-control-label">Phone</label>

                        {!! Form::number('phone', null, ['class'=>'form-control','id'=>'phone']) !!}
                        @error('phone')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror


                    </div>
                    <div class="form-group col-4">
                        <label for="license_no" class="form-control-label">License No.</label>

                        {!! Form::text('license_no', null, ['class'=>'form-control','id'=>'license_no']) !!}
                        @error('license_no')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror


                    </div>
                    <div class="form-group col-4">

                        <div class="mb-3">
                            <label for="formFile" class="form-label">Profile Picture</label>
                            <input class="form-control" type="file" id="formFile" name="profile">
                        </div>
                    </div>

                    <h6 class="mt-2">User Address</h6>

                    <div class="form-group col-3">
                        <label for="address" class="form-control-label">Address</label>

                        {!! Form::text('address', null, ['class'=>'form-control','id'=>'address'])
                        !!}
                        @error('address')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror


                    </div>
                    {{-- <div class="form-group col-3">
                        <label for="state" class="form-control-label">State</label>
                        {!! Form::text('state', null, ['class'=>'form-control','id'=>'state'])
                        !!}
                        @error('state')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div> --}}
                <div class="form-group col-3">
                    <label for="city" class="form-control-label">District</label>
                    {!! Form::select('district', $district, null, ['class'=>'form-control','id'=>'state']) !!}
                    @error('district')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group col-3">
                    <label for="pincode" class="form-control-label">Pincode</label>
                    {!! Form::text('pincode', null, ['class'=>'form-control','id'=>'pincode'])
                    !!}
                    @error('pincode')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <h6 class="mt-2">Vehicle Info</h6>


                @foreach ($vehicleType as $type)
                <div class="form-group col-3">
                    {!! Form::hidden('vehicle_type[]',$type->id , []) !!}
                    <label for="vehicle_number" class="form-control-label">Number of
                        {{ ucfirst($type->name) }}</label>



                    {!! Form::number('vehicle_number[]', $vehicleCount[$type->id]??0,
                    ['class'=>'form-control','id'=>'vehicle_number','min'=>'0','required'=>true]) !!}


                </div>

                @endforeach

                <h6 class="mt-2">Account Info</h6>

                <div class="form-group col-4">
                    <label for="account_number" class="form-control-label">Account Number </label>
                    {!! Form::text('account_number', null, ['class'=>'form-control','id'=>'account_number']) !!}
                    @error('account_number')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group col-4">
                    <label for="account_holder_name" class="form-control-label">Account Holder Name</label>

                    {!! Form::text('account_holder_name', null, ['class'=>'form-control','id'=>'account_holder_name'])
                    !!}
                    @error('account_holder_name')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group col-4">
                    <label for="bank_name" class="form-control-label">Bank Name</label>

                    {!! Form::text('bank_name', null, ['class'=>'form-control','id'=>'bank_name'])
                    !!}
                    @error('bank_name')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group col-4">
                    <label for="ifsc_code" class="form-control-label">IFSC Code</label>

                    {!! Form::text('ifsc_code', null, ['class'=>'form-control','id'=>'ifsc_code'])
                    !!}
                    @error('ifsc_code')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>




                <div class="form-group col-4">
                    <label class="form-control-label">Status</label> <br>

                    <div class="form-check form-check-inline ml-4">


                        {!! Form::radio('status', 1, true, ['id'=>'active','class'=>'form-check-input']) !!}
                        <label class="form-check-label" for="active">Active</label>
                    </div>
                    <div class="form-check form-check-inline">


                        {!! Form::radio('status', 0, null, ['id'=>'inactive','class'=>'form-check-input']) !!}
                        <label class="form-check-label" for="inactive">Inactive</label>
                    </div>
                </div>

                <div class="form-group">
                    <button class="btn btn-icon btn-3 btn-primary" type="submit">
                        {{-- <span class="btn-inner--icon"><i class="ni ni-button-play"></i></span> --}}
                        <span class="btn-inner--text">{{ isset($pageInfo)?'Update':'Save' }}</span>
                    </button>
                    <a class="btn btn-icon btn-3 btn-dark" href="{{ route('user.index') }}">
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
