<!DOCTYPE html>
<html dir="ltr" lang="en-US">
    <head>

        <meta http-equiv="content-type" content="text/html; charset=utf-8" />
        <meta name="author" content="SemiColonWeb" />

        <!-- Stylesheets
        ============================================= -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}" type="text/css" />
        <link rel="stylesheet" href="{{ asset('assets/style.css') }}" type="text/css" />
        <link rel="stylesheet" href="{{ asset('assets/css/swiper.css') }}" type="text/css" />
        <link rel="stylesheet" href="{{ asset('assets/css/dark.css') }}" type="text/css" />
        <link rel="stylesheet" href="{{ asset('assets/css/font-icons.css') }}" type="text/css" />
        <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}" type="text/css" />
        <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}" type="text/css" />
        <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}" type="text/css" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/favicon.png') }}">

        @yield('header')

        <!-- Document Title  ============================================= -->

        <title>Babcock University Transcript Portal</title>

    </head>

    <body class="stretched">

        <div id="wrapper" class="clearfix">

            @yield('body')

        </div>
        <!--Start of Tawk.to Script-->
        {{-- <script type="text/javascript">
            var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
        (function(){
        var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
        s1.async=true;
        s1.src='https://embed.tawk.to/66602875981b6c564778b9e2/1hvjps3e0';
        s1.charset='UTF-8';
        s1.setAttribute('crossorigin','*');
        s0.parentNode.insertBefore(s1,s0);
        })();
        </script> --}}
        <!--End of Tawk.to Script-->
    </body>

</html>
