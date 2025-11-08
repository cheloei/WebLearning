@section('header')
    <header class="header rs-nav header-transparent">
        <div class="top-bar">
            <div class="container">
                <div class="row d-flex justify-content-between p-3">
                    <div class="topbar-right">
                        <ul>
                            @if (empty(auth()->user()))
                                <li><a href="{{ route('login') }}">ورود</a></li>
                                <li><a href="{{ route('register') }}">عضویت</a></li>
                            @else
                                <li>
                                    <a href="{{ route('dash') }}" class="d-flex flex-row-reverse">
                                        <img src="{{ !empty(auth()->user()->profile['orginal']) ? auth()->user()->profile['path'] : asset('assets/images/banner/office-desk-still-life.jpg') }}"
                                            alt="" style="width: 35px; height: 35px; border-radius: 50%;">
                                        <h3 class="text-white pe-3"
                                            style="font-size: 14px; font-style: italic; font-weight: 300;">
                                            {{ auth()->user()->name }}</h3>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="sticky-header navbar-expand-lg">
            <div class="menu-bar clearfix">
                <div class="container clearfix">
                    <!-- Header Logo ==== -->
                    <div class="menu-logo">
                        <a href="{{route('home')}}"><img src="assets/images/logo-white.png" alt=""></a>
                    </div>
                    <!-- Mobile Nav Button ==== -->
                    <button class="navbar-toggler collapsed menuicon justify-content-end" type="button"
                        data-toggle="collapse" data-target="#menuDropdown" aria-controls="menuDropdown"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                    <!-- Search Box ==== -->
                    <div class="nav-search-bar">
                        <form action="#" dir="rtl">
                            <input name="search" value="" type="text" class="form-control"
                                placeholder="چی میخوای یاد بگیری؟">
                            <span><i class="ti-search"></i></span>
                        </form>
                        <span id="search-remove"><i class="ti-close"></i></span>
                    </div>
                    <!-- Navigation Menu ==== -->
                    <div class="menu-links navbar-collapse collapse justify-content-start" id="menuDropdown" dir="rtl">
                        <div class="menu-logo">
                            <a href="index.html"><img src="assets/images/logo.png" alt=""></a>
                        </div>
                        <ul class="nav navbar-nav">
                            <li><a href="{{ route('home') }}">خانه</i></a></li>
                            <li class="add-mega-menu"><a href="{{ route('courses') }}">دوره ها <i
                                        class="fa fa-chevron-down"></i></a>
                                <ul class="sub-menu">
                                    @foreach ($categories as $category)
                                        <li><a
                                                href="{{ route('courses') . '?category=' . $category['id'] }}">{{ $category['name'] }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </li>
                            <li class="add-mega-menu"><a href="{{route('books')}}">کتاب ها <i class="fa fa-chevron-down"></i></a>
                                <ul class="sub-menu">
                                    @foreach ($categories as $category)
                                        <li><a
                                                href="{{ route('books') . '?category=' . $category['id'] }}">{{ $category['name'] }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </li>
                            <li><a href="{{ route('teachingCourses') }}">تدریس در وب لرنینگ</a>
                            </li>
                            <li class="nav-dashboard"><a href="javascript:;">درباره ما</a>

                            </li>
                        </ul>
                    </div>
                    <!-- Navigation Menu END ==== -->
                </div>
            </div>
        </div>
    </header>
@endsection
