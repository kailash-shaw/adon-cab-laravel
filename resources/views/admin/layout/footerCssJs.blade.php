 <script src="{{ asset('admin') }}/assets/js/core/popper.min.js"></script>
 <script src="{{ asset('admin') }}/assets/js/core/bootstrap.min.js"></script>
 <script src="{{ asset('admin') }}/assets/js/plugins/perfect-scrollbar.min.js"></script>
 <script src="{{ asset('admin') }}/assets/js/plugins/smooth-scrollbar.min.js"></script>

 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>


 <script>
     var win = navigator.platform.indexOf( 'Win' ) > -1;
     if ( win && document.querySelector( '#sidenav-scrollbar' ) ) {
         var options = {
             damping: '0.5'
         }
         Scrollbar.init( document.querySelector( '#sidenav-scrollbar' ), options );
     }
     var win = navigator.platform.indexOf( 'Win' ) > -1;
     if ( win && document.querySelector( '#rightMenuScrollbar' ) ) {
         var options = {
             damping: '0.5'
         }
         Scrollbar.init( document.querySelector( '#rightMenuScrollbar' ), options );
     }
     var win = navigator.platform.indexOf( 'Win' ) > -1;
     if ( document.querySelector( '#list1' ) ) {
         var options = {
             damping: '0.5'
         }
         Scrollbar.init( document.querySelector( '#list1' ), options );
     }

 </script>
 <!-- Github buttons -->
 <script async defer src="https://buttons.github.io/buttons.js"></script>
 <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
 <script src="{{ asset('admin') }}/assets/js/soft-ui-dashboard.min.js?v=1.0.3"></script>
