@extends('admin.layout.index')

@section('page_title')
Campaign Management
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
                <li class="breadcrumb-item text-sm text-dark active" aria-current="page">{{ isset($pageInfo)?'Update':'Create
                    New' }}</li>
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
                        {!! Form::text('name', null, ['class'=>'form-control','id'=>'name']) !!}
                        @error('name')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group col-4">
                        <label for="start_date" class="form-control-label">Assign Date</label>

                        {!! Form::text('start_date', old('start_date', isset($pageInfo)?$pageInfo->start_date:''),
                        ["id"=>"start_date", "class"=>"form-control", "placeholder"=>"from date"]) !!}
                        @error('start_date')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group col-4">
                        <label for="end_date" class="form-control-label">End Date</label>
                        {!! Form::text('end_date', old('end_date', isset($pageInfo)?$pageInfo->end_date:''),
                        ["id"=>"end_date", "class"=>"form-control", "placeholder"=>"to date"]) !!}


                        @error('end_date')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group col-3">
                        <label for="upload_interval" class="form-control-label">File Upload Duration Day(s)</label>

                        {!! Form::number('upload_interval', null,
                        ['class'=>'form-control','id'=>'upload_interval','min'=>'0']) !!}
                        @error('upload_interval')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group col-3">
                        <label for="upload_interval" class="form-control-label">Rate</label>

                        {!! Form::number('rate', null,
                        ['class'=>'form-control','id'=>'rate','min'=>'0' ,'step'=>"any","required"=>true]) !!}
                        @error('rate')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>


                    <h6 class="mt-3">Assign To User</h6>

                    <div class="form-group col-12">
                        <div class="p-0">



                            <table class=" table table-borderless table-light table-hover mb-0" id="list">
                                <thead>
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                            Sl</th>
                                        <th
                                            class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7 ps-2">
                                            name</th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                            Email</th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                            Register Vehicle</th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                            Vehicle Number </th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                            Assign</th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                            Vehicle Required</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($userList as $key=>$item)
                                    <tr>
                                        <td>{{ $key+1 }}</td>
                                        <td>{{ $item->first_name }} {{ $item->last_name }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td>{{ $item->register_vehicle }}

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
                                            {{-- {{ dd($item->id,$campaignUsers) }} --}}

                                            {!! Form::checkbox('assignUserId[]', $item->id,

                                            isset($campaignUsers)?isset($campaignUsers[$item->id])?true:false:null,

                                            ['class'=>'form-controll'])
                                            !!}
                                        </td>
                                        <td>
                                            {{-- {{ dd($item->id,$campaignUsers) }} --}}

                                            {{-- {!! Form::checkbox('assignUserId[]', $item->id,

                                            isset($campaignUsers)?in_array($item->id,$campaignUsers)?true:false:null,

                                            ['class'=>'form-controll'])
                                            !!} --}}


                                            {!! Form::number('vehicle_req['.$item->id.']',

                                            isset($campaignUsers)?isset($campaignUsers[$item->id])?$campaignUsers[$item->id]:null:null
                                            ,
                                            ['class'=>'form-controll','min'=>'1','max'=>$totalVehicle])
                                            !!}
                                        </td>
                                    </tr>
                                    @endforeach

                                </tbody>
                            </table>

                        </div>


                    </div>


                    <div class="form-group">
                        <button class="btn btn-icon btn-3 btn-primary" type="submit">
                            {{-- <span class="btn-inner--icon"><i class="ni ni-button-play"></i></span> --}}
                            <span class="btn-inner--text">Save</span>
                        </button>
                        <a class="btn btn-icon btn-3 btn-dark" href="{{ route('campaign.index') }}">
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
    var from_date = $( '#start_date' ).val();
    if ( !from_date ) {
        $( '#end_date' ).attr( 'disabled', true )
    }

    $( '#start_date' ).datetimepicker( {
        // uiLibrary: 'bootstrap4',
        modal: true,
        footer: true,
        format: 'mm/dd/yyyy hh:MM TT',
        datepicker: {
            disableDates: function ( date ) {
                const currentDate = new Date().setHours( 0, 0, 0, 0 );
                return ( date.setHours( 0, 0, 0, 0 ) >= currentDate ) ? true : false;
            }
        },
        change: function ( e ) {
            // alert()
            from_date = $( '#start_date' ).val();
            if ( from_date ) {
                $( '#end_date' ).attr( 'disabled', false )
            }
        }
    } );

    $( '#end_date' ).datetimepicker( {
        // uiLibrary: 'bootstrap4',
        modal: true,
        footer: true,
        format: 'mm/dd/yyyy hh:MM TT',
        datepicker: {
            disableDates: function ( date ) {
                const currentDate = new Date( from_date ).setHours( 0, 0, 0, 0 );
                return date.setHours( 0, 0, 0, 0 ) >= currentDate ? true : false;
            }
        },
    } );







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

            columns: [ {
                    data: 'DT_RowIndex',
                    name: 'id',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'email',
                    name: 'email'
                },
                {
                    data: 'status',
                    name: 'status'
                },
                {
                    data: 'created_at',
                    name: 'created_at'
                },


                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }

            ]
        } );
    } );

    $( '#list' ).on( 'draw.dt', function () {
        setTimeout( () => {
            $( document ).find( '[data-toggle="tooltip"]' ).tooltip();
        }, 2000 );
    } );

</script>
@endpush
