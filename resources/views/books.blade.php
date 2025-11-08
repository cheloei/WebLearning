@extends('layouts.baseHtml')
@extends('layouts.header')
@section('title', 'کتاب ها')
@section('footer', true)
@section('content')

    <body id="bg">
        <div class="page-wraper">
            <div id="loading-icon-bx"></div>

            <!-- Content -->
            <div class="page-content bg-white">
                <!-- inner page banner -->
                <div class="page-banner ovbl-dark"
                    style="background-image:url({{ asset('assets/images/banner/office-desk-still-life.jpg') }});">
                    <div class="container">
                        <div class="page-banner-entry">
                            <h1 class="text-white text-center">کتاب های وب لرنینگ</h1>
                        </div>
                    </div>
                </div>
                <!-- Breadcrumb row -->
                <div class="breadcrumb-row">
                    <div class="container">
                        <ul class="list-inline">
                            <li><a href="{{ route('home') }}">خانه</a></li>
                            <li>کتاب ها</li>
                        </ul>
                    </div>
                </div>
                <!-- Breadcrumb row END -->
                <!-- inner page banner END -->
                <div class="content-block">
                    <!-- About Us -->
                    <div class="section-area section-sp1" dir="rtl">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-3 col-md-4 col-sm-12 m-b30 d-rtl">
                                    <div class="widget courses-search-bx placeani">
                                        <form class="form-group" method="GET" action="{{ route('books') }}">
                                            <div class="input-group d-flex justify-content-between">
                                                <div>
                                                    <label>جستجو</label>
                                                    <input name="search" type="text"
                                                        value="{{ !empty(request('search')) ? request('search') : '' }}"
                                                        required class="form-control">
                                                </div>
                                                <div class="input-group-append">
                                                    <button class="btn" type="submit"><i
                                                            class="fa fa-search"></i></button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="widget widget_archive">
                                        <h5 class="widget-title style-1">دسته بندی ها</h5>
                                        <ul>
                                            <li class="{{ empty(request('category')) ? 'active' : '' }}"><a
                                                    href="{{ route('books') }}">همه</a></li>
                                            @foreach ($categories as $category)
                                                <li class="{{ request('category') == $category->id ? 'active' : '' }}"><a
                                                        href="{{ request()->fullUrlWithQuery(['category' => $category->id]) }}">{{ $category->name }}</a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="widget recent-posts-entry widget-courses">
                                        <h5 class="widget-title style-1">بهترین کتاب ها</h5>
                                        <div class="widget-post-bx">
                                            @foreach ($bestBooks as $book)
                                                <a href="{{ route('books') . '/' . $book[0]->id }}">
                                                    <div class="widget-post clearfix">
                                                        <div class="ttr-post-media" style="display: contents;"> <img
                                                                src="{{ !empty($book[0]->poster['orginal']) ? $book[0]->poster['path'] : asset('assets/images/banner/office-desk-still-life.jpg') }}" width="200"
                                                                height="143" alt=""> </div>
                                                        <div class="ttr-post-info px-1 d-block m-auto">
                                                            <div class="ttr-post-header d-flex justify-content-between">
                                                                <h6 class="post-title">{{ $book[0]->name }}</h6>
                                                                <span>{{ round($book[0]->comments->where('status', '1')->avg('star')) }}
                                                                    <i class="fa fa-star"></i></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-9 col-md-8 col-sm-12">
                                    <div class="row">
                                        @foreach ($books as $book)
                                            <div class="col-md-6 col-lg-4 col-sm-6 m-b30">
                                                <div class="cours-bx">
                                                    <h4 class="bg-white text-center text-black p-2 mb-0"><a
                                                            style="border-radius: 2px;">{{ $book->level }}</a></h4>
                                                    <div class="action-box">
                                                        <img src="{{ !empty($book->poster['orginal']) ? $book->poster['path'] : asset('assets/images/banner/office-desk-still-life.jpg') }}" alt="">
                                                        <a href="{{ route('books') . '/' . $book->id }}"
                                                            class="btn">ادامه مطلب</a>
                                                    </div>
                                                    <div class="info-bx text-center">
                                                        <h5><a
                                                                href="{{ route('books') . '/' . $book->id }}">{{ $book->name }}</a>
                                                        </h5>
                                                        <a
                                                            href="{{ request()->fullUrlWithQuery(['category' => $book->category['id']]) }}">{{ $book->category['name'] }}</a>
                                                    </div>
                                                    <div class="cours-more-info">
                                                        <div class="review">
                                                            <span
                                                                dir="rtl">{{ count($book->comments->where('status', '1')) }}
                                                                نظر</span>
                                                            <ul class="cours-star">
                                                                @for ($i = 1; $i <= 5; $i++)
                                                                    <li
                                                                        class="{{ $i <= $book->comments->where('status', '1')->avg('star') ? 'active' : '' }}">
                                                                        <i class="fa fa-star"></i>
                                                                    </li>
                                                                @endfor
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                        <div class="col-lg-12 m-b20">
                                            {{ $books->onEachSide(3)->withQueryString()->links('vendor.pagination.bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- contact area END -->

            </div>
            <!-- Content END-->
            <button class="back-to-top fa fa-chevron-up"></button>
        </div>
        <!-- External JavaScripts -->
        <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
        <script src="{{ asset('assets/vendors/bootstrap/js/popper.min.js') }}"></script>
        <script src="{{ asset('assets/vendors/bootstrap/js/bootstrap.min.js') }}"></script>
        <script src="{{ asset('assets/vendors/bootstrap-select/bootstrap-select.min.js') }}"></script>
        <script src="{{ asset('assets/vendors/bootstrap-touchspin/jquery.bootstrap-touchspin.js') }}"></script>
        <script src="{{ asset('assets/vendors/magnific-popup/magnific-popup.js') }}"></script>
        <script src="{{ asset('assets/vendors/counter/waypoints-min.js') }}"></script>
        <script src="{{ asset('assets/vendors/counter/counterup.min.js') }}"></script>
        <script src="{{ asset('assets/vendors/imagesloaded/imagesloaded.js') }}"></script>
        <script src="{{ asset('assets/vendors/masonry/masonry.js') }}"></script>
        <script src="{{ asset('assets/vendors/masonry/filter.js') }}"></script>
        <script src="{{ asset('assets/vendors/owl-carousel/owl.carousel.js') }}"></script>
        <script src="{{ asset('assets/js/functions.js') }}"></script>
        <script src="{{ asset('assets/js/contact.js') }}"></script>
    </body>
@endsection
