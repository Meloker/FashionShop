<?php use Illuminate\Support\Facades\Auth; ?>

<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title-block')</title>
    <link href="../../../public/bootstrap-5.2.3-dist/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" type="text/css" href="../../../public/css/app.css">
</head>
<body>
    @include('inc.header')
    <div class="content-container">
        @yield('sidebar')
        @yield('content-block')
    </div>
    @include('inc.footer')
    <script src="../../../public/bootstrap-5.2.3-dist/js/popper.min.js"></script>
    <script src="../../../public/bootstrap-5.2.3-dist/js/jquery.min.js"></script>
    <script src="../../../public/bootstrap-5.2.3-dist/js/jquery.maskedinput.min.js"></script>
    <script src="../../../public/bootstrap-5.2.3-dist/js/imask.js"></script>
    <script src="../../../public/bootstrap-5.2.3-dist/js/bootstrap.min.js"></script>
</body>
</html>
