<div class="footer">

    <div class="copyright">
        <p>Copyright © Designed &amp; Developed by <a href="https://dexignzone.com/" target="_blank"> TeamUraan
                Development</a> 2025</p>
    </div>
</div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<!-- Global JS -->
<script src="{{ asset('public/assets/vendor/global/global.min.js') }}"></script>

<!-- Nice Select -->
<script src="{{ asset('public/assets/vendor/jquery-nice-select/js/jquery.nice-select.min.js') }}"></script>

<!-- Datatables -->
<script src="{{ asset('public/assets/vendor/datatables/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('public/assets/js/plugins-init/datatables.init.js') }}"></script>
<script src="{{asset('public/assets/vendor/select2/js/select2.full.min.js')}}"></script>
<script src="{{asset('public/assets/js/plugins-init/select2-init.js')}}"></script>

<!-- Custom Scripts -->
<script src="{{ asset('public/assets/js/custom.min.js') }}"></script>
<script src="{{ asset('public/assets/js/deznav-init.js') }}"></script>

@include('layouts.partials.thermal_print')
@include('layouts.partials.printer_settings')

</body>

</html>
