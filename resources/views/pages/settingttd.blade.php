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
                    <div class="float-left">
                        <h4 class="card-title">Setting TTD</h4>
                    </div>
                </div>
                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul style="list-style-type: none;" class="pt-1">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                <div class="card-body">
                    <div class="row">
                        @if(Session::has('sukses'))
                        <div class="col-lg-12">
                            <div class="alert alert-success text-center">
                                {{Session::get('sukses')}}
                            </div>
                        </div>
                        @endif
                        @if(Session::has('gagal'))
                        <div class="col-lg-12">
                            <div class="alert alert-danger text-center">
                                {{Session::get('gagal')}}
                            </div>
                        </div>
                        @endif
                        <form class="col-lg-12" method="post" enctype="multipart/form-data" action="{{ route('post.dokterpj') }}">
                            @csrf
                            <input type="hidden" value="<?php if ($pj) {
                                                            echo $pj->id;
                                                        } ?>" name="id">
                            <input type="hidden" value="<?php if ($pj) {
                                                            echo $pj->id_karyawan;
                                                        } ?>" name="idkaryawan" id="idkaryawan">
                            <div class="form-group">
                                <label for="">
                                    Dokter Penanggung Jawab
                                </label>
                                <select name="dokter" id="dokter" class="form-control" onchange="setJS(this.value)" required>
                                    <option value="">--Select Here--</option>
                                    @foreach($karyawan as $k)
                                    <option <?php if ($pj && $pj->id_karyawan == $k->id) {
                                                echo 'selected';
                                            } ?> value="{{$k->id}}">{{$k->nama}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Jabatan</label>
                                <input value="<?php if ($pj) {
                                                    echo $pj->jabatan;
                                                } ?>" type="text" id="jabatan" name="jabatan" class="form-control" readonly>
                            </div>
                            <div class="form-group">
                                <label for="">SIP</label>
                                <input value="<?php if ($pj) {
                                                    echo $pj->sip;
                                                } ?>" type="text" id="sip" name="sip" class="form-control" readonly>
                            </div>
                            <div class="form-group">
                                <label for="">Gambar TTD</label>
                                <input type="file" name="files_ttd" class="form-control">
                            </div>
                            <h5>TTD : <a target="_blank" href="http://cayalab.co.id/ttdpj/{{$pj->ttd}}">{{ $pj->ttd }}</a></h5>
                            <div class="form-group">
                                <input type="submit" class="btn btn-success" value="Simpan">
                            </div>
                        </form>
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
<script src="{{asset('js/scripts/forms/form-tooltip-valid.js')}}"></script>
<script>
    var karyawan = [];

    function setJS(param) {
        for (let i = 0; i < karyawan.length; i++) {
            if (param == karyawan[i].id) {
                $('#idkaryawan').val(karyawan[i].id);
                $('#jabatan').val(karyawan[i].jabatan);
                $('#sip').val(karyawan[i].sip);
                break;
            }
        }
    }

    $(document).ready(function() {
        karyawan = <?php echo json_encode($karyawan) ?>;
        $('#dokter').select2();
    });
</script>
@endsection