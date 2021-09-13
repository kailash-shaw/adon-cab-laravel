 @if ( Session::has('msg'))
 <div class="position-fixed top-0 end-0 p-3" style="z-index: 1700">
     <div class="toast align-items-center text-white bg-{{ Session::has('color')?Session::get('color'):'' }} border-0"
         role="alert" aria-live="assertive" aria-atomic="true" data-bs-animation="true" data-bs-delay="3000">
         <div class="toast-body">
             {{ Session::has('msg')?Session::get('msg'):'' }}
             {{-- <div class="mt-2 pt-2 border-top">
                 <button type="button" class="btn btn-primary btn-sm">Take action</button>
                 <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="toast">Close</button>
             </div> --}}
         </div>
     </div>
 </div>

 @endif
