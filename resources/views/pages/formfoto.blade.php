@extends('layouts.contentLayoutMaster')
{{-- title --}}
@section('title','SIMLAB')

@section('content')
<!-- Basic Inputs start -->
<section id="basic-input">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Form Foto Pasien</h4>
                    <form action="{{ route('save.foto.pasien') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" value="{{$pasien->id}}">
                        <input type="hidden" id="file" name="foto">
                        <input type="submit" class="btn btn-primary" value="Simpan">
                    </form>
                </div>
                <div class="card-header">
                    <button class="btn btn-success" onclick="take_snapshot()"><i class="fa fa-camera"></i> Take Snapshot</button>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul style="list-style-type: none;" class="pt-1">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <div class="row">
                        <div class="col-lg-6 text-center" style="justify-content: center; align-items: center; display: flex; flex-direction: column;">
                            <h4 class="card-title">Camera</h4>
                            <div id="my_camera"></div>
                        </div>
                        <div class="col-lg-6 text-center">
                            <h4 class="card-title">Output</h4>
                            <div id="my_result">
                                @if($pasien->foto != null)
                                <img src="{{ asset('fotopasien/'.$pasien->foto) }}" alt="">
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Tooltip validations end -->
@endsection

{{-- page scripts --}}
@section('page-scripts')
<script src="{{ asset('js/webcam.js') }}"></script>
<script src="{{asset('js/scripts/forms/form-tooltip-valid.js')}}"></script>
<script language="JavaScript">
    Webcam.set({
        width: 354,
        height: 472,
        dest_width: 354,
        dest_height: 472,
        image_format: 'jpeg',
        jpeg_quality: 90,
        force_flash: false,
    });
    Webcam.attach('#my_camera');

    function take_snapshot() {
        Webcam.snap(function(data_uri) {
            var raw_image_data = data_uri.replace(/^data\:image\/\w+\;base64\,/, '');

            document.getElementById('file').value = raw_image_data;
            document.getElementById('my_result').innerHTML = '<img src="' + data_uri + '"/>';
        });
    }
</script>
@endsection