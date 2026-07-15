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
                    <div class="col-lg-12">
                        @if(isset($data))
                        @foreach($data as $key)
                        <form method="post" action="{{ route('ubahmperusahaan') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" value="{{$key->id}}">
                            <div class="form-group">
                                <label class="text-bold-600">Logo Perusahaan</label>
                                <input type="file" class="form-control" name="logo">
                            </div>
                            <div class="form-group">
                                <img src="{{ asset('logo/'.$key->logo) }}" alt="" style="width: 10%;">
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600">Nama Perusahaan</label>
                                <input type="text" value="{{$key->nama}}" class="form-control" name="nama" placeholder="Masukkan nama perusahaan" required>
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600">Alamat Perusahaan</label>
                                <input type="text" value="{{$key->alamat}}" class="form-control" name="alamat" placeholder="Masukkan alamat perusahaan" required>
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600">Kota</label>
                                <input type="text" class="form-control" value="{{$key->kota}}" name="kota">
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600">Kode Cabang</label>
                                <input type="text" class="form-control" name="kode_cabang" value="{{$key->kode_cabang}}">
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600">No.Telp Perusahaan</label>
                                <input type="number" value="{{$key->telp}}" class="form-control" name="telp" placeholder="Masukkan nomor telepon perusahaan" required>
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600">Email Perusahaan</label>
                                <input type="email" value="{{$key->email}}" class="form-control" name="email" placeholder="Masukkan email perusahaan" required>
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600">Website Perusahaan</label>
                                <input type="text" value="{{$key->website}}" class="form-control" name="website" placeholder="Masukkan alamat website perusahaan" required>
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600">Nama Direktur Perusahaan</label>
                                <input type="text" value="{{$key->direktur}}" class="form-control" name="direktur" placeholder="Masukkan nama direktur perusahaan" required>
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600">Status</label>
                                <input type="text" value="@if($key->status == 0){{'Tidak Aktif'}}@else{{'Aktif'}}@endif" class="form-control" name="status" readonly>
                            </div>
                            <a href="{{ route('hapusmperusahaan', ['id' => $key->id]) }}" class="btn btn-danger ml-1">Nonaktifkan</a>
                            <button type="submit" class="btn btn-primary pull-left">Aktikan</button>
                        </form>
                        @endforeach
                        @else
                        <form method="post" action="{{ route('savemperusahaan') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label class="text-bold-600">Logo Perusahaan</label>
                                <input type="file" class="form-control" name="logo">
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600">Nama Perusahaan</label>
                                <input type="text" class="form-control" name="nama" placeholder="Masukkan nama perusahaan" required>
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600">Alamat Perusahaan</label>
                                <input type="text" class="form-control" name="alamat" placeholder="Masukkan alamat perusahaan" required>
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600">Kota</label>
                                <input type="text" class="form-control" name="kota">
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600">Kode Cabang</label>
                                <input type="text" class="form-control" name="kode_cabang">
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600">No.Telp Perusahaan</label>
                                <input type="number" class="form-control" name="telp" placeholder="Masukkan nomor telepon perusahaan" required>
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600">Email Perusahaan</label>
                                <input type="email" class="form-control" name="email" placeholder="Masukkan email perusahaan" required>
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600">Website Perusahaan</label>
                                <input type="text" class="form-control" name="website" placeholder="Masukkan alamat website perusahaan" required>
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600">Nama Direktur Perusahaan</label>
                                <input type="text" class="form-control" name="direktur" placeholder="Masukkan nama direktur perusahaan" required>
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600">Status</label>
                                <input type="text" class="form-control" name="direktur" placeholder="Masukkan nama direktur perusahaan" readonly>
                            </div>
                            <button type="submit" class="btn btn-primary pull-left">Simpan</button>
                        </form>
                        @endif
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
    $(document).ready(function() {
        $('#tabelperusahaan').DataTable();
    });
</script>
@endsection