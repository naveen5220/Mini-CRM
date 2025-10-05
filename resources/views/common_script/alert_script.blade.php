@if (Session::has('success'))
    <script>
        Swal.fire({
            position: 'center',
            icon: 'success',
            title: '{{ Session("success") }}',
            showConfirmButton: false,
            timer: 2000,
            color:'black',
            background:'white',
        })
    </script>
@elseif(Session::has('info'))
    <script>
        Swal.fire({
            position: 'center',
            icon: 'info',
            title: '{{ Session("info") }}',
            showConfirmButton: false,
            timer: 2000,
            color:'black',
            background:'white',
        })
    </script>
@elseif(Session::has('warning'))
    <script>
        Swal.fire({
            position: 'center',
            icon: 'warning',
            title: '{{ Session("warning") }}',
            showConfirmButton: false,
            timer: 2000,
            color:'black',
            background:'white',
        })
    </script>
@endif
<script>
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            toastr.error("{{ $error }}");
        @endforeach
    @endif

    @if (session('warning'))
        toastr.warning("{{ session('warning') }}");
    @endif


    @if (session('error'))
        toastr.error("{{ session('error') }}");
        // toastr.error("{{ session('error') }}", "Failed", {positionClass: "toast-top-right",containerId: "toast-top-right",showMethod: "slideDown",hideMethod: "slideUp",progressBar: !0});
    @endif

</script>

