<!DOCTYPE html>
<html lang="fa">

<head>

    <!-- PAGE TITLE HERE ============================================= -->
    <title>داشبورد - @section('title') بدون عنوان @show
    </title>
    <link rel="stylesheet" href="{{ asset('assets/admin/css/custom.css') }}">
    <!-- META ============================================= -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="keywords" content="" />
    <meta name="author" content="" />
    <meta name="robots" content="" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"
        integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- DESCRIPTION -->
    <meta name="description" content="EduChamp : Education HTML Template" />

    <!-- OG -->
    <meta property="og:title" content="EduChamp : Education HTML Template" />
    <meta property="og:description" content="EduChamp : Education HTML Template" />
    <meta property="og:image" content="" />
    <meta name="format-detection" content="telephone=no">

    <!-- FAVICONS ICON ============================================= -->
    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon" />
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/favicon.png') }}" />

    <!-- MOBILE SPECIFIC ============================================= -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!--[if lt IE 9]>
         <script src="assets/js/html5shiv.min.js"></script>
         <script src="assets/js/respond.min.js"></script>
         <![endif]-->
    <!-- All PLUGINS CSS ============================================= -->
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/assets.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/vendors/calendar/fullcalendar.css') }}">

    <!-- TYPOGRAPHY ============================================= -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/typography.css') }}">

    <!-- SHORTCODES ============================================= -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/shortcodes/shortcodes.css') }}">

    <!-- STYLESHEETS ============================================= -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/style.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/dashboard.css') }}">
    <link class="skin" rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/color/color-1.css') }}">
    <!-- REVOLUTION SLIDER END -->
    @yield('head')

</head>

<body class="ttr-opened-sidebar ttr-pinned-sidebar">

    <!-- header start -->
    <header class="ttr-header">
        <div class="ttr-header-wrapper">
            <!--sidebar menu toggler start -->
            <div class="ttr-toggle-sidebar ttr-material-button">
                <i class="ti-menu ttr-close-icon"></i>
                <i class="ti-close ttr-open-icon"></i>
            </div>
            <!--sidebar menu toggler end -->
            <!--logo start -->
            <div class="ttr-logo-box">
                <div>
                    <a href="index.html" class="ttr-logo">
                        <img class="ttr-logo-mobile" alt=""
                            src="{{ asset('assets/admin/images/logo-mobile.png') }}" width="30" height="30">
                        <img class="ttr-logo-desktop" alt=""
                            src="{{ asset('assets/admin/images/logo-white.png') }}" width="160" height="27">
                    </a>
                </div>
            </div>
            <!--logo end -->
            <div class="ttr-header-right ttr-with-seperator">
                <!-- header right menu start -->
                <ul class="ttr-header-navigation">
                    <li>
                        <a href="{{ route('notifications') }}" class="ttr-material-button ttr-submenu-toggle"><i
                                class="fa fa-bell"></i></a>
                    </li>
                    <li>
                        <a href="{{ route('dash') }}" class="ttr-material-button ttr-submenu-toggle"><span
                                class="ttr-user-avatar"><img alt="" src="{{ !empty(auth()->user()->profile['orginal']) ? auth()->user()->profile['path'] : asset('assets/images/banner/office-desk-still-life.jpg') }}"
                                    style="height: 100%;"></span></a>
                    </li>
                </ul>
                <!-- header right menu end -->
            </div>
            <!--header search panel start -->
            <div class="ttr-search-bar">
                <form class="ttr-search-form">
                    <div class="ttr-search-input-wrapper">
                        <input type="text" name="qq" placeholder="search something..." class="ttr-search-input">
                        <button type="submit" name="search" class="ttr-search-submit"><i
                                class="ti-arrow-right"></i></button>
                    </div>
                    <span class="ttr-search-close ttr-search-toggle">
                        <i class="ti-close"></i>
                    </span>
                </form>
            </div>
            <!--header search panel end -->
        </div>
    </header>
    <!-- header end -->
    <!-- Left sidebar menu start -->
    <div class="ttr-sidebar">
        <div class="ttr-sidebar-wrapper content-scroll">
            <!-- side menu logo start -->
            <div class="ttr-sidebar-logo">
                <a href="#"><img alt="" src="{{ asset('assets/admin/images/logo.png') }}"
                        width="122" height="27"></a>
                <!-- <div class="ttr-sidebar-pin-button" title="Pin/Unpin Menu">
                    <i class="material-icons ttr-fixed-icon">gps_fixed</i>
                    <i class="material-icons ttr-not-fixed-icon">gps_not_fixed</i>
                   </div> -->
                <div class="ttr-sidebar-toggle-button">
                    <i class="ti-arrow-left"></i>
                </div>
            </div>
            <!-- side menu logo end -->
            <!-- sidebar menu start -->
            <nav class="ttr-sidebar-navi">
                <ul>
                    <label
                        style="font-size: 15px; color: #333; border-bottom: .7px solid  #333; border-top: .7px solid  #333; display: block; padding: .75rem; text-align: center;">پنل
                        کاربری</label>
                    <li>
                        <a href="{{ route('dash') }}" class="ttr-material-button">
                            <span class="ttr-icon"><i class="ti-home"></i></span>
                            <span class="ttr-label">داشبورد</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('learning') }}" class="ttr-material-button">
                            <span class="ttr-icon"><i class="fa fa-graduation-cap"></i></span>
                            <span class="ttr-label">دوره های در حال یادگیری</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('teachingCourses') }}" class="ttr-material-button">
                            <span class="ttr-icon"><i class="fa fa-camera-retro"></i></span>
                            <span class="ttr-label">دوره های تدریس شده</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('meSendedBooks') }}" class="ttr-material-button">
                            <span class="ttr-icon"><i class="fa fa-book"></i></span>
                            <span class="ttr-label">کتاب های ارسال شده</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('userFactor') }}" class="ttr-material-button">
                            <span class="ttr-icon"><i class="fa fa-money"></i></span>
                            <span class="ttr-label">فاکتور ها</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('editProfileForm') }}" class="ttr-material-button">
                            <span class="ttr-icon"><i class="ti ti-user"></i></span>
                            <span class="ttr-label">ویرایش پروفایل</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('logout') }}" class="ttr-material-button">
                            <span class="ttr-icon"><i class="fa fa-power-off"></i></span>
                            <span class="ttr-label">خروج از حساب کاربری</span>
                        </a>
                    </li>
                    @if (auth()->user()->admin)
                        <label
                            style="font-size: 15px; color: #333; border-bottom: .7px solid  #333; border-top: .7px solid  #333; display: block; padding: .75rem; text-align: center;">پنل
                            مدیر سایت</label>
                        <li>
                            <a href="{{ route('adminCategories') }}" class="ttr-material-button">
                                <span class="ttr-icon"><i class="ti-bookmark-alt"></i></span>
                                <span class="ttr-label">دسته بندی ها</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('adminSendedCoursesList') }}" class="ttr-material-button">
                                <span class="ttr-icon"><i class="ti-book"></i></span>
                                <span class="ttr-label">مدیریت دوره ها</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('adminSendedBooks') }}" class="ttr-material-button">
                                <span class="ttr-icon"><i class="fa fa-book"></i></span>
                                <span class="ttr-label">مدیریت کتاب ها</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('adminFactor') }}" class="ttr-material-button">
                                <span class="ttr-icon"><i class="fa fa-money"></i></span>
                                <span class="ttr-label">فاکتور قابل پرداخت</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('adminFactorOld') }}" class="ttr-material-button">
                                <span class="ttr-icon"><i class="fa fa-cubes"></i></span>
                                <span class="ttr-label">فاکتور های بایگانی</span>
                            </a>
                        </li>
                    @endif
                    <li class="ttr-seperate"></li>
                </ul>
                <!-- sidebar menu end -->
            </nav>
            <!-- sidebar menu end -->
        </div>
    </div>
    <!-- Left sidebar menu end -->

    <!--Main container start -->
    <main class="ttr-wrapper">
        <div class="container-fluid">
            @yield('page')
        </div>
    </main>
    <div class="ttr-overlay"></div>
    @yield('script')

</body>

</html>
