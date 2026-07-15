@extends('layouts.fullLayoutMaster')
{{-- page title --}}
@if(Session::has('perusahaan'))
@section('title', Session::get('perusahaan')->nama)
@endif
{{-- page scripts --}}
@section('page-styles')
<link rel="stylesheet" type="text/css" href="{{asset('css/pages/authentication.css')}}">
@endsection

@section('content')
<!-- login page start -->
<section id="auth-login" class="row flexbox-container">
  <div class="col-xl-8 col-11">
    <div class="card bg-authentication mb-0">
      <div class="row m-0">
        <!-- left section-login -->
        <div class="col-md-6 col-12 px-0">
          <div class="card disable-rounded-right mb-0 p-2 h-100 d-flex justify-content-center">
            <div class="card-header pb-1 justify-content-center">
              <div class="card-title">
                <h4 class="text-center mb-2">SELAMAT DATANG DI IDELAB</h4>
                @if(Session::has('perusahaan'))
                <center>
                  <img src="{{ asset('logo/'.Session::get('perusahaan')->logo) }}" alt="" style="width: 100px;">
                </center>
                @endif
              </div>
            </div>
            <div class="card-body">
              <div class="d-flex flex-md-row flex-column justify-content-around">
              </div>
              <div class="divider">
                <div class="divider-text text-uppercase text-muted"><small>Sign in to start your session</small>
                </div>
              </div>
              <form action="{{ route('dologin') }}" method="post">
                @csrf
                <div class="form-group mb-50">
                  <label class="text-bold-600" for="exampleInputEmail1">Username</label>
                  <input type="text" class="form-control" name="uname" id="exampleInputEmail1" placeholder="Masukkan username">
                  @error('uname')
                  <p style="color:red; font-weight: bold;">{{ $message }}</p>
                  @enderror
                </div>
                <div class="form-group">
                  <label class="text-bold-600" for="exampleInputPassword1">Password</label>
                  <input type="password" class="form-control" name="pass" id="exampleInputPassword1" placeholder="Password">
                  @error('pass')
                  <p style="color:red; font-weight: bold;">{{ $message }}</p>
                  @enderror
                </div>
                <div class="form-group d-flex flex-md-row flex-column justify-content-between align-items-center">
                  <button type="submit" class="btn btn-primary glow w-100 position-relative">
                    Login
                    <i id="icon-arrow" class="bx bx-right-arrow-alt"></i>
                  </button>
                </div>
              </form>
              <hr>
              <div class="text-center">
                <small class="mr-25">Crafted With <i class="bx bxs-heart" style="font-size: 12px;"></i> by</small>
                <a href="ideplex.com"><small>ideplex</small></a>
              </div>
            </div>
          </div>
        </div>
        <!-- right section image -->
        <div class="col-md-6 d-md-block d-none text-center align-self-center p-3">
          <img class="img-fluid" src="{{asset('images/pages/login.png')}}" alt="branding logo">
        </div>
      </div>
    </div>
  </div>
</section>
<!-- login page ends -->

@endsection