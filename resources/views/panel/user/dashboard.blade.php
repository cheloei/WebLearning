@extends('layouts.admin.baseHtml')
@section('title', 'پنل کاربری')


@section('page')
    <div class="db-breadcrumb d-flex flex-row-reverse justify-content-between">
        <h4 class="breadcrumb-title">داشبورد</h4>
        <ul class="db-breadcrumb-list">
            <li><a href="#"><i class="fa fa-home"></i>خانه</a></li>
            <li>داشبورد</li>
        </ul>
    </div>
    <!-- Card -->
    <div class="row">
        <div class="col-md-6 col-lg-3 col-xl-3 col-sm-6 col-12">
            <div class="widget-card widget-bg1">
                <div class="wc-item">
                    <h4 class="wc-title">
                        درآمد شما
                    </h4>
                    <span class="wc-stats" dir="rtl">
                        <span class="counter">{{ $courses['teaching']['profit']['profit'] }}</span> تومان
                    </span>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 col-xl-3 col-sm-6 col-12">
            <div class="widget-card widget-bg2">
                <div class="wc-item">
                    <h4 class="wc-title">
                        دوره های در حال یادگیری
                    </h4>
                    <span class="wc-stats counter">
                        {{ $courses['learning']['count'] }}
                    </span>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 col-xl-3 col-sm-6 col-12">
            <div class="widget-card widget-bg3">
                <div class="wc-item">
                    <h4 class="wc-title">
                        میانگین امتیاز
                    </h4>
                    <span class="wc-stats counter">
                        {{ $courses['teaching']['stars']['avg'] }}
                    </span>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 col-xl-3 col-sm-6 col-12">
            <div class="widget-card widget-bg4">
                <div class="wc-item">
                    <h4 class="wc-title">
                        دانشجویان شما
                    </h4>
                    <span class="wc-stats counter">
                        {{ $courses['teaching']['students']['count'] }}
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- Card END -->
    <div class="row">
        <!-- Your Profile Views Chart -->
        <div class="col-lg-8 m-b30">
            <div class="widget-box">
                <div class="wc-title">
                    <h4>نمودار فروش </h4>
                </div>
                <div class="widget-inner">
                    <canvas id="chart" width="100" height="45"></canvas>
                </div>
            </div>
        </div>
        <!-- Your Profile Views Chart END-->
        <div class="col-lg-4 m-b30">
            <div class="widget-box">
                <div class="wc-title">
                    <h4>اعلانات اخیر</h4>
                </div>
                <div class="widget-inner">
                    <div class="noti-box-list">
                        <ul dir="rtl">
                            @foreach ($events as $event)
                                <li title="{{ $event->title }}" message="{{ $event->text }}"
                                    class="notficationBox d-flex flex-row-reverse justify-content-between">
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
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <!-- External JavaScripts -->
    <script src="{{ asset('assets/admin/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/bootstrap/js/popper.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/bootstrap-select/bootstrap-select.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/bootstrap-touchspin/jquery.bootstrap-touchspin.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/magnific-popup/magnific-popup.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/counter/waypoints-min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/counter/counterup.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/imagesloaded/imagesloaded.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/masonry/masonry.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/masonry/filter.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/owl-carousel/owl.carousel.js') }}"></script>
    <script src='{{ asset('assets/admin/vendors/scroll/scrollbar.min.js') }}'></script>
    <script src="{{ asset('assets/admin/vendors/chart/chart.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/admin.js') }}"></script>
    <script src='{{ asset('assets/admin/vendors/calendar/moment.min.js') }}'></script>
    <script src='{{ asset('assets/admin/vendors/calendar/fullcalendar.js') }}'></script>
    <script>
        $(document).ready(function() {

            $('.notficationBox').click(function() {
                swal($(this).attr('title'), $(this).attr('message'), 'info', {
                    button: true,
                    button: 'آهان'
                });
            });

            var checkSelectorExistence = function(selectorName) {
                if (jQuery(selectorName).length > 0) {
                    return true;
                } else {
                    return false;
                }
            };

            if (!checkSelectorExistence('#chart')) {
                return;
            }
            Chart.defaults.global.defaultFontFamily = "rubik";
            Chart.defaults.global.defaultFontColor = '#999';
            Chart.defaults.global.defaultFontSize = '12';

            var ctx = document.getElementById('chart').getContext('2d');

            var chart = new Chart(ctx, {
                type: 'line',

                // The data for our dataset
                data: {
                    labels: JSON.parse('{!! json_encode($courses['teaching']['profit']['chart']['tabs']) !!}'),
                    // Information about the dataset
                    datasets: [{
                        label: "فروش (تومان) ",
                        backgroundColor: 'rgba(0,0,0,0.05)',
                        borderColor: '#4c1864',
                        borderWidth: "3",
                        data: JSON.parse('{!! json_encode($courses['teaching']['profit']['chart']['data']) !!}'),
                        pointRadius: 4,
                        pointHoverRadius: 4,
                        pointHitRadius: 10,
                        pointBackgroundColor: "#fff",
                        pointHoverBackgroundColor: "#fff",
                        pointBorderWidth: "3",
                        count: 25000
                    }]
                },

                // Configuration options
                options: {

                    layout: {
                        padding: 0,
                    },

                    legend: {
                        display: false
                    },
                    title: {
                        display: false
                    },

                    scales: {
                        yAxes: [{
                            scaleLabel: {
                                display: false
                            },
                            gridLines: {
                                borderDash: [6, 6],
                                color: "#ebebeb",
                                lineWidth: 1,
                            },
                            ticks: {
                                min: 0,
                                stepSize: 10000,
                            }
                        }],
                        xAxes: [{
                            scaleLabel: {
                                display: false
                            },
                            gridLines: {
                                display: false
                            },
                        }],
                    },

                    tooltips: {
                        backgroundColor: '#333',
                        titleFontSize: 12,
                        titleFontColor: '#fff',
                        bodyFontColor: '#fff',
                        bodyFontSize: 12,
                        displayColors: false,
                        xPadding: 10,
                        yPadding: 10,
                        intersect: false
                    }
                },
            });
        });
    </script>
@endsection
