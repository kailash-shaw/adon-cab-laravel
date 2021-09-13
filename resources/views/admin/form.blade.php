@extends('admin.layout.index')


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



@section('breadcrumb')
<nav aria-label="breadcrumb">
    <h6 class="font-weight-bolder mb-0">Product Management</h6>
    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
        <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="{{ url('admin') }}">Home</a>
        </li>
        <li class="breadcrumb-item text-sm text-dark active"><a class="opacity-5 text-dark"
                href="{{ url('product') }}">products</a></li>
        <li class="breadcrumb-item text-sm text-dark active" aria-current="page">list</li>
    </ol>
</nav>
@endsection


@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Authors table</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="container">
                    <form class="row g-1">
                        <div class="form-group col-4">
                            <label for="example-text-input" class="form-control-label">Text</label>
                            <input class="form-control" type="text" value="John Snow" id="example-text-input">
                        </div>
                        <div class="form-group col-4">
                            <label for="example-search-input" class="form-control-label">Search</label>
                            <input class="form-control" type="search" value="Tell me your secret ..."
                                id="example-search-input">
                        </div>
                        <div class="form-group col-4">
                            <label for="example-email-input" class="form-control-label">Email</label>
                            <input class="form-control" type="email" value="@example.com" id="example-email-input">
                        </div>
                        <div class="form-group col-4">
                            <label for="example-url-input" class="form-control-label">URL</label>
                            <input class="form-control" type="url" value="" id="example-url-input">
                        </div>
                        <div class="form-group">
                            <label for="example-tel-input" class="form-control-label">Phone</label>
                            <input class="form-control" type="tel" value="40-(770)-888-444" id="example-tel-input">
                        </div>
                        <div class="form-group">
                            <label for="example-password-input" class="form-control-label">Password</label>
                            <input class="form-control" type="password" value="password" id="example-password-input">
                        </div>
                        <div class="form-group">
                            <label for="example-number-input" class="form-control-label">Number</label>
                            <input class="form-control" type="number" value="23" id="example-number-input">
                        </div>
                        <div class="form-group">
                            <label for="example-datetime-local-input" class="form-control-label">Datetime</label>
                            <input class="form-control" type="datetime-local" value="2018-11-23T10:30:00"
                                id="example-datetime-local-input">
                        </div>
                        <div class="form-group">
                            <label for="example-date-input" class="form-control-label">Date</label>
                            <input class="form-control" type="date" value="2018-11-23" id="example-date-input">
                        </div>
                        <div class="form-group">
                            <label for="example-month-input" class="form-control-label">Month</label>
                            <input class="form-control" type="month" value="2018-11" id="example-month-input">
                        </div>
                        <div class="form-group">
                            <label for="example-week-input" class="form-control-label">Week</label>
                            <input class="form-control" type="week" value="2018-W23" id="example-week-input">
                        </div>
                        <div class="form-group">
                            <label for="example-time-input" class="form-control-label">Time</label>
                            <input class="form-control" type="time" value="10:30:00" id="example-time-input">
                        </div>
                        <div class="form-group">
                            <label for="example-color-input" class="form-control-label">Color</label>
                            <input class="form-control" type="color" value="#5e72e4" id="example-color-input">
                        </div>
                        <div class="form-group">
                            <button class="btn btn-icon btn-3 btn-info" type="button">
                                {{-- <span class="btn-inner--icon"><i class="ni ni-button-play"></i></span> --}}
                                <span class="btn-inner--text">Save</span>
                            </button>
                            <button class="btn btn-icon btn-3 btn-danger" type="button">
                                {{-- <span class="btn-inner--icon"><i class="fa fa-back"></i></span> --}}
                                <span class="btn-inner--text">Back</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
