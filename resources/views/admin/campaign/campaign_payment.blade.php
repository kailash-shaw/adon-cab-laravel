@extends('admin.layout.index')
@section('page_title')
Campaign Management
@endsection

@section('inline_css_cdn')
<link rel="stylesheet" href="//cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
{{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/gijgo/1.9.13/combined/css/gijgo.min.css"> --}}
@endsection

@push('inline_css')

@endpush

@section('inline_js_cdn')
<script src="//cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap5.min.js"></script>

{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/gijgo/1.9.13/combined/js/gijgo.min.js"></script> --}}

<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection


@section('heading')
<h6 class="font-weight-bolder mb-0">Campaign Management</h6>
@endsection


@section('breadcrumb')
<div class="container mt-3 ">
    <div class="row">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="{{ url('admin') }}">Home</a>
                </li>
                <li class="breadcrumb-item text-sm text-dark active"><a class="opacity-5 text-dark"
                        href="{{ route('campaign.index') }}">campaign</a></li>
                <li class="breadcrumb-item text-sm text-dark active" aria-current="page">File List</li>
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
                <h6>Campaign Info</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="container">
                    @if(isset($pageInfo))
                    {!! Form::model($pageInfo, ['route' => ['campaign.update',
                    encodeC($pageInfo->id)],'method'=>'post','enctype'=>'multipart/form-data' ,'class'=>'row g-1'])
                    !!}
                    @method('PUT')
                    @else
                    {!! Form::open(['route'
                    =>['campaign.store'],'method'=>'post','enctype'=>'multipart/form-data' ,'class'=>'row
                    g-1'])
                    !!}
                    @endif

                    {{-- <form class="row g-1"> --}}
                    <div class="form-group col-4">
                        <label for="name" class="form-control-label">Campagin Name</label>
                        {!! Form::text('name', null,
                        ['class'=>'form-control bg-transparent
                        border-0','id'=>'name','readonly'=>true,'disabled'=>true])
                        !!}
                        @error('name')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group col-2">
                        <label for="start_date" class="form-control-label">Assign Date</label>

                        {!! Form::text('start_date', old('start_date', isset($pageInfo)?$pageInfo->start_date:''),
                        ["id"=>"start_date", "class"=>"form-control bg-transparent border-0", "placeholder"=>"from date"
                        ,'readonly'=>true,'disabled'=>true]) !!}
                        @error('start_date')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group col-2">
                        <label for="end_date" class="form-control-label">End Date</label>
                        {!! Form::text('end_date', old('end_date', isset($pageInfo)?$pageInfo->end_date:''),
                        ["id"=>"end_date", "class"=>"form-control bg-transparent border-0", "placeholder"=>"to date"
                        ,'readonly'=>true,'disabled'=>true]) !!}


                        @error('end_date')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group col-2">
                        <label for="upload_interval" class="form-control-label">File Upload Duration</label>

                        {!! Form::number('upload_interval', null,
                        ['class'=>'form-control bg-transparent border-0','id'=>'upload_interval','min'=>'0'
                        ,'readonly'=>true,'disabled'=>true])
                        !!}
                        @error('upload_interval')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group col-2">
                        <label for="upload_interval" class="form-control-label">Rate</label>

                        {!! Form::number('rate', null,
                        ['class'=>'form-control bg-transparent border-0','id'=>'upload_interval','min'=>'0'
                        ,'readonly'=>true,'disabled'=>true])
                        !!}
                        @error('rate')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <hr>
                    <div class="form-group col-10">
                        <h6 class="mt-3">Payment To User</h6>
                    </div>
                    <div class="form-group col-1 float-right">
                        {{-- <h6 class="mt-3"> --}}
                        <a class="btn btn-success pull-left mt-3"
                            href="{{ url('admin/download-camp-payment-list',encodeC($pageInfo->id)) }}">
                            {{-- <span class="fa fa-download"></span> --}}
                            Export
                        </a>
                        {{-- </h6> --}}
                    </div>


                    <hr>
                    <div class="form-group col-12">
                        <div class="p-0 ">



                            <table class=" table table-borderless table-light table-hover mb-0" id="list">
                                <thead>
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                            Sl</th>
                                        <th
                                            class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7 ps-2">
                                            name</th>
                                        <th
                                            class="text-left text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                            Phone</th>
                                        <th class="text-left text-uppercase text-secondary text-xs font-weight-bolder
                                            opacity-7">
                                            Vehicle</th>
                                        <th class="text-left text-uppercase text-secondary text-xs font-weight-bolder
                                            opacity-7">
                                            Vehicle No. </th>
                                        <th class="text-left text-uppercase text-secondary text-xs font-weight-bolder
                                            opacity-7">
                                            Vehicle Required </th>
                                        <th class="text-left text-uppercase text-secondary text-xs font-weight-bolder
                                            opacity-7">
                                            View Files</th>
                                        <th class="text-left text-uppercase text-secondary text-xs font-weight-bolder
                                            opacity-7">
                                            Payment</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($userList as $userKey=>$item)
                                    <tr>
                                        <td class="text-center">{{ $userKey+1 }}</td>
                                        <td>{{ $item->first_name }} {{ $item->last_name }}</td>
                                        <td>{{ $item->phone }}</td>
                                        <td>
                                            {{ $item->register_vehicle }}

                                            @foreach ($item->vehicleTypeWithName as $key=>$type)
                                            @if ($type->pivot->vehicle_number>0)
                                            {{ ($key!=0)?'':'' }}{{ucfirst($type->name) }}
                                            @endif
                                            @endforeach
                                        </td>
                                        <td>
                                            @php
                                            $totalVehicle=0;
                                            @endphp
                                            @foreach ($item->vehicleTypeWithName as $key=>$type)
                                            @php
                                            $totalVehicle +=$type->pivot->vehicle_number;
                                            @endphp
                                            {{-- {{ ($key!=0)?'+':'' }}{{ $type->pivot->vehicle_number  }} = --}}
                                            @endforeach
                                            @if (count($item->vehicleTypeWithName))

                                            {{  $totalVehicle }}
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                            $totalVehicleReq=0;
                                            @endphp
                                            @foreach ($item->getAssingedCamplaignList as $key=>$type)
                                            @php
                                            $totalVehicleReq +=$type->pivot->vehicle_req;
                                            @endphp
                                            {{-- {{ ($key!=0)?'+':'' }}{{ $type->pivot->vehicle_number  }} = --}}
                                            @endforeach
                                            @if (count($item->getAssingedCamplaignList))

                                            {{  $totalVehicleReq }}
                                            @endif
                                        </td>


                                        <td>
                                            <!-- Button trigger modal -->
                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#filesModal{{ $userKey }}">
                                                Show Files
                                            </button>

                                            <!-- Modal -->
                                            <div class="modal fade " id="filesModal{{ $userKey }}" tabindex="-1"
                                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-scrollable">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLabel">
                                                                {{ $pageInfo->name }}
                                                            </h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">


                                                            <table
                                                                class="table table-striped table-hover table-bordered table-danger">
                                                                <thead>

                                                                    <th>Sl.</th>
                                                                    <th>
                                                                        Image
                                                                    </th>
                                                                    <th>
                                                                        Clicked Date
                                                                    </th>
                                                                </thead>
                                                                <tbody>
                                                                    @forelse ($item->getCampaignFileList as
                                                                    $fileKey=>$file)
                                                                    <tr class="table-active">
                                                                        <td>

                                                                            {{   $fileKey+1 }}
                                                                        </td>
                                                                        <td>

                                                                            <a href="{{ $file->original_path }}"
                                                                                download target="_blank">
                                                                                <img src="{{ $file->original_path }}"
                                                                                    alt="" width="80">
                                                                            </a>
                                                                        </td>

                                                                        <td>{{ ($file->clicked_date)?date('d/m/Y',strtotime($file->clicked_date)):'N/A' }}
                                                                        </td>
                                                                    </tr>

                                                                    @empty
                                                                    <tr>
                                                                        <td colspan="3">No file found</td>
                                                                    </tr>
                                                                    @endforelse

                                                                    {{-- <tr>
                                                                        <th scope="row">3</th>
                                                                        <td colspan="2" class="table-active">Larry the
                                                                            Bird</td>
                                                                        <td>@twitter</td>
                                                                    </tr> --}}
                                                                </tbody>
                                                            </table>

                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-dark"
                                                                data-bs-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </td>
                                        <td>
                                            <!-- Button trigger modal -->
                                            <button type="button" class="btn btn-primary" onclick="payFunction(this)"
                                                data-userid="{{ encodeC($item->id)}}" data-title="
                                                {{ $pageInfo->name }}"
                                                data-paymenturl={{ route('payment',encodeC($pageInfo->id)) }}>
                                                Pay
                                            </button>
                                            <!-- Button trigger modal -->
                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#paymentHistoryModal{{ $userKey }}">
                                                Payment History
                                            </button>





                                            <!-- Modal Payment History -->
                                            <div class="modal fade " id="paymentHistoryModal{{ $userKey }}"
                                                tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-scrollable">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLabel">
                                                                {{ $pageInfo->name }}
                                                            </h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">


                                                            <table class="table table-bordered table-danger">
                                                                <thead>
                                                                    <th>
                                                                        Sl.
                                                                    </th>
                                                                    <th>
                                                                        Amount
                                                                    </th>
                                                                    <th>
                                                                        Payment Date
                                                                    </th>
                                                                </thead>
                                                                <tbody>
                                                                    @forelse ($item->getCampaignPaymentList as
                                                                    $amountKey=>$amount)
                                                                    <tr class="table-active">
                                                                        <td>

                                                                            {{$amountKey+1}}
                                                                        </td>
                                                                        <td>

                                                                            {{$amount->amount}}
                                                                        </td>

                                                                        <td>{{ ($amount->created_at)?date('d/m/Y h:i A',strtotime($amount->created_at)):'N/A' }}
                                                                        </td>
                                                                    </tr>

                                                                    @empty
                                                                    <tr>
                                                                        <td colspan="3">No Payment.</td>
                                                                    </tr>
                                                                    @endforelse

                                                                </tbody>
                                                            </table>

                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-dark"
                                                                data-bs-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach

                                </tbody>
                            </table>

                        </div>


                    </div>


                    <div class="form-group">

                        <a class="btn btn-icon btn-3 btn-dark" type="button" href="{{ route('campaign.index') }}">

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
    /*$( '#list' ).on( 'draw.dt', function () {
        setTimeout( () => {
            $( document ).find( '[data-toggle="tooltip"]' ).tooltip();
        }, 2000 );
    } );*/
    $( function () {
        $( '#list' ).DataTable( {
            processing: true,
            serverSide: false,
            language: {
                paginate: {
                    next: '<i class="fa fa-angle-double-right">',
                    previous: '<i class="fa fa-angle-double-left">'
                }
            },

            "pageLength": 100,
            "order": [
                // [0, 'desc'],

            ],
            "columnDefs": [ {
                'orderable': false,
                'targets': [ 0, 4 ]
            } ],
        } );
    } );



    function payFunction( id ) {


        const userId = $( id ).data( 'userid' );
        const title = $( id ).data( 'title' );
        const paymentUrl = $( id ).data( 'paymenturl' );
        const swalWithBootstrapButtons = Swal.mixin( {
            customClass: {
                confirmButton: 'btn btn-primary m-r-5',
                cancelButton: 'btn btn-info'
            },
            buttonsStyling: true
        } );

        swalWithBootstrapButtons.fire( {
            title: `${title}`,
            html: `<input type="number" name="amount" id="amount" class="swal2-input" placeholder="amount">`,
            focusConfirm: false,
            preConfirm: () => {
                const amount = Swal.getPopup().querySelector( '#amount' ).value

                if ( !amount ) {
                    Swal.showValidationMessage( `Please enter the amount.` )
                }
                return {
                    amount: amount
                }
            },

            showCancelButton: true,
            allowOutsideClick: false,
            allowEscapeKey: false,
            confirmButtonText: '<i class="fa fa-lg fa-trash"></i> Yes, Pay it!',
            cancelButtonText: '<i class="fa fa-lg  fa-arrow-alt-circle-left"></i> No, Cancel!',
            reverseButtons: true,
            background: '#fff ',
            backdrop: `rgb(240 242 255 / 70%)`,
            confirmButtonColor: '#2a41e8',
            cancelButtonColor: '#17a2b8',
        } ).then( ( result ) => {


            console.log( result.value );

            if ( result.value.amount ) {
                let amount = result.value.amount;
                const csrf_token = $( 'meta[name="csrf-token"]' ).attr( 'content' );
                $.ajax( {
                    method: 'post',
                    url: paymentUrl,
                    cache: false,
                    data: {
                        amount: amount,
                        userId: userId
                    },
                    headers: {
                        'X-CSRF-TOKEN': $( 'meta[name="csrf-token"]' ).attr( 'content' )
                    },
                    success: ( data ) => {
                        console.log( data );
                        if ( data.status == 1 ) {
                            swalWithBootstrapButtons.fire(
                                'Success!',
                                `You've successfully paid for the user.`,
                                'success'
                            )
                            setTimeout( () => {
                                window.location.reload();
                            }, 2000 );
                        } else {
                            swalWithBootstrapButtons.fire(
                                'Failed',
                                'Playment faild. Please try again.',
                                'danger'
                            )
                        }
                    }
                } )
            } else if (
                /* Read more about handling dismissals below */
                result.dismiss === Swal.DismissReason.cancel
            ) {
                // swalWithBootstrapButtons.fire(
                // 'Cancelled',
                // 'Your imaginary file is safe :)',
                // 'error'
                // )
            }
        } )


    };

</script>
@endpush
