@extends('layouts.contentLayoutMaster')
{{-- title --}}
@section('title','SIMLAB')

@section('content')
<!-- Basic Inputs start -->
<section id="basic-input">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                @if(isset($banner))
                <div class="card-header justify-content-center">
                    <img src="{{ asset('logo/'.$banner->image) }}" alt="" style="width: 890px; height:215px">
                </div>
                <div class="card-body justify-content-center">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <h3>Welcome Back, <span style="text-transform: capitalize;">{{ Auth::user()->nama }}</span> !</h3>
                            <h6>{{ $banner->first_content }}</h6>
                        </div>
                        <div class="col-md-12" style="margin-top: 20px;">
                            <div id="second"></div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
<!-- Tooltip validations end -->
@endsection

{{-- page scripts --}}
@section('page-scripts')
<script src="{{asset('js/scripts/forms/form-tooltip-valid.js')}}"></script>
<script>
    $(document).ready(function() {
        <?php if (isset($banner)) { ?>
            var sc = '<?php echo $banner->second_content ?>';

            $('#second').html(sc);
        <?php } ?>
    });
</script>
@endsection