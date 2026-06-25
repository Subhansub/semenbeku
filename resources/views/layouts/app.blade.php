<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Pemesanan Semen Beku Unggul dari Balai Besar Inseminasi Buatan (BBIB) Singosari">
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
            min-height:100vh;

            background-image:
                linear-gradient(
                    rgba(12, 163, 69, 0.35),
                    rgba(22, 101, 52, 0.35)
                ),
                url('{{ asset('asset/image/5.jpeg') }}');

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        main{
            position: relative;
            z-index: 2;
        }

    </style>

</head>

<body>
    {{-- NAVBAR --}}
    @include('layouts.navigation')
    {{-- CONTENT --}}
    <main style="padding-top:100px; padding-bottom:60px;">
        <div class="container">
            {{ $slot }}
        </div>
    </main>
    {{-- FOOTER --}}
    @include('layouts.footer')
    <!-- BOOTSTRAP -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>