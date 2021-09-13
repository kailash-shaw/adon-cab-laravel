<!DOCTYPE html>
<html lang="en">

<head>
    <title>
        @yield('page_title') - {{ env('APP_NAME') }}
    </title>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    @include('admin.layout.headerCssJs')


    @yield('inline_css_cdn')

    @stack('inline_css')


</head>

<body class="g-sidenav-show  bg-gray-100">
    <!--:-left menu-:-->
    @include('admin.layout.leftMenu')

    <main class="main-content position-relative max-height-vh-100 h-100 mt-1 border-radius-lg ">

        <!--: navbar :-->
        @include('admin.layout.navbar')
        @yield('breadcrumb')
        <div class="container-fluid py-4">


            <!--:- content -:--->
            @yield('content')
            <!--:- footer -:--->
            @include('admin.layout.footer')
        </div>
    </main>


    <!--:- toast -:--->
    @include('admin.layout.toast')

    <!--:- right menu -:---->
    @include('admin.layout.rightMenu')

    <!--   Core JS Files   -->
    @include('admin.layout.footerCssJs')


    @yield('inline_js_cdn')
    {{-- @yield('inline_js') --}}

    @stack('inline_js')

    @if (Session::has('msg'))
    <script>
        var toastElList = [].slice.call( document.querySelectorAll( '.toast' ) )
        var toastList = toastElList.map( function ( toastEl ) {
            return new bootstrap.Toast( toastEl ) // No need for options; use the default options
        } );
        toastList.forEach( toast => toast.show() ); // This show them

    </script>
    @endif


    <script>
        $( document ).ready( function () {

            $( '#top' ).click( function () {
                $( 'html, body' ).animate( {
                    scrollTop: 0
                }, 'slow' );
                return false;
            } );


            setTimeout( () => {
                $( document ).find( '[data-toggle="tooltip"]' ).tooltip();
            }, 2000 );

        } );

    </script>
</body>

</html>
