@extends('admin.layout.index')
@section('page_title')
Campaign Management
@endsection

@section('inline_css_cdn')
<link rel="stylesheet" href="//cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
{{-- <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap5.min.css"> --}}
@endsection

@push('inline_css')
@endpush

@section('inline_js_cdn')

<script src="//cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap5.min.js"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@endsection

@section('heading')
<h6 class="font-weight-bolder mb-0">Campaign Management</h6>
@endsection

@section('breadcrumb')
<div class="container mt-3 ">
    <div class="row">

        <div class="col-10">
            <nav aria-label="breadcrumb">

                <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark"
                            href="{{ url('admin') }}">Home</a>
                    </li>
                    <li class="breadcrumb-item text-sm text-dark active"><a class="opacity-5 text-dark"
                            href="{{ route('campaign.index') }}">Campaign</a></li>
                    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">list</li>
                </ol>
            </nav>
        </div>


        <div class="col-1">
            <a href="{{ route('campaign.create') }}" rel="noopener noreferrer" class="btn btn-outline-info"
                data-toggle="tooltip" data-placement="top" title="Create New">Add</a>
        </div>
    </div>
</div>
@endsection


@section('content')



<div class="row">
    <div class="col-12">


        <div class="card mb-4">
            <div class="card-header pb-0">
                {{-- <div class="row"> --}}

                <div class="col-11">
                    <h6>Total User</h6>
                </div>




                {{-- </div> --}}



            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class=" container" id="list1">

                    <div class="p-0">



                        <table class=" table table-bordered table-light table-hover mb-0" id="list">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                        Sl</th>
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7 ps-2">
                                        Campaign Name</th>
                                    <th
                                        class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                        Assign Date</th>
                                    <th
                                        class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                        End Date </th>
                                    <th
                                        class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                        Assigned to</th>
                                    <th
                                        class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                        Status</th>
                                    <th
                                        class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                        Rate</th>

                                    <th
                                        class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                        Action</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection
@push('inline_js')
<script type="text/javascript">
    $( function () {
        $( '#list' ).DataTable( {
            processing: true,
            serverSide: true,
            language: {
                paginate: {
                    next: '<i class="fa fa-angle-double-right">',
                    previous: '<i class="fa fa-angle-double-left">'
                }
            },
            ajax: {
                url: '{{route("campaign.index")}}',
                method: 'get',
                headers: {
                    'X-CSRF-TOKEN': $( 'meta[name="csrf-token"]' ).attr( 'content' )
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
                    data: 'start_date',
                    name: 'start_date'
                },
                {
                    data: 'end_date',
                    name: 'end_date'
                },
                {
                    data: 'user_count',
                    name: 'user_count'
                },
                {
                    data: 'status',
                    name: 'status'
                },
                {
                    data: 'rate',
                    name: 'rate'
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


    function refreshDataTable() {
        $( '#list' ).DataTable().ajax.reload();
    }

    function deleteFromList( id ) {

        const delete_url = $( id ).data( 'href' );
        const swalWithBootstrapButtons = Swal.mixin( {
            customClass: {
                confirmButton: 'btn btn-primary m-r-5',
                cancelButton: 'btn btn-info'
            },
            buttonsStyling: true
        } );

        swalWithBootstrapButtons.fire( {
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            type: 'warning',
            showCancelButton: true,
            allowOutsideClick: false,
            allowEscapeKey: false,
            confirmButtonText: '<i class="fa fa-lg fa-trash"></i> Yes, delete it!',
            cancelButtonText: '<i class="fa fa-lg  fa-arrow-alt-circle-left"></i> No, cancel!',
            reverseButtons: true,
            background: '#fff ',
            backdrop: `rgb(240 242 255 / 70%)`,
            confirmButtonColor: '#2a41e8',
            cancelButtonColor: '#17a2b8',
        } ).then( ( result ) => {
            if ( result.value ) {
                const csrf_token = $( 'meta[name="csrf-token"]' ).attr( 'content' );
                $.ajax( {
                    type: 'DELETE',
                    url: delete_url,
                    cache: false,
                    headers: {
                        'X-CSRF-TOKEN': $( 'meta[name="csrf-token"]' ).attr( 'content' )
                    },
                    success: ( data ) => {
                        console.log( data );
                        if ( data.status == 1 ) {
                            swalWithBootstrapButtons.fire(
                                'Deleted!',
                                `You've successfully deleted the user.`,
                                'success'
                            )
                            refreshDataTable()
                        } else {
                            swalWithBootstrapButtons.fire(
                                data.title,
                                data.message,
                                data.type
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
