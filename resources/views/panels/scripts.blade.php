<!-- BEGIN: Vendor JS-->
<script>
    var assetBaseUrl = "{{ asset('') }}";
</script>
<script src="{{asset('vendors/js/vendors.min.js')}}"></script>
<script src="{{asset('fonts/LivIconsEvo/js/LivIconsEvo.tools.js')}}"></script>
<script src="{{asset('fonts/LivIconsEvo/js/LivIconsEvo.defaults.js')}}"></script>
<script src="{{asset('fonts/LivIconsEvo/js/LivIconsEvo.min.js')}}"></script>
<!-- BEGIN Vendor JS-->

<!-- BEGIN: Page Vendor JS-->
@yield('vendor-scripts')
<!-- END: Page Vendor JS-->

<!-- BEGIN: Theme JS-->
@if($configData['mainLayoutType'] == 'vertical-menu')
<script src="{{asset('js/scripts/configs/vertical-menu-light.js')}}"></script>
@else
<script src="{{asset('js/scripts/configs/horizontal-menu.js')}}"></script>
@endif
<script src="{{ asset('js/jqueryedit.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/jquery351.js') }}" integrity="sha256-VazP97ZCwtekAsvgPBSUwPFKdrwD3unUfSGVYrahUqU=" crossorigin="anonymous"></script>
<script src="{{asset('js/core/app-menu.js')}}"></script>
<script src="{{asset('js/core/app.js')}}"></script>
<script src="{{asset('js/scripts/components.js')}}"></script>
<script src="{{asset('js/scripts/footer.js')}}"></script>
<script src="{{asset('js/scripts/customizer.js')}}"></script>
<script src="{{asset('assets/js/scripts.js')}}"></script>
<script src="{{ asset('app-assets/vendors/js/pickers/pickadate/picker.js') }}"></script>
<script src="{{ asset('app-assets/vendors/js/pickers/pickadate/picker.date.js') }}"></script>
<script src="{{ asset('app-assets/vendors/js/pickers/pickadate/picker.time.js') }}"></script>
<script src="{{ asset('app-assets/vendors/js/pickers/pickadate/legacy.js') }}"></script>
<script src="{{ asset('app-assets/vendors/js/extensions/moment.min.js') }}"></script>
<script src="{{ asset('app-assets/vendors/js/pickers/daterange/daterangepicker.js') }}"></script>
<script src="{{ asset('app-assets/js/scripts/pickers/dateTime/pick-a-datetime.js') }}"></script>
<script src="{{ asset('js/bootstrap-toggle.js') }}"></script>
<!-- END: Theme JS-->
<script src="{{ asset('js/datatable-11025.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/fixedcolumn333.js') }}"></script>
<script src="{{ asset('js/select2.min.js') }}"></script>
<script src="{{ asset('js/bootstrap.min.js') }}" crossorigin="anonymous"></script>
<script src="{{ asset('js/maskmoney.js') }}" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="{{ asset('js/accounting.js') }}" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    $(document).ready(function() {
        $('.js-example-basic-single').select2();
        $('.money').maskMoney({
            'thousands': '.',
            'decimal': ','
        });
    });
</script>
<!-- BEGIN: Page JS-->
@yield('page-scripts')
<!-- END: Page JS-->