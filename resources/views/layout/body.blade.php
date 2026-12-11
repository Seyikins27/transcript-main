@extends('layout.app')
@section('body')

    @include('layout.header')

    <!-- hero section ================== -->

     {{-- @yield('hero') --}}

    <!-- contents ============== -->
     @yield('content')

    @include('layout.footer')

    <!-- Go To Top ============================================= -->
	<div id="gotoTop" class="icon-angle-up"></div>
    <!-- JavaScripts ============================================= -->
	<script src="{{ asset('assets/js/jquery.js') }}"></script>
	<script src="{{ asset('assets/js/plugins.min.js') }}"></script>
    <!-- Footer Scripts ============================================= -->
	<script src="{{ asset('assets/js/functions.js') }}"></script>

@endsection