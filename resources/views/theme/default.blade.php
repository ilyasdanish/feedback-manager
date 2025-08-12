<!DOCTYPE html>
<html class="loader">

{{--<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">--}}

<head>

    <meta charset="utf-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="robots" content="noindex, nofollow" />

    <meta name="description" content="">

    <meta name="author" content="Ilyas Yaqoob">

    <link rel="icon" href="https://www.enttec.com/wp-content/uploads/2018/07/cropped-cropped-ENTTEC-Logo-32x32.png" sizes="32x32">
    <link rel="icon" href="https://www.enttec.com/wp-content/uploads/2018/07/cropped-cropped-ENTTEC-Logo-192x192.png" sizes="192x192">
    <link rel="apple-touch-icon" href="https://www.enttec.com/wp-content/uploads/2018/07/cropped-cropped-ENTTEC-Logo-180x180.png">
    <meta name="msapplication-TileImage" content="https://www.enttec.com/wp-content/uploads/2018/07/cropped-cropped-ENTTEC-Logo-270x270.png">
    <title>ENTTEC - Feedback - @yield('title')</title>

    <!-- Bootstrap Core CSS -->
    <link rel="stylesheet" href="{{ URL::asset('css/jquery.dataTables.css') }}" />
    <link href="{!! asset('theme/vendor/bootstrap-4.1/bootstrap.min.css') !!}" rel="stylesheet">
{{--    <link href="{!! asset('theme/vendor/animsition/animsition.min.css') !!}" rel="stylesheet">--}}
    <link href="{!! asset('theme/vendor/bootstrap-progressbar/bootstrap-progressbar-3.3.4.min.css') !!}" rel="stylesheet">
    <link href="{!! asset('theme/vendor/wow/animate.css') !!}" rel="stylesheet">
    <link href="{!! asset('theme/vendor/select2/select2.min.css') !!}" rel="stylesheet">

    <!-- FullCalendar -->
    <link href="{!! asset('theme/vendor/fullcalendar-3.10.0/fullcalendar.css') !!}" rel='stylesheet'/>


    <link href="{!! asset('theme/vendor/perfect-scrollbar/perfect-scrollbar.css') !!}" rel="stylesheet">

    <!-- MetisMenu CSS -->

    <link href="{!! asset('theme/vendor/css-hamburgers/hamburgers.min.css') !!}" rel="stylesheet">

    <!-- Include Tribute.js CSS -->
    <link href="https://cdn.jsdelivr.net/npm/tributejs@5.1.3/dist/tribute.css" rel="stylesheet">

    <!-- Custom CSS -->

    <link href="{!! asset('css/theme.css') !!}" rel="stylesheet">

    <!-- Custom Fonts -->

    <link href="{!! asset('css/font-face.css') !!}" rel="stylesheet" type="text/css">
    <link href="{!! asset('theme/vendor/font-awesome-4.7/css/font-awesome.min.css') !!}" rel="stylesheet" type="text/css">
    <link href="{!! asset('theme/vendor/font-awesome-5/css/fontawesome-all.min.css') !!}" rel="stylesheet" type="text/css">
    <link href="{!! asset('theme/vendor/font-awesome-6.5/css/all.min.css') !!}" rel="stylesheet" type="text/css">
    <link href="{!! asset('theme/vendor/mdi-font/css/material-design-iconic-font.min.css') !!}" rel="stylesheet" type="text/css">


    <!-- jQuery -->
    <script src="{{ URL::asset('js/jquery-3.7.1.min.js')}}"></script>
    <script src="{{ URL::asset('js/jquery.dataTables.js')}}"></script>
    <script type="text/javascript" src="{!! asset('js/dataTables.checkboxes.js') !!}"></script>

    <!-- Include Tribute.js JS -->
    <script src="https://cdn.jsdelivr.net/npm/tributejs@5.1.3/dist/tribute.js"></script>

    <!-- jHtmlArea Compontent -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/crpietschmann/jHtmlArea@v1.0.1/dist/css/jHtmlArea.css">
    <script src="https://cdn.jsdelivr.net/gh/crpietschmann/jHtmlArea@1.0.1/dist/js/jHtmlArea.min.js"></script>


</head>

<body >
<div class="loader-container">
    <div class="loader">
        <div class="line"></div>
        <div class="line d1"></div>
        <div class="line d2"></div>
        <div class="line d3"></div>
        <div class="line d4"></div>
        <div class="line d5"></div>
        <br>
        <div class="caption">
            <p style='display:inline-block;'>Loading</p>
            <div class="dot">.</div>
            <div class="dot">.</div>
            <div class="dot">.</div>

        </div>
    </div>
</div>
<div class="page-wrapper">
        @include('theme.header')

    <div class="page-container">
        @include('theme.desktopHeader')
        <div class="main-content">
            <div class="section__content section__content--p30">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            @if ($errors->any())
                                <div class="sufee-alert alert with-close alert-danger alert-dismissible fade show">
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                        @foreach ($errors->all() as $error)
                                            <p>{{ $error }}</p>
                                        @endforeach

                                </div>
                            @endif
                            @if(Session::get('success'))
                                <div class="sufee-alert alert with-close alert-success alert-dismissible fade show">
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    {{session::get('success')}}
                                </div>
                            @endif
                            @if(Session::get('error'))
                                <div class="sufee-alert alert with-close alert-danger alert-dismissible fade show">
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    {{session::get('error')}}
                                </div>
                            @endif
                            @yield('content')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- /#page-wrapper -->

</div>

<!-- /#wrapper -->



<!-- Datatable JavaScript -->
{{--<script src="{!! asset('js/jquery.dataTables.js') !!}"></script>--}}
<!-- Bootstrap Core JavaScript -->

<script src="{!! asset('theme/vendor/bootstrap-4.1/popper.min.js') !!}"></script>
<script src="{!! asset('theme/vendor/bootstrap-4.1/bootstrap.min.js') !!}"></script>

<!-- Vendor JS       -->
<script src="{!! asset('theme/vendor/slick/slick.min.js') !!}"></script>
<script src="{!! asset('theme/vendor/wow/wow.min.js') !!}"></script>
<script src="{!! asset('theme/vendor/animsition/animsition.min.js') !!}"></script>
<script src="{!! asset('theme/vendor/bootstrap-progressbar/bootstrap-progressbar.min.js') !!}"></script>
<script src="{!! asset('theme/vendor/counter-up/jquery.waypoints.min.js') !!}"></script>
<script src="{!! asset('theme/vendor/circle-progress/circle-progress.min.js') !!}"></script>
<script src="{!! asset('theme/vendor/perfect-scrollbar/perfect-scrollbar.js') !!}"></script>
<script src="{!! asset('theme/vendor/chartjs/Chart.bundle.min.js') !!}"></script>
<script src="{!! asset('theme/vendor/select2/select2.min.js') !!}"></script>

<!-- full calendar requires moment along jquery which is included above -->
<script src="{!! asset('theme/vendor/fullcalendar-3.10.0/lib/moment.min.js') !!}"></script>
<script src="{!! asset('theme/vendor/fullcalendar-3.10.0/fullcalendar.js') !!}"></script>

<!-- Metis Menu Plugin JavaScript -->

{{--<script src="{!! asset('theme/vendor/metisMenu/metisMenu.min.js') !!}"></script>--}}

<!-- Morris Charts JavaScript -->

{{--<script src="{!! asset('theme/vendor/raphael/raphael.min.js') !!}"></script>--}}

{{--<script src="{!! asset('theme/vendor/morrisjs/morris.min.js') !!}"></script>--}}

{{--<script src="{!! asset('theme/data/morris-data.js') !!}"></script>--}}




<!-- Custom Theme JavaScript -->

<script src="{!! asset('js/main.js') !!}"></script>

<script>

    $(document).ready(function () {
        console.log('Document Ready loaded');
        $('html').removeClass('loader');

        $(document).on('click', 'nav a', function () {
            $('html').addClass('loader');
        });

        // Handle the history back/forward case
        $(window).on('pageshow', function(event) {
            if (event.originalEvent.persisted) {
                $('html').removeClass('loader');
            }
        });
    });

</script>

</body>

</html>
