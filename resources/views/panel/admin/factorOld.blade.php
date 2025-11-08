@extends('layouts.admin.baseHtml')
@section('title', 'فاکتور های بایگانی شده')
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
        <h4 class="breadcrumb-title">فاکتور های بایگانی</h4>
        <ul class="db-breadcrumb-list">
            <li><a href="{{ route('dash') }}"><i class="fa fa-home"></i>داشبورد</a></li>
            <li>ادمین</li>
            <li>فاکتور</li>
            <li>بایگانی</li>
        </ul>
    </div>

    <div class="container-fluid col-lg-9 col-md-8 col-sm-12">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle" dir="rtl">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">نام مدرس</th>
                        <th scope="col">ایمیل مدرس</th>
                        <th scope="col">شماره کارت</th>
                        <th scope="col">کل فروش</th>
                        <th scope="col">سهم مدرس</th>
                        <th scope="col">سهم شرکت</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $id = 0;
                    @endphp
                    @foreach (array_keys($data['profit']) as $key)
                        @php
                            $id++;
                        @endphp
                        <tr class="table-secondary">
                            <th scope="row">{{ $id }}</th>
                            <td>{{ $data['teacher'][$key]->name }}</td>
                            <td>{{ $data['teacher'][$key]->email }}</td>
                            <td>{{ $data['teacher'][$key]->cardDigit }}</td>
                            <td>{{ $data['profit'][$key] }}</td>
                            <td>{{ $data['profit'][$key] - $data['profit'][$key] * (10 / 100) }}</td>
                            <td>{{ $data['profit'][$key] - $data['profit'][$key] * (90 / 100) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
