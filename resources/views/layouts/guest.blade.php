<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BBIB Singosari</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- ICON -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- CUSTOM -->
    <link rel= "stylesheet" href= "{{ asset('asset/css/style.css') }}">
    <!-- VITE -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
    body{
        min-height: 100vh;
        background-image:
            linear-gradient(
                rgba(9, 233, 95, 0.35),
                rgba(5, 56, 25, 0.35)
            ),
            url('{{ asset('asset/image/5.jpeg') }}');

        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
    }

    /* biar card tetap jelas dan tidak ketutup background */
    .card{
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(2px);
    }
</style>
    
</head>

<body class="bg-light">
    @include('layouts.navigation')
    <section class="py-5">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div class="card border-0 shadow-lg rounded-4">
                        <div class="card-body p-4">
                            <div class="text-center mb-4">
                                <img src="{{ asset('asset/image/1.webp') }}" width="80" class="mb-3">
                                <h3 class="fw-bold">
                                    BBIB Singosari
                                </h3>
                                <p class="text-muted">
                                    Sistem Pemesanan Semen Beku
                                </p>
                            </div>
                            {{ $slot }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    @include('layouts.footer')

    <!-- BOOTSTRAP -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>