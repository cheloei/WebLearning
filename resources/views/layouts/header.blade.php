@section('header')
    <header class="header rs-nav">
        <div class="sticky-header navbar-expand-lg">
            <div class="menu-bar clearfix">
                <div class="container clearfix">
                    <!-- Header Logo ==== -->
                    <div class="menu-logo">
                        <a href="{{route('home')}}"><img src="{{asset('assets/images/logo.png')}}" alt=""></a>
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
                            <a href="index.html"><img src="{{asset('assets/images/logo.png')}}" alt=""></a>
                        </div>
                        <ul class="nav navbar-nav">
                            <li><a href="{{ route('home') }}">خانه</i></a></li>
                            <li class="add-mega-menu"><a href="{{ route('courses') }}">دوره ها</a>
                            </li>
                            <li class="add-mega-menu"><a href="{{route('books')}}">کتاب ها</a>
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
