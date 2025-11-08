@extends('layouts.baseHtml')
@extends('layouts.header')
@extends('layouts.footer')
@section('title')
    {{ $user->name }}
@endsection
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
                            <h1 class="text-white text-center">پروفایل کاربر {{ $user->name }}</h1>
                        </div>
                    </div>
                </div>
                <!-- Breadcrumb row -->
                <div class="breadcrumb-row">
                    <div class="container">
                        <ul class="list-inline">
                            <li><a href="{{ route('home') }}">خانه</a></li>
                            <li>پروفایل</li>
                            <li>{{ $user->name }}</li>
                        </ul>
                    </div>
                </div>
                <!-- Breadcrumb row END -->
                <!-- inner page banner END -->
                <div class="content-block" dir="rtl">
                    <!-- About Us -->
                    <div class="section-area section-sp1">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-3 col-md-4 col-sm-12 m-b30">
                                    <div class="profile-bx text-center">
                                        <div class="user-profile-thumb">
                                            <img src="{{ !empty($user->profile['orginal']) ? $user->profile['path'] : asset('assets/images/banner/office-desk-still-life.jpg') }}"
                                                style="height: 100px;" alt="" />
                                        </div>
                                        <div class="profile-info">
                                            <h4>{{ $user->name }}</h4>
                                            <span>{{ $user->email }} <i class="fa fa-envelope"></i></span>
                                            @if (!empty($user->webSite))
                                                <span><a href="{{ $user->webSite }}">{{ $user->webSite }} <i
                                                            class="fa fa-globe"></i></a></span>
                                            @endif
                                        </div>
                                        <div class="profile-social">
                                            <p style="font-size: 12px; text-align: justify; margin: 10px;">
                                                {{ $user->bioGraphy }}</p>
                                        </div>
                                        <div class="profile-tabnav">
                                            <ul class="nav nav-tabs">
                                                <li class="nav-item">
                                                    <a href="#courses" class="nav-link active" data-toggle="tab"><i
                                                            class="fa fa-video-camera"></i>دوره
                                                        های منتشر شده</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="#books" class="nav-link" data-toggle="tab"><i
                                                            class="fa fa-book"></i>کتاب
                                                        های منتشر شده</a>
                                                </li>
                                                @if (!empty(auth()->user()) && $user->id == auth()->user()->id)
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="{{ route('editProfileForm') }}"><i
                                                                class="ti-pencil-alt"></i>ویرایش پروفایل</a>
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-9 col-md-8 col-sm-12 m-b30">

                                    <div class="profile-content-bx">
                                        <div class="tab-content">
                                            <div class="tab-pane active" id="courses">

                                                @foreach ($courses as $course)
                                                    <div class="col-md-6 col-lg-4 col-sm-6 m-b30">
                                                        <div class="cours-bx">
                                                            <h4 class="bg-white text-center text-black p-2 mb-0"><a
                                                                    style="border-radius: 2px;">{{ $course->level }}</a>
                                                            </h4>
                                                            <div class="action-box">
                                                                <img src="{{ $course->poster['path'] }}" alt="">
                                                                <a href="{{ route('courses') . '/' . $course->id }}"
                                                                    class="btn">ادامه مطلب</a>
                                                            </div>
                                                            <div class="info-bx text-center">
                                                                <h5><a
                                                                        href="{{ route('courses') . '/' . $course->id }}">{{ $course->title }}</a>
                                                                </h5>
                                                                <a
                                                                    href="{{ request()->fullUrlWithQuery(['category' => $course->category['id']]) }}">{{ $course->category['name'] }}</a>
                                                            </div>
                                                            <div class="cours-more-info">
                                                                <div class="review">
                                                                    <span
                                                                        dir="rtl">{{ count($course->comments->where('status', '1')) }}
                                                                        نظر</span>
                                                                    <ul class="cours-star">
                                                                        @for ($i = 1; $i <= 5; $i++)
                                                                            <li
                                                                                class="{{ $i <= $course->comments->where('status', '1')->avg('star') ? 'active' : '' }}">
                                                                                <i class="fa fa-star"></i>
                                                                            </li>
                                                                        @endfor
                                                                    </ul>
                                                                </div>
                                                                <div class="price">
                                                                    <del
                                                                        style="color: red;">{{ $course->descount > 0 ? $course->price : '' }}</del>
                                                                    <h6 dir="rtl"
                                                                        style="font-size : 13px; color : #6fc341;">
                                                                        {{ ($course->descount > 0 ? round($course->price - $course->price * ($course->descount / 100)) : $course->price) . ' تومان' }}
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                                <div class="col-lg-12 m-b20">
                                                    {{ $courses->onEachSide(3)->withQueryString()->links('vendor.pagination.bootstrap-5') }}
                                                </div>

                                            </div>
                                            <div class="tab-pane" id="books">

                                                @foreach ($books as $book)
                                                    <div class="col-md-6 col-lg-4 col-sm-6 m-b30">
                                                        <div class="cours-bx">
                                                            <h4 class="bg-white text-center text-black p-2 mb-0"><a
                                                                    style="border-radius: 2px;">{{ $book->level }}</a>
                                                            </h4>
                                                            <div class="action-box">
                                                                <img src="{{ $book->poster['path'] }}" alt="">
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
