@extends('layouts.admin.baseHtml')
@section('title', 'دوره های تدریس شده')
@section('page')
    <div class="db-breadcrumb">
        <ul class="db-breadcrumb-list">
            <li><a href="{{ route('dash') }}"><i class="fa fa-home"></i>داشبورد</a></li>
            <li>تدریس شده</li>
        </ul>
    </div>
    <div class="row">
        <!-- Your Profile Views Chart -->
        @if (Session::exists('targetBack'))
        <script>
            swal('موفق', 'عملیات با موفقیت انجام شد', 'success', {
                button: true,
                button: 'ممنون',
                timer: 3000
            });
        </script>
    @endif

        <div class="col-lg-12 m-b30">
            <div class="widget-box">
                <div class="widget-inner">
                    @foreach ($courses as $course)
                        <div class="card-courses-list admin-courses justify-content-between">
                            <div class="card-courses-media">
                                <img src="{{ !empty($course->newPoster['orginal']) ? $course->newPoster['path'] : asset('assets/images/banner/office-desk-still-life.jpg') }}" alt="" />
                            </div>
                            <div class="card-courses-full-dec">
                                <div class="card-courses-title">
                                    <h4>{{ $course->newTitle }}</h4>
                                </div>
                                <div class="card-courses-list-bx">
                                    <ul class="card-courses-view">
                                        <li class="card-courses-categories">
                                            <h5>دسته بندی</h5>
                                            <h4>{{ $course->newCategory['name'] }}</h4>
                                        </li>
                                        <li class="card-courses-categories">
                                            <h5>دانش آموز</h5>
                                            <h4>{{ $course->students->where('status', '1')->count() }}</h4>
                                        </li>
                                        <li class="card-courses-review">
                                            <h5>{{ $course->comments->where('status', '1')->count() }}</h5>
                                            <ul class="cours-star" dir="rtl">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <li
                                                        class="{{ round($course->comments->where('status', '1')->avg('star')) >= $i ? 'active' : '' }}">
                                                        <i class="fa fa-star"></i>
                                                    </li>
                                                @endfor
                                            </ul>
                                        </li>
                                        <li class="card-courses-stats">
                                            <h1
                                                class="button-sm radius-xl border {{ $course->status == 0 || $course->status == 4 ? 'text-warning border-warning' : ($course->status == 1 ? 'text-success border-success' : ($course->status == 2 || $course->status == 5 ? 'text-warning border-warning' : 'text-danger border-danger')) }}">
                                                {{ $course->status == 0 || $course->status == 4 ? 'پیش نویس' : ($course->status == 1 ? 'منتشر شده' : ($course->status == 2 || $course->status == 5 ? 'منتظر تایید' : 'غیرفعال')) }}
                                            </h1>
                                        </li>
                                        <li class="card-courses-price">
                                            <del style="color: red;">{{ $course->newDescount > 0 ? $course->newPrice : '' }}</del>
                                            <h6 dir="rtl" style="font-size : 13px; color : #6fc341;">
                                                {{ ($course->newDescount > 0 ? round($course->newPrice - $course->newPrice * ($course->newDescount / 100)) : $course->newPrice) . ' تومان' }}
                                            </h6>
                                        </li>
                                    </ul>
                                </div>
                                <div class="row card-courses-dec">
                                    <div class="col-md-12">
                                        @if ($course->tempLessons->where('type', '2')->count() > 0)
                                            <a href="{{ route('dash') . '/operateTeachingCourse/' . ($course->status == 0 || $course->status == 4 ? 'send' : ($course->status == 1 || $course->status == 3 ? 'forget' : 'cancle')) . '/' . $course->id }}"
                                                class="btn outline radius-xl {{ $course->status == 0 ? 'green' : ($course->status == 1 ? 'red' : ($course->status == 2 ? 'red' : 'green')) }}">
                                                <i
                                                    class="{{ $course->status == 0 || $course->status == 4 ? 'fa fa-check' : ($course->status == 1 || $course->status == 3 ? 'fa fa-power-off' : ($course->status == 2 || $course->status == 5 ? 'fa fa-close' : '')) }}"></i></a>
                                        @endif
                                        <a href="{{ route('courseDetailesForm') . '/' . $course->id }}"
                                            class="btn blue radius-xl outline"><i class="fa fa-pencil"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    {{ $courses->onEachSide(3)->links('vendor.pagination.bootstrap-5') }}
                    <a href="{{ route('courseDetailesForm') }}" class="btn button-sm radius-xl p-3"
                        style="position: fixed; bottom:10px; right:10px; font-size:18px;">+</a>
                </div>
            </div>
        </div>
        <!-- Your Profile Views Chart END-->
    </div>
@endsection
