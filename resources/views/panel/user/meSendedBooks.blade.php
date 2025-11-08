@extends('layouts.admin.baseHtml')
@section('title', 'کتاب های ارسال شده')
@section('page')
    <div class="db-breadcrumb">
        <ul class="db-breadcrumb-list">
            <li><a href="{{ route('dash') }}"><i class="fa fa-home"></i>داشبورد</a></li>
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
                                        <li class="card-courses-stats">
                                            <h1
                                                class="button-sm radius-xl border {{ $book->status == 0 || $book->status == 2 ? 'text-warning border-warning' : ($book->status == 1 ? 'text-success border-success' : '') }}">
                                                {{ $book->status == 0 ? 'پیش نویس' : ($book->status == 1 ? 'منتشر شده' : ($book->status == 2 ? 'منتظر تایید' : '')) }}
                                            </h1>
                                        </li>
                                    </ul>
                                </div>
                                <div class="row card-courses-dec">
                                    <div class="col-md-12">
                                        @if (!empty($book->pdf['orginal']) && $book->status != '1')
                                            <a href="{{ route('dash') . '/operateMeSendedBooks/' . ($book->status == 0 ? 'send' : 'cancle' ) . '/' . $book->id }}"
                                                class="btn outline radius-xl {{ $book->status == 0 ? 'green' :  'red' }}">
                                                <i
                                                    class="{{ $book->status == 0 ? 'fa fa-check' : 'fa fa-close' }}"></i></a>
                                        @endif
                                        <a href="{{ route('dash') . '/operateMeSendedBooks/delete/' . $book->id }}"
                                            class="btn red radius-xl outline"><i class="fa fa-trash-o"></i></a>
                                        <a href="{{ route('bookDetailesForm') . '/' . $book->id }}"
                                            class="btn blue radius-xl outline"><i class="fa fa-pencil"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    {{ $books->onEachSide(3)->links('vendor.pagination.bootstrap-5') }}
                    <a href="{{ route('bookDetailesForm') }}" class="btn button-sm radius-xl p-3"
                        style="position: fixed; bottom:10px; right:10px; font-size:18px;">+</a>
                </div>
            </div>
        </div>
        <!-- Your Profile Views Chart END-->
    </div>
@endsection
