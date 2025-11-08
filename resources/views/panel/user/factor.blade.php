@extends('layouts.admin.baseHtml')
@section('title', 'فاکتور ها')
@section('head')
    <style>
        tr * {
            text-align: center;
        }
    </style>
@endsection
@section('page')
    <script></script>
    <div class="db-breadcrumb d-flex flex-row-reverse justify-content-between">
        <h4 class="breadcrumb-title">فاکتور های شما</h4>
        <ul class="db-breadcrumb-list">
            <li><a href="{{ route('dash') }}"><i class="fa fa-home"></i>داشبورد</a></li>
            <li>فاکتور</li>
        </ul>
    </div>

    <div class="container-fluid col-lg-9 col-md-8 col-sm-12">
        <div class="table-responsive">
            <table class="table table-dark align-middle" dir="rtl">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">قیمت</th>
                        <th scope="col">سهم شما</th>
                        <th scope="col">سهم شرکت</th>
                        <th scope="col">نوع</th>
                        <th scope="col">وضعیت پرداخت</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $id = 0;
                        $totalPrice = 0;
                    @endphp
                    @foreach ($assets as $asset)
                        @php
                            $id++;
                            if ($asset->user_id != auth()->user()->id && $asset->paymented['orginal'] == 0) {
                                $totalPrice += $asset->price;
                            }
                        @endphp
                        <tr
                            class="table-{{ $asset->paymented['orginal'] == 0 ? 'secondary' : ($asset->paymented['orginal'] == 1 ? 'success' : '') }}">
                            <th scope="row">{{ $id }}</th>
                            <td>{{ $asset->price }}</td>
                            <td>{{ $asset->user_id != auth()->user()->id ? $asset->price - $asset->price * (10 / 100) : '---' }}
                            </td>
                            <td>{{ $asset->user_id != auth()->user()->id ? $asset->price - $asset->price * (90 / 100) : '---' }}
                            </td>
                            <td>{{ $asset->user_id == auth()->user()->id ? 'خرید' : 'فروش' }}</td>
                            <td>{{ $asset->paymented['text'] }}</td>
                        </tr>
                    @endforeach
                    <tr class="table-dark">
                        <th scope="row">{{ $id + 1 }}</th>
                        <td>{{ $totalPrice }}</td>
                        <td>{{ $totalPrice - $totalPrice * (10 / 100) }}</td>
                        <td>{{ $totalPrice - $totalPrice * (90 / 100) }}</td>
                        <td>جمع درآمد شما</td>
                        <td>{{ $totalPrice > 200000 ? 'در صف پرداخت' : ' درآمد شما هنوز به حد مجاز ( 200 هزار تومان ) نرسیده است' }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
