<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{asset('/bootstrap/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('/bootstrap/js/bootstrap.bundle.js')}}">
{{--    Может не работать--}}
    <link rel="stylesheet" href="{{asset('/styles/styles.css')}}">
    <title>@yield('title')</title>
</head>
@include('layout.navbar')
<body>
    <div class="container">
        @yield('content')
    </div>
</body>
</html>
