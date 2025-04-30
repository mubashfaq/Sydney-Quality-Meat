<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Toastr CSS (Fixed Link) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <style>
        .toast-success {
            background-color: #51A351 !important;
            color: white !important;
        }

        .toast-error {
            background-color: #BD362F !important;
            color: white !important;
        }

        .toast-info {
            background-color: #2F96B4 !important;
            color: white !important;
        }

        .toast-warning {
            background-color: #F89406 !important;
            color: white !important;
        }

        /* Change toast header background to match the toast type */
        .toast-header.toast-success {
            background-color: #51A351 !important;
            color: white !important;
        }

        .toast-header.toast-error {
            background-color: #BD362F !important;
            color: white !important;
        }

        .toast-header.toast-info {
            background-color: #2F96B4 !important;
            color: white !important;
        }

        .toast-header.toast-warning {
            background-color: #F89406 !important;
            color: white !important;
        }

        .btn-close-white {
            filter: invert(1);
        }
    </style>
</head>

<body>

    @yield('contents')


    <!-- Bootstrap Toast Container -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        @if (Session::has('success') || Session::has('error') || Session::has('info') || Session::has('warning'))
            @php
                $toastType = Session::has('success')
                    ? 'success'
                    : (Session::has('error')
                        ? 'error'
                        : (Session::has('info')
                            ? 'info'
                            : 'warning'));
                $toastMessage = Session::get($toastType);
            @endphp

            <div id="liveToast" class="toast show toast-{{ $toastType }}" role="alert" aria-live="assertive"
                aria-atomic="true">
                <div class="toast-header toast-{{ $toastType }}">
                    <strong class="me-auto text-white">
                        @if ($toastType === 'success')
                            Success
                        @endif
                        @if ($toastType === 'error')
                            Error
                        @endif
                        @if ($toastType === 'info')
                            Info
                        @endif
                        @if ($toastType === 'warning')
                            Warning
                        @endif
                    </strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"
                        aria-label="Close"></button>
                </div>
                <div class="toast-body text-white">
                    {{ $toastMessage }}
                </div>
            </div>
        @endif
    </div>

    <!-- Bootstrap Script to Show Toast -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var toastEl = document.getElementById("liveToast");
            if (toastEl) {
                var toast = new bootstrap.Toast(toastEl);
                toast.show();
            }
        });
    </script>


    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

</body>

</html>
