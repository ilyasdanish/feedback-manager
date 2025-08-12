<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>ENTTEC - @yield('title')</title>

    <link rel="icon" href="https://test.enttec.ae/wp-content/uploads/2018/06/cropped-cropped-ENTTEC-Logo-192x192.png" sizes="192x192" />
    <link rel="apple-touch-icon" href="https://test.enttec.ae/wp-content/uploads/2018/06/cropped-cropped-ENTTEC-Logo-180x180.png" />
    <meta name="msapplication-TileImage" content="https://test.enttec.ae/wp-content/uploads/2018/06/cropped-cropped-ENTTEC-Logo-270x270.png" />

    <link rel="stylesheet" href="{{ URL::asset('css/jquery.dataTables.css') }}" />
    <link rel="stylesheet" href="{{ URL::asset('css/style.css') }}" />

    <script src="{{ URL::asset('js/jquery-3.7.1.min.js')}}"></script>
    <script src="{{ URL::asset('js/jquery.dataTables.js')}}"></script>
</head>
<body>
@section('sidebar')
    <div class="sidebar">
{{--        <?php if(env('LIVE_MODE')):?>--}}
{{--        <a href="{{route('products')}}" class="btn btn-blue">Products</a>--}}
{{--        <a href="{{route('file.manager')}}" class="btn btn-green">Files Manager</a>--}}
{{--        <a href="{{route('label.manager')}}" class="btn btn-black">Label Manager</a>--}}
{{--        <?php endif;?>--}}
{{--        <?php if(!env('LIVE_MODE')):?>--}}
{{--        <a href="{{route('serial.manager')}}" class="btn btn-red">Print Serials</a>--}}
{{--        <a href="{{route('packing.manager')}}" class="btn btn-green">Packing Products</a>--}}
{{--        <a href="{{route('packing.manager.boxer')}}" class="btn btn-blue">Packing Cases</a>--}}
{{--        <a href="{{route('configuration.manager')}}" class="btn btn-gray">Configuration</a>--}}
{{--        <?php endif;?>--}}
    </div>
@show

<div class="container">
    @if ($errors->any())
        <div class="alert alert-danger">
            <span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
        @if(Session::get('success'))
            <div class="alert alert-success">
                <span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>
                {{session::get('success')}}
            </div>
        @endif
        @if(Session::get('error'))
            <div class="alert alert-danger">
                <span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>
                {{session::get('error')}}
            </div>
        @endif
    @yield('content')
</div>
</body>
</html>
