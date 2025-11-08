@extends('layouts.admin.baseHtml')
@section('title', 'اعلانات')
@section('page')
    <div class="db-breadcrumb">
        <ul class="db-breadcrumb-list">
            <li><a href="{{ route('dash') }}"><i class="fa fa-home"></i>داشبورد</a></li>
            <li>اعلانات</li>
        </ul>
    </div>
    <div class="row">
        <!-- Your Profile Views Chart -->
        <div class="col-lg-12 m-b30">
            <div class="widget-box">
                <div class="widget-inner">
                    <div class="noti-box-list">
                        <ul dir="rtl" class="row row-cols-lg-4">
                            @foreach ($events as $event)
                                <li class="notficationBox d-flex flex-row-reverse justify-content-between"
                                    title="{{ $event->title }}" message="{{ $event->text }}">
                                    <span
                                        class="notification-icon {{ $event->system ? 'dashbg-primary' : 'dashbg-green' }}">
                                        <i class="fa fa-bell"></i>
                                    </span>
                                    <span class="notification-text">
                                        <span>{{ $event->title }}</span>
                                    </span>
                                    <span class="notification-time">
                                        <a class="fa fa-eye"></a>
                                        <span> {{ $event->created_at }}</span>
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    {{ $events->onEachSide(3)->links('vendor.pagination.bootstrap-5') }}
                </div>
            </div>
        </div>
        <!-- Your Profile Views Chart END-->
    </div>
@endsection
@section('script')
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script>
        $(function() {
            $(document).ready(function() {
                $('.notficationBox').click(function() {
                    swal($(this).attr('title'), $(this).attr('message'), 'info', {
                        button: true,
                        button: 'آهان'
                    });
                });
            });
        });
    </script>
@endsection
