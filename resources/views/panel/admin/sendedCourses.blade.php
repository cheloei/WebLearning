@extends('layouts.admin.baseHtml')
@section('title', 'دوره های منتظر تایید')

@section('page')
    @if (Session::exists('targetBack'))
        <script>
            swal('موفق', 'عملیات با موفقیت انجام شد', 'success', {
                button: true,
                button: 'ممنون',
                timer: 3000
            });
        </script>
    @endif
    <div class="db-breadcrumb d-flex flex-row-reverse justify-content-between">
        <h4 class="breadcrumb-title">دوره های در انتظار تایید</h4>
        <ul class="db-breadcrumb-list">
            <li><a href="{{ route('dash') }}"><i class="fa fa-home"></i>داشبورد</a></li>
            <li>ادمین</li>
            <li>منتظر تایید</li>
        </ul>
    </div>
    <div class="container-fluid col-lg-9 col-md-8 col-sm-12">
        <div class="row flex-row-reverse">
            @foreach ($courses as $course)
                @if ($course->course->status == 2 || $course->course->status == 5)
                    <div class="col-md-4 col-lg-3 col-sm-6 m-b30">
                        <div class="cours-bx">
                            <h4 class="bg-white text-center text-black p-2 mb-0"><a
                                    style="border-radius: 2px;">{{ $course->course->newLevel['text'] }}</a></h4>
                            <div class="action-box">
                                <img src="{{ !empty($course->course->newPoster['orginal']) ? $course->course->newPoster['path'] : asset('assets/images/banner/office-desk-still-life.jpg') }}" alt="">
                            </div>
                            <div class="info-bx text-center">
                                <h5><a target="_blank"
                                        href="{{ route('courses') . '/' . $course->course->id }}">{{ $course->course->newTitle }}</a>
                                </h5>
                                <span><a target="_blank"
                                        href="{{ route('courses') . '?category=' . $course->course->newCategory['id'] }}">{{ $course->course->newCategory['name'] }}</a></span>
                            </div>
                            <div class="bg-white p-2 mb-0 col-sm-12 d-flex justify-content-around">
                                <a href="{{ route('dash') . '/admin/ok/course/' . $course->course->id }}"
                                    class="btn green outline radius-xl "><i class="fa fa-check"></i></a>
                                <a href="{{ route('courseDetailesForm') . '/' . $course->course->id }}"
                                    class="btn blue radius-xl outline"><i class="fa fa-pencil"></i></a>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
@endsection
