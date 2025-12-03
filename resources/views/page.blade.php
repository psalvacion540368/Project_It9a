<!-- resources/views/page.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="keywords" content="">
    <meta name="description" content="">
    <title>Car Rental Portal | @if($pageData->count() > 0) {{ $pageData->first()->PageName }} @endif</title>
    <!--Bootstrap -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" type="text/css">
    <!--Custome Style -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" type="text/css">
    <!--OWL Carousel slider-->
    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.transitions.css') }}" type="text/css">
    <!--slick-slider -->
    <link href="{{ asset('assets/css/slick.css') }}" rel="stylesheet">
    <!--bootstrap-slider -->
    <link href="{{ asset('assets/css/bootstrap-slider.min.css') }}" rel="stylesheet">
    <!--FontAwesome Font Style -->
    <link href="{{ asset('assets/css/font-awesome.min.css') }}" rel="stylesheet">

    <!-- SWITCHER -->
    <link rel="stylesheet" id="switcher-css" type="text/css" href="{{ asset('assets/switcher/css/switcher.css') }}" media="all" />
    <link rel="alternate stylesheet" type="text/css" href="{{ asset('assets/switcher/css/red.css') }}" title="red" media="all" data-default-color="true" />
    <link rel="alternate stylesheet" type="text/css" href="{{ asset('assets/switcher/css/orange.css') }}" title="orange" media="all" />
    <link rel="alternate stylesheet" type="text/css" href="{{ asset('assets/switcher/css/blue.css') }}" title="blue" media="all" />
    <link rel="alternate stylesheet" type="text/css" href="{{ asset('assets/switcher/css/pink.css') }}" title="pink" media="all" />
    <link rel="alternate stylesheet" type="text/css" href="{{ asset('assets/switcher/css/green.css') }}" title="green" media="all" />
    <link rel="alternate stylesheet" type="text/css" href="{{ asset('assets/switcher/css/purple.css') }}" title="purple" media="all" />

    <!-- Fav and touch icons -->
    <link rel="apple-touch-icon-precomposed" sizes="144x144" href="{{ asset('assets/images/favicon-icon/apple-touch-icon-144-precomposed.png') }}">
    <link rel="apple-touch-icon-precomposed" sizes="114x114" href="{{ asset('assets/images/favicon-icon/apple-touch-icon-114-precomposed.html') }}">
    <link rel="apple-touch-icon-precomposed" sizes="72x72" href="{{ asset('assets/images/favicon-icon/apple-touch-icon-72-precomposed.png') }}">
    <link rel="apple-touch-icon-precomposed" href="{{ asset('assets/images/favicon-icon/apple-touch-icon-57-precomposed.png') }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon-icon/favicon.png') }}">
    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,900" rel="stylesheet">
</head>
<body>
    <!-- Start Switcher -->
    @include('includes.colorswitcher')
    <!-- /Switcher -->

    <!--Header-->
    @include('includes.header')

    @if($pageData->count() > 0)
        @foreach($pageData as $result)
            <section class="page-header aboutus_page">
                <div class="container">
                    <div class="page-header_wrap">
                        <div class="page-heading">
                            <h1>{{ $result->PageName }}</h1>
                        </div>
                        <ul class="coustom-breadcrumb">
                            <li><a href="#">Home</a></li>
                            <li>{{ $result->PageName }}</li>
                        </ul>
                    </div>
                </div>
                <!-- Dark Overlay-->
                <div class="dark-overlay"></div>
            </section>
            <section class="about_us section-padding">
                <div class="container">
                    <div class="section-header text-center">
                        <h2>{{ $result->PageName }}</h2>
                        <p>{!! $result->detail !!}</p>
                    </div>
                </div>
            </section>
        @endforeach
    @endif

    <!--Footer -->
    @include('includes.footer')
    <!-- /Footer-->

    <!--Back to top-->
    <div id="back-top" class="back-top"> <a href="#top"><i class="fa fa-angle-up" aria-hidden="true"></i> </a> </div>
    <!--/Back to top-->

    <!--Login-Form -->
    @include('includes.login')
    <!--/Login-Form -->

    <!--Register-Form -->
    @include('includes.registration')
    <!--/Register-Form -->

    <!--Forgot-password-Form -->
    @include('includes.forgotpassword')
    <!--/Forgot-password-Form -->

    <!-- Scripts -->
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/interface.js') }}"></script>
    <!--Switcher-->
    <script src="{{ asset('assets/switcher/js/switcher.js') }}"></script>
    <!--bootstrap-slider-JS-->
    <script src="{{ asset('assets/js/bootstrap-slider.min.js') }}"></script>
    <!--Slider-JS-->
    <script src="{{ asset('assets/js/slick.min.js') }}"></script>
    <script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>

</body>
</html>
