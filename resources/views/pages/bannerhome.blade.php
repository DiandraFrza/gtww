@extends('layouts.contentLayoutMaster')
{{-- title --}}
@section('title','SIMLAB')

@section('content')
<link rel="stylesheet" type="text/css" href="{{ asset('vendors/css/vendors.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('vendors/css/editors/quill/katex.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('vendors/css/editors/quill/monokai-sublime.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('vendors/css/editors/quill/quill.snow.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('vendors/css/editors/quill/quill.bubble.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('css/plugins/forms/form-quill-editor.css') }}">
<!-- Basic Inputs start -->
<section id="basic-input">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <div class="col-lg-12">
                        @if(isset($banner))
                        <form method="post" action="{{ route('post.ubah.banner') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="editsc" id="editsc">
                            <input type="hidden" name="id" value="{{$banner->id}}">
                            <div class="form-group">
                                <label class="text-bold-600">Gambar Banner</label>
                                <input type="file" class="form-control" name="banner">
                            </div>
                            <div class="form-group">
                                <img src="{{ asset('logo/'.$banner->image) }}" alt="" style="width: 10%;">
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600">Konten Pertama</label>
                                <input type="text" value="{{$banner->first_content}}" class="form-control" name="fc" placeholder="Masukkan konten pertama" required>
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600">Konten Kedua</label>
                                <section class="full-editor">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div id="full-wrapper">
                                                <div id="full-container">
                                                    <div class="editor" id="edit">

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </div>
                            <button type="submit" onclick="editSecondContent()" class="btn btn-primary pull-left">Simpan</button>
                        </form>
                        @else
                        <form method="post" action="{{ route('post.banner') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="sc" id="sc">
                            <div class="form-group">
                                <label class="text-bold-600">Gambar Banner</label>
                                <input type="file" class="form-control" name="banner" required>
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600">Konten Pertama</label>
                                <input type="text" class="form-control" placeholder="Masukkan konten pertama" name="fc" required>
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600">Konten Kedua</label>
                                <section class="full-editor">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div id="full-wrapper">
                                                <div id="full-container">
                                                    <div class="editor" id="editor">

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </div>
                            <button type="submit" onclick="setSecondContent()" class="btn btn-primary pull-left">Simpan</button>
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
<script src="{{ asset('vendors/js/editors/quill/katex.min.js') }}"></script>
<script src="{{ asset('vendors/js/editors/quill/highlight.min.js') }}"></script>
<script src="{{ asset('vendors/js/editors/quill/quill.min.js') }}"></script>
<script src="{{ asset('js/scripts/editors/editor-quill.js') }}"></script>
<script src="{{asset('js/scripts/forms/form-tooltip-valid.js')}}"></script>
<script>
    function ubah(param) {
        var ret = param.replace(/&gt;/g, '>');
        ret = ret.replace(/&lt;/g, '<');
        ret = ret.replace(/&quot;/g, '"');
        ret = ret.replace(/&apos;/g, "'");
        ret = ret.replace(/&amp;/g, '&');
        return ret;
    }

    $(document).ready(function() {
        var sc = '';
        <?php if (isset($banner)) { ?>
            sc = '{{$banner->second_content}}'
        <?php } ?>
        sc = ubah(sc);
        console.log(sc);
        var editor = document.getElementsByClassName('ql-editor')
        editor[0].innerHTML = sc
    });

    function setSecondContent() {
        var edit = document.querySelector('#editor');
        var html = edit.children[0].innerHTML;
        document.getElementById('sc').value = html;
        console.log(html);
    }

    function editSecondContent() {
        var edit = document.querySelector('#edit');
        var html = edit.children[0].innerHTML;
        document.getElementById('editsc').value = html;
        console.log(html);
    }
</script>
@endsection