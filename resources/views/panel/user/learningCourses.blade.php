@extends('layouts.admin.baseHtml')
@section('title', 'در حال یادگیری')

@section('page')
    <div class="db-breadcrumb d-flex flex-row-reverse justify-content-between">
        <h4 class="breadcrumb-title">دوره های در حال یادگیری</h4>
        <ul class="db-breadcrumb-list">
            <li><a href="{{ route('dash') }}"><i class="fa fa-home"></i>داشبورد</a></li>
            <li>در حال یادگیری</li>
        </ul>
    </div>

    <div class="container-fluid col-lg-9 col-md-8 col-sm-12">
        <div class="row flex-row-reverse">
            @foreach ($courses as $asset)
                <div class="col-md-4 col-lg-3 col-sm-6 m-b30">
                    <div class="cours-bx">
                        <h4 class="bg-white text-center text-black p-2 mb-0"><a style="border-radius: 2px;">{{$asset->course->level}}</a></h4>
                        <div class="action-box">
                            <img src="{{ !empty($asset->course->poster['orginal']) ? $asset->course->poster['path'] : asset('assets/images/banner/office-desk-still-life.jpg') }}" alt="">
                            <a target="_blank" href="{{route('courses') . '/' . $asset->course->id}}" class="btn">مشاهده</a>
                        </div>
                        <div class="info-bx text-center">
                            <h5><a target="_blank" href="{{route('courses') . '/' . $asset->course->id}}">{{$asset->course->title}}</a></h5>
                            <span><a target="_blank" href="{{ route('courses') .'?category='. $asset->course->category['id']}}">{{$asset->course->category['name']}}</a></span>
                        </div>
                    </div>
                </div>
            @endforeach
            {{ $courses->onEachSide(3)->links('vendor.pagination.bootstrap-5') }}
        </div>
    </div>
@endsection
