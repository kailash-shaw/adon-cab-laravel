<div class="fixed-plugin">
    <a class="fixed-plugin-up-button text-dark position-fixed px-3 py-2" id="top">
        {{-- <i class="fa fa-cog py-2"> </i> --}}
        <i class="fas fa-arrow-up"></i>
    </a>
    <div class="card shadow-lg " id="rightMenuScrollbar">
        <div class="card-header pb-0 pt-3 ">

            <div class="float-start col-12">
                <h5 class="mt-3 mb-0">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}


            </div>
            <div class="float-end mt-0" style="    position: relative;
    top: -45px;">
                <button class="btn btn-link text-dark p-0 fixed-plugin-close-button">
                    <i class="fa fa-close"></i>
                </button>

            </div>

            <!-- End Toggle Button -->
        </div>
        <hr class="horizontal dark my-sm-4">

        <div class="card-body pt-15 col-12">

            {{-- <h6>51/1a, Satish Mukherjerr Road Kolkata</h6> --}}
            <nav>
                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                    <button class="nav-link active" id="nav-profile-tab" data-bs-toggle="tab"
                        data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile"
                        aria-selected="false">Profile</button>

                    {{-- <button class="nav-link" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-password"
                        type="button" role="tab" aria-controls="nav-home" aria-selected="true">Password</button> --}}
                </div>
            </nav>
            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-profile" role="tabpanel"
                    aria-labelledby="nav-profile-tab">


                    {{-- <div class="mt-3">
                        <h6 class="text-sm mb-0">Profile</h6>
                    </div> --}}


                    <form role="form" action="" method="post">
                        @csrf
                        <label>First Name</label>
                        <div class="mb-3">
                            <input type="text" name="first_name" class="form-control bg-transparent border-0"
                                placeholder="first_name" aria-label="first_name" aria-describedby="email-addon"
                                value="{{ Auth::user()->first_name }}">

                        </div>

                        <label>Last Name</label>
                        <div class="mb-3">
                            <input type="text" name="last_name" class="form-control bg-transparent border-0"
                                placeholder="last_name" aria-label="last_name" aria-describedby="email-addon"
                                value="{{ Auth::user()->last_name }}">

                        </div>
                        <label>Email</label>
                        <div class="mb-3">
                            <input type="text" name="email" class="form-control bg-transparent border-0"
                                placeholder="email" aria-label="last_name" aria-describedby="email-addon"
                                value="{{ Auth::user()->email }}">

                        </div>
                        <label>Phone</label>
                        <div class="mb-3">
                            <input type="text" name="phone" class="form-control  bg-transparent border-0"
                                placeholder="phone" aria-label="last_name" aria-describedby="email-addon"
                                value="{{ Auth::user()->phone }}">

                        </div>


                        {{-- <div class="text-center">
                            <button type="submit" class="btn bg-gradient-info w-100 mt-4 mb-0">Update
                                Profile</button>
                        </div> --}}
                    </form>

                </div>
                <!---:-Change Password Tab-:--->
                {{-- <div class="tab-pane fade " id="nav-password" role="tabpanel" aria-labelledby="nav-home-tab">

                    <div class="mt-3">
                        <h6 class="text-sm mb-0">Change Password</h6>
                    </div>


                    <form role="form" action="{{ route('adminLogin') }}" method="post">
                @csrf
                <label>New Password</label>
                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Email" aria-label="Email"
                        aria-describedby="email-addon" value="{{ old('password') }}">
                    @error('password')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <label>Confirm Password</label>
                <div class="mb-3">
                    <input type="password" name="cpassword" class="form-control" placeholder="Confirm Password"
                        aria-label="Password" aria-describedby="password-addon">
                </div>
                <div class="text-center">
                    <button type="submit" class="btn bg-gradient-info w-100 mt-4 mb-0">Change
                        Password</button>
                </div>
                </form>

            </div> --}}
            {{-- <div class="tab-pane fade " id="nav-password" role="tabpanel" aria-labelledby="nav-home-tab">

                    <div class="mt-3">
                        <h6 class="text-sm mb-0">Change Password</h6>
                    </div>


                    <form role="form" action="{{ route('adminLogin') }}" method="post">
            @csrf
            <label>New Password</label>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Email" aria-label="Email"
                    aria-describedby="email-addon" value="{{ old('password') }}">
                @error('password')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <label>Confirm Password</label>
            <div class="mb-3">
                <input type="password" name="cpassword" class="form-control" placeholder="Confirm Password"
                    aria-label="Password" aria-describedby="password-addon">
            </div>
            <div class="text-center">
                <button type="submit" class="btn bg-gradient-info w-100 mt-4 mb-0">Change
                    Password</button>
            </div>
            </form>

        </div> --}}

    </div>
</div>




<div class="d-flex">

    {{-- <button class="btn bg-gradient-primary w-100 px-3 mb-2 active" data-class="bg-transparent"
                onclick="sidebarType(this)">Transparent</button>
            <button class="btn bg-gradient-primary w-100 px-3 mb-2 ms-2" data-class="bg-white"
                onclick="sidebarType(this)">White</button> --}}
    <input class="form-check-input mt-1 ms-auto" type="hidden" id="navbarFixed" onclick="navbarFixed(this)">


</div>

</div>
</div>
