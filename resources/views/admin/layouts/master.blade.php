<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta http-equiv="content-type" content="text/html;charset=UTF-8" /><!-- /Added by HTTrack -->

    <head>
        <!-- Meta data -->
        <meta charset="UTF-8">
        <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <!-- Title -->
        <title>GlobalPath - Admin Panel</title>
        <!--Favicon -->
        <link rel="icon" href="{{ favicon_logo() ?? '' }}" type="image/x-icon" />

        <!-- Bootstrap css -->
        <link href="{{ asset_url('css/bootstrap.css') }}" rel="stylesheet" />
        <!-- Animate css -->
        <link href="{{ asset_url('css/animated.css')}}" rel="stylesheet" />
        <!-- Style css -->
        <link href="{{ asset_url('css/style.css')}}" rel="stylesheet" />

        <!--Sidemenu css -->
        <link href="{{ asset_url('css/sidemenu.css') }}" rel="stylesheet">

        <link href="{{ asset_url('css/notifIt.css') }}" rel="stylesheet">
        <link href="{{ asset_url('css/datatables.min.css') }}" rel="stylesheet">
        <link href="{{ asset_url('css/dataTables.bootstrap4.min.css') }}" rel="stylesheet">

        <link href="{{ asset_url('css/select2.min.css') }}" rel="stylesheet">

        <link href="{{ asset_url('css/p-scrollbar.css') }}" rel="stylesheet">
        <link href="{{ asset_url('css/jquery.sweet-modal.min.css') }}" rel="stylesheet">
        <link href="{{ asset_url('css/sweetalert.css') }}" rel="stylesheet">

        <!---Icons css-->
        <link href="{{ asset_url('css/icons.css')}}" rel="stylesheet" />
        @if(isset($css_files))
            @foreach ($css_files as $key => $css_value)
            <link rel="stylesheet" type="text/css" href="{{ asset_url($css_value) }}">
            @endforeach
        @endif

        <!--custom css -->
        <link href="{{ asset_url('css/custom.css') }}" rel="stylesheet">

        <script>
            var admin_url   = "{{  url('/admin'); }}";
            var csrf_token  = "{{  csrf_token(); }}";
        </script>






<style>

.app-sidebar {
    background: linear-gradient(180deg, #00152d 0%, #002147 100%);
    box-shadow: 4px 0 25px rgba(0,0,0,0.12);
}

.app-sidebar__logo {
    padding: 22px 20px;
    border-bottom: 1px solid rgba(255,255,255,0.08);
}

.app-sidebar__logo h1 {
    font-size: 26px;
    font-weight: 800;
    letter-spacing: 0.5px;
}

.app-sidebar__user {
    border-bottom: 1px solid rgba(255,255,255,0.06);
}

.app-sidebar__user h5 {
    color: #fff;
    font-weight: 700;
}

.side-menu {
    padding-top: 15px;
}

.side-menu__item {
    margin: 6px 12px;
    border-radius: 14px;
    transition: all .3s ease;
    padding: 13px 16px;
}

.side-menu__item:hover {
    background: rgba(255,255,255,0.08);
    transform: translateX(4px);
}

.side-menu__item.active,
.side-menu__item:focus {
    background: linear-gradient(90deg,#729a44,#8ab852);
    box-shadow: 0 8px 20px rgba(114,154,68,0.35);
}

.side-menu__label {
    font-weight: 600;
    font-size: 14px;
}

.sidemenu_icon {
    font-size: 18px;
    margin-right: 12px;
}

.slide-menu {
    background: rgba(255,255,255,0.03);
    border-radius: 12px;
    margin: 5px 15px 10px 15px;
    padding: 8px;
}

.slide-item {
    border-radius: 10px;
    transition: .3s;
    margin-bottom: 4px;
}

.slide-item:hover {
    background: rgba(255,255,255,0.06);
    padding-left: 18px;
}

.sidebar_action_btn .btn {
    border-radius: 12px;
    font-weight: 600;
}

.avatar-xxl {
    border: 4px solid rgba(255,255,255,0.15);
}

</style>

    </head>

<body class="app sidebar-mini" id="index1">

    <!---Global-loader-->
    <div id="global-loader">
        <div class="lds-roller"><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div></div>
    </div>

    <div class="page">
        <div class="page-main">
            <!--aside-start-->
            @include('admin.layouts.sidebar')
            <!--aside-end-->
            <!-- start app-content-->
            <div class="app-content main-content">
                <div class="side-app">
                    <!--app header-->
                    @include('admin.layouts.header')
                    <!--end header-->
                    @yield('content')
                </div>
            </div>
            <!-- end app-content-->
        </div>
        <!--Footer-->
        @include('admin.layouts.footer')
        <!--end footer-->
    </div>

    <!--Back to top-->
    <a href="#top" id="back-to-top"><span class="feather feather-chevrons-up"></span></a>

    <!-- Jquery js-->
    <script src="{{ asset_url('js/jquery.min.js') }}"></script>

    <!--Bootstrap4 js-->
    <script src="{{ asset_url('js/popper.min.js') }}"></script>
    <script src="{{ asset_url('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset_url('js/jquery.validate.min.js') }}"></script>
    <script src="{{ asset_url('js/jquery.dataTables.min.js') }}"></script>
    <!--Sidemenu js-->
    <script src="{{ asset_url('js/sidemenu.js') }}"></script>
    <!-- Custom js-->
    <script src="{{ asset_url('js/notifIt.js') }}"></script>
    <script src="{{ asset_url('js/p-scrollbar.js') }}"></script>
    <script src="{{ asset_url('js/select2.full.min.js') }}"></script>
    <script src="{{ asset_url('js/theme.js') }}"></script>
    <script src="{{ asset_url('js/confetti.min.js') }}"></script>
    <script src="{{ asset_url('js/jquery.sweet-modal.min.js') }}"></script>
    <script src="{{ asset_url('js/sweetalert.min.js') }}"></script>

    @if(isset($js_files))
        @foreach ($js_files as $key => $js_value)
            <script src="{{ asset_url($js_value) }}"></script>
        @endforeach
    @endif

    <script src="{{ asset_url('js/admin/modules/'.strtolower($controller).'.js') }}"></script>
    <script src="{{ asset_url('js/admin/custom.js') }}"></script>
    <script>
            var message = '';
            var type = '';
            @if(Session::has('success'))
                message = "<?php echo Session::get('success'); ?>";
                type    = "success";
            @endif

            @if(Session::has('error'))
                message = "<?php echo Session::get('error'); ?>";
                type    = "error";
            @endif
            setTimeout(function(){
                showMessage(type,message);
            }, 500);

    </script>

<script>

(function () {

    const savedTheme = localStorage.getItem('gl-theme');

    if (savedTheme === 'dark') {
        document.body.classList.add('dark-mode');
    }

})();

</script>

<style>

body.dark-mode {
    background: #0f172a !important;
    color: #f1f5f9 !important;
}

body.dark-mode .app-content,
body.dark-mode .main-content,
body.dark-mode .page,
body.dark-mode .card {
    background: #111827 !important;
    color: #f9fafb !important;
}

body.dark-mode .page-title,
body.dark-mode .card h1,
body.dark-mode .card h2,
body.dark-mode .card h3,
body.dark-mode .card h4,
body.dark-mode .card h5,
body.dark-mode .card h6,
body.dark-mode .card p,
body.dark-mode .card label {
    color: #f9fafb !important;
}

body.dark-mode .side-menu__label,
body.dark-mode .slide-item,
body.dark-mode .app-sidebar span,
body.dark-mode .app-sidebar a {
    color: #ffffff !important;
}

body.dark-mode .dropdown-menu,
body.dark-mode .dropdown-menu a,
body.dark-mode .dropdown-item {
    background: #111827 !important;
    color: #f9fafb !important;
}

body.dark-mode .dropdown-item:hover {
    background: #1f2937 !important;
    color: #ffffff !important;
}

body.dark-mode .card {
    border-color: #1f2937 !important;
}

.theme-toggle-btn {
    position: fixed;
    right: 20px;
    bottom: 20px;
    z-index: 9999;
    width: 52px;
    height: 52px;
    border-radius: 50%;
    border: none;
    background: linear-gradient(135deg,#2563eb,#1d4ed8);
    color: #fff;
    font-size: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
    cursor: pointer;
    transition: 0.3s;
}

.theme-toggle-btn:hover {
    transform: scale(1.08);
}

body.dark-mode .table {
    color: #f9fafb !important;
}

body.dark-mode .modal-content {
    background: #111827 !important;
    color: #fff !important;
}

</style>

<button class="theme-toggle-btn" id="themeToggle">
    🌙
</button>

<script>

$(document).ready(function(){

    $('#themeToggle').on('click', function(){

        $('body').toggleClass('dark-mode');

        if($('body').hasClass('dark-mode')) {

            localStorage.setItem('gl-theme', 'dark');
            $('#themeToggle').html('☀️');

        } else {

            localStorage.setItem('gl-theme', 'light');
            $('#themeToggle').html('🌙');

        }

    });

    if($('body').hasClass('dark-mode')) {
        $('#themeToggle').html('☀️');
    }

});

</script>

</body>
</html>
