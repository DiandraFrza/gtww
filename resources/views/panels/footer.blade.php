<footer class="footer footer-light @if(isset($configData['footerType'])){{$configData['footerClass']}}@endif">
  @if(Session::has('perusahaan'))
  <p class="clearfix mb-0">
    <span class="float-left d-inline-block">
      <script>
        document.write(new Date().getFullYear())
      </script> &copy; {{Session::get('perusahaan')->nama}}
    </span>
    <span class="float-right d-sm-inline-block d-none">Crafted with
      <i class="bx bxs-heart pink mx-50 font-small-3"></i>by
      <a class="text-uppercase" href="ideplex.com" target="_blank">ideplex</a>
    </span>
  </p>
  @endif
  @if($configData['isScrollTop'] === true)
  <button class="btn btn-primary btn-icon scroll-top" type="button" style="display: inline-block;">
    <i class="bx bx-up-arrow-alt"></i>
  </button>
  @endif
</footer>