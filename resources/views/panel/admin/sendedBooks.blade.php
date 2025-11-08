@extends('layouts.admin.baseHtml')
@section('title', 'کتاب های ارسال شده')
@section('page')
    <div class="db-breadcrumb">
        <ul class="db-breadcrumb-list">
            <li><a href="{{ route('dash') }}"><i class="fa fa-home"></i>داشبورد</a></li>
            <li>ادمین</li>
            <li>کتاب های ارسال شده</li>
        </ul>
    </div>
    @if (Session::exists('targetBack'))
        <script>
            swal('موفق', 'عملیات با موفقیت انجام شد', 'success', {
                button: true,
                button: 'ممنون',
                timer: 3000
            });
        </script>
    @endif
    <div class="row">
        <!-- Your Profile Views Chart -->
        <div class="col-lg-12 m-b30">
            <div class="widget-box">
                <div class="widget-inner">
                    @foreach ($books as $book)
                        <div class="card-courses-list admin-courses justify-content-between">
                            <div class="card-courses-media">
                                <img src="{{ !empty($book->poster['orginal']) ? $book->poster['path'] : asset('assets/images/banner/office-desk-still-life.jpg') }}"
                                    alt="" />
                            </div>
                            <div class="card-courses-full-dec">
                                <div class="card-courses-title">
                                    <h4>{{ $book->title }}</h4>
                                </div>
                                <div class="card-courses-list-bx">
                                    <ul class="card-courses-view">
                                        <li class="card-courses-categories">
                                            <h5>دسته بندی</h5>
                                            <h4>{{ $book->category['name'] }}</h4>
                                        </li>
                                        <li class="card-courses-review">
                                            <h5>{{ $book->comments->where('status', '1')->count() }}</h5>
                                            <ul class="cours-star" dir="rtl">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <li
                                                        class="{{ round($book->comments->where('status', '1')->avg('star')) >= $i ? 'active' : '' }}">
                                                        <i class="fa fa-star"></i>
                                                    </li>
                                                @endfor
                                            </ul>
                                        </li>
                                    </ul>
                                </div>
                                <div class="row card-courses-dec">
                                    <div class="col-md-12">
                                        @if (!empty($book->pdf['orginal']))
                                            <a href="{{ route('dash') . '/admin/okBook/' . $book->id }}"
                                                class="btn outline radius-xl green">
                                                <i class="fa fa-check"></i></a>
                                        @endif
                                        <a href="{{ route('bookDetailesForm') . '/' . $book->id }}"
                                            class="btn blue radius-xl outline"><i class="fa fa-pencil"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    {{ $books->onEachSide(3)->links('vendor.pagination.bootstrap-5') }}
                </div>
            </div>
        </div>
        <!-- Your Profile Views Chart END-->
    </div>
@endsection
