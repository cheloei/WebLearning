@extends('layouts.baseHtml')
@extends('layouts.header')
@extends('layouts.footer')
@section('title', $courseData->title)
@section('content')
@section('head')
    <link rel="stylesheet" href="{{ asset('assets/css/video.css') }}">
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet" />
    <style>
        .rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: center
        }

        .rating>input {
            display: none
        }

        .rating>label {
            position: relative;
            width: 1em;
            font-size: 30px;
            font-weight: 300;
            color: #FFD600;
            cursor: pointer
        }

        .rating>label::before {
            content: "\2605";
            position: absolute;
            opacity: 0
        }

        .rating>label:hover:before,
        .rating>label:hover~label:before {
            opacity: 1 !important
        }

        .rating>input:checked~label:before {
            opacity: 1
        }

        .rating:hover>input:checked~label:before {
            opacity: 0.4
        }


        .rating-submit:hover {

            color: #fff;
        }
    </style>
@endsection

<body id="bg">
    @if (Session::has('payStatus') && session('payStatus'))
        <script>
            swal('تبریک', 'به این دوره خوش اومدی :) موفق باشی :)', 'success', {
                button: true,
                button: 'ممنون :)',
                timer: 5000
            });
        </script>
    @endif

    @if (Session::exists('targetBack'))
        <script>
            swal('موفق', 'عملیات با موفقیت انجام شد', 'success', {
                button: true,
                button: 'ممنون',
                timer: 3000
            });
        </script>
    @endif
    <div class="page-wraper">
        <div id="loading-icon-bx"></div>
        <!-- Content -->
        <div class="page-content bg-white">
            <!-- inner page banner -->
            <div class="page-banner ovbl-dark"
                style="background-image:url({{ asset('assets/images/banner/office-desk-still-life.jpg') }});">
                <div class="container">
                    <div class="page-banner-entry">
                        <h1 class="text-white text-center">اطلاعات دوره</h1>
                    </div>
                </div>
            </div>
            <!-- Breadcrumb row -->
            <div class="breadcrumb-row">
                <div class="container">
                    <ul class="list-inline">
                        <li><a href="{{ route('home') }}">خانه</a></li>
                        <li><a href="{{ route('courses') }}">دوره ها</a></li>
                        <li><a
                                href="{{ route('courses') . '?category=' . $courseData->category['id'] }}">{{ $courseData->category['name'] }}</a>
                        </li>
                        <li>{{ $courseData->title }}</li>
                    </ul>
                </div>
            </div>
            <!-- Breadcrumb row END -->
            <!-- inner page banner END -->
            <div class="content-block">
                <!-- About Us -->
                <div class="section-area section-sp1">
                    <div class="container">
                        <div class="row d-flex flex-row-reverse">
                            <div class="col-lg-3 col-md-4 col-sm-12 m-b30">
                                <div class="course-detail-bx">
                                    <div class="course-price text-center">
                                        <del
                                            style="color: red;">{{ $courseData->descount > 0 ? $courseData->price : '' }}</del>
                                        <h5 dir="rtl" class="m-0" style="color : #4fc341; font-size:30px;">
                                            {{ ($courseData->descount > 0 ? round($courseData->price - $courseData->price * ($courseData->descount / 100)) : $courseData->price) . ' تومان' }}
                                        </h5>
                                    </div>
                                    <div class="course-buy-now text-center">
                                        @if (!$paied)
                                            <a href="{{ route('dash') . '/pay/' . $courseData->id }}"
                                                class="btn radius-xl text-uppercase">ثبت نام</a>
                                        @else
                                            <p style="font-weight: 600;">این دوره برای شما فعال است</p>
                                        @endif
                                    </div>
                                    <div class="teacher-bx">
                                        <div class="teacher-info justify-content-between">
                                            <a target="_blank"
                                                href="{{ env('APP_URL') . '/profile/' . $teacher->username }}">
                                                <div class="teacher-thumb">
                                                    <img src="{{ !empty($teacher->profile['orginal']) ? $teacher->profile['path'] : asset('assets/images/banner/office-desk-still-life.jpg') }}"
                                                        alt="" />
                                                </div>
                                            </a>
                                            <div class="teacher-name">
                                                <h5>{{ $teacher->name }}</h5>
                                                <span>
                                                    <p>{{ $teacher->skill }}</p>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="cours-more-info">
                                        <div class="review text-center">
                                            <span dir="rtl">{{ $counter['comment']['all'] }} نظر</span>
                                            <ul class="cours-star">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <li class="{{ $i <= $counter['comment']['avg'] ? 'active' : '' }}">
                                                        <i class="fa fa-star"></i>
                                                    </li>
                                                @endfor
                                            </ul>
                                        </div>
                                        <div class="price categories text-center">
                                            <span>دسته بندی</span>
                                            <a target="_blank"
                                                href="{{ route('courses') . '?category=' . $courseData->category['id'] }}">
                                                <h5 class="text-primary">{{ $courseData->category['name'] }}</h5>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="course-info-list scroll-page">
                                        <ul class="navbar">
                                            <li><a class="nav-link" href="#overview"><i class="ti-zip"></i>اطلاعات
                                                    کلی</a>
                                            </li>
                                            <li><a class="nav-link" href="#curriculum"><i
                                                        class="ti-bookmark-alt"></i>لیست ویدیو ها</a></li>
                                            <li><a class="nav-link" href="#instructor"><i class="ti-user"></i>نظرات</a>
                                            </li>
                                            <li><a class="nav-link" href="#reviews"><i class="ti-comments"></i>نمودار
                                                    تحلیل نظرات</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-9 col-md-8 col-sm-12">
                                <div class="courses-post">
                                    <div class="ttr-post-media media-effect">
                                        <a href="#">
                                            <div class="video-container">
                                                <video id="video_target" disableRemotePlayback src=""
                                                    poster="{{ $courseData->poster['path'] }}"></video>
                                                <div class="player-state">
                                                    <span class="state-btn state-backward">
                                                        <ion-icon name="play-back-outline"></ion-icon>
                                                        <span class="backward-duration">5</span>
                                                    </span>
                                                    <span class="main-state state-btn">
                                                        <ion-icon name="play-outline"></ion-icon>
                                                    </span>
                                                    <span class="custom-loader"></span>
                                                    <span class="state-btn state-forward">
                                                        <span class="forward-duration">5</span>
                                                        <ion-icon name="play-forward-outline"></ion-icon>
                                                    </span>
                                                </div>
                                                <div class="controls">
                                                    <div class="duration">
                                                        <div class="current-time"></div>
                                                        <div class="hover-time">
                                                            <span class="hover-duration"></span>
                                                        </div>
                                                        <div class="buffer"></div>
                                                    </div>
                                                    <div class="btn-controls">
                                                        <div class="btn-con">
                                                            <span class="play-pause control-btn">
                                                                <ion-icon name="play-outline"></ion-icon>
                                                            </span>
                                                            <span class="volume">
                                                                <span class="mute-unmute control-btn">
                                                                    <ion-icon name="volume-high-outline"></ion-icon>
                                                                </span>
                                                                <div class="max-vol">
                                                                    <div class="current-vol"></div>
                                                                </div>
                                                            </span>
                                                            <span class="time-container">
                                                                <span class="current-duration">0:00</span>
                                                                <span>/</span>
                                                                <span class="total-duration">0:00</span>
                                                            </span>
                                                        </div>
                                                        <div class="right-controls">
                                                            <span class="backward control-btn" title="5 backward">
                                                                <ion-icon name="play-back-outline"></ion-icon>
                                                            </span>
                                                            <span class="forward control-btn" title="5 forward">
                                                                <ion-icon name="play-forward-outline"></ion-icon>
                                                            </span>
                                                            <span class="mini-player control-btn">
                                                                <ion-icon name="albums-outline"></ion-icon>
                                                            </span>
                                                            <span class="settings control-btn">
                                                                <span class="setting-btn">
                                                                    <ion-icon name="options-outline"></ion-icon>
                                                                </span>
                                                                <ul class="setting-menu">
                                                                    <li data-value="0.25">0.25x</li>
                                                                    <li data-value="0.5">0.5x</li>
                                                                    <li data-value="0.75">0.75x</li>
                                                                    <li data-value="1" class="speed-active">1x</li>
                                                                    <li data-value="1.25">1.25x</li>
                                                                    <li data-value="1.5">1.5x</li>
                                                                    <li data-value="1.75">1.75x</li>
                                                                    <li data-value="2">2x</li>
                                                                </ul>
                                                            </span>
                                                            <span class="theater-btn control-btn">
                                                                <span class="theater-default">
                                                                    <ion-icon
                                                                        name="tablet-landscape-outline"></ion-icon>
                                                                </span>
                                                                <span class="theater-active">
                                                                    <ion-icon name="tv-outline"></ion-icon>
                                                                </span>
                                                            </span>
                                                            <span class="fullscreen-btn control-btn"
                                                                title="fullscreen">
                                                                <span class="full">
                                                                    <ion-icon name="scan-outline"></ion-icon>
                                                                </span>
                                                                <span class="contract">
                                                                    <ion-icon name="contract-outline"></ion-icon>
                                                                </span>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="ttr-post-info">
                                        <div class="ttr-post-title ">
                                            <h2 class="post-title">{{ $courseData->title }}</h2>
                                        </div>
                                        <div class="ttr-post-text">
                                            <p>{{ $courseData->shortDescription }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="courese-overview" id="overview">
                                    <div class="row">
                                        <div class="col-md-12 col-lg-4">
                                            <ul class="course-features">
                                                <li><i class="ti-book"></i> <span class="label me-2">تعداد درس
                                                        ها</span>
                                                    <span class="value">{{ $counter['lesson'] }}</span>
                                                </li>
                                                <li><i class="ti-time"></i> <span class="label me-2">مدت زمان</span>
                                                    <span class="value" id="duration"></span>
                                                </li>
                                                <li><i class="ti-stats-up"></i> <span class="label me-2">سطح
                                                        دوره</span>
                                                    <span class="value">{{ $courseData->level }}</span>
                                                </li>
                                                <li><i class="ti-smallcap"></i> <span class="label me-2">زبان</span>
                                                    <span class="value">{{ $courseData->language['text'] }}</span>
                                                </li>
                                                <li><i class="ti-user"></i> <span class="label me-2">تعداد
                                                        دانشجویان</span> <span
                                                        class="value">{{ $counter['student'] }}</span></li>
                                            </ul>
                                        </div>
                                        <div class="col-md-12 col-lg-8">
                                            <h5 class="m-b5">توضیحات</h5>
                                            <p>{{ $courseData->longDescription }}</p>
                                            <h5 class="m-b5">اهداف دوره</h5>
                                            <ul class="list-checked primary">
                                                @foreach ($courseData->target['list'] as $target)
                                                    @if (!empty($target))
                                                        <li>{{ $target }}</li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                            <h5 class="m-b5">پیش نیاز های دوره</h5>
                                            <ul class="list-checked primary">
                                                @foreach ($courseData->required['list'] as $required)
                                                    @if (!empty($required))
                                                        <li>{{ $required }}</li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="m-b30" id="curriculum">
                                    <h4>ویدیو های آموزشی</h4>
                                    <ul class="curriculum-list">
                                        @php
                                            $lessonId = 0;
                                        @endphp
                                        @foreach ($lessons as $section)
                                            @if ($section->type == 1)
                                                <li>
                                                    <h5>{{ $section->title }}</h5>
                                                    <ul>
                                                        @foreach ($lessons as $lesson)
                                                            @php
                                                                if ($lesson->type == 2) {
                                                                    $lessonId++;
                                                                }
                                                            @endphp
                                                            @if ($lesson->section == $section->id)
                                                                <li class="">
                                                                    <div class="curriculum-list-box">
                                                                        <div dir="rtl" class="d-flex">
                                                                            <h4
                                                                                style="font-size: 18px; font-weight: 400; margin-left: 5.5px; padding: 7px; border-radius: 50%; color: black; border: 2px solid black; height: fit-content;">
                                                                                {{ $lessonId }}</h4>
                                                                            <h4
                                                                                style="font-size: 16px; font-weight: 400; font-style: italic; height: fit-content;">
                                                                                {{ $lesson->title }}</h4>
                                                                        </div>
                                                                    </div>
                                                                    <div class="d-flex lessonData">
                                                                        <h4 vid = "{{ $lesson->url['path'] }}"
                                                                            locked = "{{ $lesson->locked && !$paied }}"
                                                                            class="playBtn"
                                                                            style="font-size: 20px; font-weight: 400; margin-left: 5.5px; padding: 7px; border-radius: 50%; color: black; border: 2px solid black; height: fit-content;">
                                                                            <i
                                                                                class="{{ $lesson->locked && !$paied ? 'fa fa-lock' : 'fa fa-play-circle-o' }}"></i>
                                                                        </h4>
                                                                        @if ((!$lesson->locked || $paied) && !empty($lesson->sourceFile['orginal']))
                                                                            <a href="{{ $lesson->sourceFile['path'] }}"
                                                                                class="sourceDownloadBtn"
                                                                                style="font-size: 20px; font-weight: 400; margin-left: 5.5px; padding: 7px; border-radius: 50%; color: black; border: 2px solid black; height: fit-content;"><i
                                                                                    class="fa fa-link"></i></a>
                                                                        @endif
                                                                    </div>
                                                                </li>
                                                            @endif
                                                        @endforeach
                                                    </ul>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                                @if (Session::has('commentStatus'))
                                    @if (session('commentStatus'))
                                        <script>
                                            swal('موفق', 'با تشکر بابت همراهی صمیمانه شما , نظر شما ثبت شد', 'success', {
                                                button: true,
                                                button: 'خواهش میکنم :)',
                                                timer: 5000
                                            });
                                        </script>
                                    @else
                                        <script>
                                            swal('ناموفق', 'متاسفانه مشکلی در ثبت نظر شما پیش آمد', 'error', {
                                                button: true,
                                                button: 'بعدا امتحان میکنم :(',
                                                timer: 5000
                                            });
                                        </script>
                                    @endif
                                @endif
                                <div class="p-3" id="instructor">
                                    <div class="col">
                                        <h4>نظرات</h4>
                                        @if (!empty(auth()->user()) && $paied && $courseData->comments->where('user_id', auth()->user()->id)->count() == 0)
                                            <form action="{{ route('sendComment') }}" method="POST"
                                                id="commentForm">
                                                @csrf
                                                <input type="hidden" name="course" value="{{ $courseData->id }}">
                                                <div class="input-group" id="rating">
                                                    <span class="input-group-text">
                                                        <div class="rating" id="postRating">
                                                            <input type="radio" name="rating" value="5"
                                                                id="5"><label for="5">☆</label>
                                                            <input type="radio" name="rating" value="4"
                                                                id="4"><label for="4">☆</label> <input
                                                                type="radio" name="rating" value="3"
                                                                id="3"><label for="3">☆</label> <input
                                                                type="radio" name="rating" value="2"
                                                                id="2"><label for="2">☆</label> <input
                                                                type="radio" name="rating" value="1"
                                                                id="1"><label for="1">☆</label>
                                                        </div>
                                                    </span>
                                                    <textarea name="text" style="max-width: 250px; min-height: 150px; max-height: 150px; font-size:15px;"
                                                        class="form-control" aria-label="With textarea" id="message" required></textarea>
                                                    <button class="btn btn-primary" type="submit">ارسال نظر</button>
                                                </div>
                                            </form>
                                        @endif
                                    </div>

                                    @if (empty($comments))
                                        <div class="instructor-bx justify-content-between">
                                            <h4 class="text-danger text-center">
                                                تا کنون نظری ارسال نشده است !
                                            </h4>
                                        </div>
                                    @else
                                        @foreach ($comments as $comment)
                                            <a href="{{ env('APP_URL') . '/profile/' . $comment->user->username }}"
                                                target="_blank">
                                                <div class="instructor-bx justify-content-between" dir="ltr">
                                                    <div
                                                        class="instructor-author position-relative d-flex justify-content-center">
                                                        <img src="{{ !empty($comment->user->profile['orginal']) ? $comment->user->profile['path'] : asset('assets/images/banner/office-desk-still-life.jpg') }}"
                                                            style="min-height: 85px;" alt="">
                                                        <ul class="cours-star"
                                                            style="position: absolute; top:8px; z-index: 100; transform: scale(.8)">
                                                            @for ($i = 1; $i <= 5; $i++)
                                                                <li
                                                                    class="{{ $i <= $comment->star ? 'active' : '' }}">
                                                                    <i class="fa fa-star"></i>
                                                                </li>
                                                            @endfor
                                                        </ul>
                                                    </div>
                                                    <div class="instructor-info w-75">
                                                        <h6>{{ $comment->user->name }} </h6>
                                                        <span class="mb-3 py-2"
                                                            style="border-bottom: .7px solid #b7b7b7">{{ $comment->user->skill }}</span>
                                                        <p class="m-b0 mt-3">{{ $comment->message }}</p>
                                                        @if ($courseData->teacher == auth()->user()->id || auth()->user()->admin || $comment->user_id == auth()->user()->id)
                                                            <a class="delCommentBtn my-3 btn outline radius-xl"
                                                                href="{{ route('dash') . '/deleteComment/' . $comment->id }}">حذف
                                                                نظر</a>
                                                            <style>
                                                                .delCommentBtn {
                                                                    background: white;
                                                                    color: red;
                                                                }

                                                                .delCommentBtn:hover {
                                                                    background: red;
                                                                    color: white;
                                                                    transform: scale(1.1);
                                                                }
                                                            </style>
                                                        @endif
                                                    </div>
                                                </div>
                                            </a>
                                        @endforeach
                                    @endif


                                </div>
                                <div class="" id="reviews">
                                    <h4>نمودار تحلیل نظرات</h4>

                                    <div class="review-bx">
                                        <div class="all-review text-center">
                                            <h2 class="rating-type">{{ $counter['comment']['avg'] }}</h2>
                                            <ul class="cours-star">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <li
                                                        class="{{ $i <= (int) $counter['comment']['avg'] ? 'active' : '' }}">
                                                        <i class="fa fa-star"></i>
                                                    </li>
                                                @endfor
                                            </ul>
                                            <span dir="rtl">{{ $counter['comment']['all'] . ' نظر' }}</span>
                                        </div>
                                        <div class="review-bar">
                                            @for ($i = 5; $i >= 1; $i--)
                                                <div class="bar-bx">
                                                    <div class="side">
                                                        <div dir="rtl" style="text-align: left;">
                                                            {{ $i }} ستاره</div>
                                                    </div>
                                                    <div class="middle">
                                                        <div class="bar-container">
                                                            <div class="bar-{{ $i }}"
                                                                style="{{ 'width :' . ($counter['comment']['star' . $i] * 100) / ($counter['comment']['all'] > 0 ? $counter['comment']['all'] : 1) . '% ;' }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="side right">
                                                        <div>{{ $counter['comment']['star' . $i] }}</div>
                                                    </div>
                                                </div>
                                            @endfor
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
    <script src="{{ asset('assets/vendors/magnific-popup/magnific-popup.js') }}"></script>
    <script src="{{ asset('assets/vendors/counter/waypoints-min.js') }}"></script>
    <script src="{{ asset('assets/vendors/counter/counterup.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/imagesloaded/imagesloaded.js') }}"></script>
    <script src="{{ asset('assets/vendors/masonry/masonry.js') }}"></script>
    <script src="{{ asset('assets/vendors/masonry/filter.js') }}"></script>
    <script src="{{ asset('assets/vendors/owl-carousel/owl.carousel.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.scroller.js') }}"></script>
    <script src="{{ asset('assets/js/contact.js') }}"></script>
    <script src="{{ asset('assets/js/video.js') }}"></script>
    <script>
        var courseDuration = 0;
        ChangeVideo("{{ $firstLesson }}")
    </script>
    <script>
        $('.playBtn').click(function(e) {
            $('.playBtn').css('background', 'white');
            $('.playBtn').css('color', 'black');
            if ($(this).attr('locked')) {
                swal('خطا', 'برای مشاهده این قسمت لازم است که دوره را تهیه نمایید', 'success', {
                    button: true,
                    button: 'باشه فهمیدم :)',
                    timer: 3000
                });
            } else {
                $(this).css('background', 'red');
                $(this).css('color', 'white');
                ChangeVideo($(this).attr('vid'));
            }
        });

        $('.playBtn').each(function() {
            var videoElement = document.createElement('video');
            var timer = setInterval(function() {
                if (videoElement.readyState === 4) {
                    courseDuration += videoElement.duration;
                    $('#duration').html(
                        `${Math.floor(courseDuration / 3600)} : ${Math.floor((courseDuration % 3600) / 60)} : ${Math.floor(courseDuration % 60)}`
                    );
                    clearInterval(timer);
                }
            }, 200);
            videoElement.src = $(this).attr('vid');
        });
    </script>
</body>
@endsection
