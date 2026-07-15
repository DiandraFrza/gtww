@extends('layouts.fullLayoutMaster')
{{-- page title --}}
@section('title','Register Page')
{{-- page scripts --}}
@section('page-styles')
<link rel="stylesheet" type="text/css" href="{{asset('css/pages/authentication.css')}}">
@endsection

@section('content')
<!-- register section starts -->
<section class="row flexbox-container">
  <div class="col-xl-8 col-10">
    <div class="card bg-authentication mb-0">
      <div class="row m-0">
        <!-- register section left -->
        <div class="col-md-6 col-12 px-0">
          <div class="card disable-rounded-right mb-0 p-2 h-100 d-flex justify-content-center">
            <div class="card-header pb-1">
              <div class="card-title">
                <h4 class="text-center mb-2">Sign Up</h4>
              </div>
            </div>
            <div class="text-center">
              <p> <small> Please enter your details to sign up and be part of our great community</small>
              </p>
            </div>
            <div class="card-body">
              <form action="{{ route('doregis')}}" method="post">
                @csrf
                <div class="form-group mb-50">
                  <label class="text-bold-600" for="exampleInputUsername1">Nama</label>
                  <input type="text" name="nama" class="form-control" id="exampleInputUsername1" placeholder="Masukkan nama">
                  @error('uname')
                  <p style="color:red; font-weight: bold;">{{ $message }}</p>
                  @enderror
                </div>
                <div class="form-group mb-50">
                  <label class="text-bold-600" for="exampleInputUsername1">username</label>
                  <input type="text" name="uname" class="form-control" id="exampleInputUsername1" placeholder="Masukkan username">
                  @error('uname')
                  <p style="color:red; font-weight: bold;">{{ $message }}</p>
                  @enderror
                </div>
                <div class="form-group mb-2">
                  <label class="text-bold-600" for="exampleInputPassword1">Password</label>
                  <input type="password" name="pass" class="form-control" id="exampleInputPassword1" placeholder="Masukkan password">
                  @error('pass')
                  <p style="color:red; font-weight: bold;">{{ $message }}</p>
                  @enderror
                </div>
                <button type="submit" class="btn btn-primary glow position-relative w-100">
                  SIGN UP
                  <i id="icon-arrow" class="bx bx-right-arrow-alt"></i>
                </button>
              </form>
              <hr>
              <div class="text-center">
                <small class="mr-25">Already have an account?</small>
                <a href="{{ route('loginpage')}}"><small>Sign in</small> </a>
              </div>
            </div>
          </div>
        </div>
        <!-- image section right -->
        <div class="col-md-6 d-md-block d-none text-center align-self-center p-3">
          <img class="img-fluid" src="{{asset('images/pages/register.png')}}" alt="branding logo">
        </div>
      </div>
    </div>
  </div>
</section>
<!-- register section endss -->
@endsection
