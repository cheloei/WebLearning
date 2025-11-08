@extends('layouts.admin.baseHtml')
@section('title', 'مدیریت دسته بندی ها')
@section('page')

    <!-- Modal -->
    <div class="modal fade" id="formModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="formModalLabel">دسته بندی</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" dir="rtl">
                    <form action="{{ route('addCategory') }}" id="categoryForm" method="post">
                        @csrf
                        <input type="hidden" name="category" id="category" value="">
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label" style="font-style: 14px; font-weight: 400;">پوستر</label>
                            <div class="col-sm-7">
                                <div id="posterViewer">
                                    <input type="file" accept="image/*" onchange="loadFile(event)" name="poster"
                                        id="poster" class="posterInput">
                                    <img id="output" />
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label" style="font-style: 14px; font-weight: 400;">نام</label>
                            <div class="col-sm-9">
                                <input class="form-control" type="text" name="name" placeholder="چیزی بنویسید..."
                                    id="name">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label" style="font-style: 14px; font-weight: 400;"></label>
                            <div class="col-sm-9 d-flex justify-content-center">
                                <button type="button" class="btn btn-secondary ms-2" data-bs-dismiss="modal">بستن</button>
                                <button type="submit" class="btn btn-primary me-2">ذخیره</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <div class="db-breadcrumb">
        <ul class="db-breadcrumb-list">
            <li><a href="{{ route('dash') }}"><i class="fa fa-home"></i>داشبورد</a></li>
            <li>ادمین</li>
            <li>دسته بندی ها</li>
        </ul>
    </div>
    <div class="row">
        <!-- Your Profile Views Chart -->
        <div class="col-lg-12 m-b30">
            <div class="widget-box">
                <div class="widget-inner">
                    @foreach ($categories as $category)
                        @php
                            $students = 0;
                            $comments = [
                                'count' => 0,
                                'total' => 0,
                            ];
                        @endphp
                        <div class="card-courses-list admin-courses justify-content-between">
                            <div class="card-courses-media">
                                <img src="{{ !empty($category->poster['path']) ? $category->poster['path'] : asset('assets/images/banner/office-desk-still-life.jpg') }}"
                                    alt="" />
                            </div>
                            <div class="card-courses-full-dec">
                                <div class="card-courses-title">
                                    <h4>{{ $category->name }}</h4>
                                </div>
                                <div class="card-courses-list-bx">
                                    <ul class="card-courses-view">
                                        <li class="card-courses-categories">
                                            <h5>تعداد دوره</h5>
                                            <h4>{{ $category->courses->count() }}</h4>
                                        </li>
                                        <li class="card-courses-categories">
                                            <h5>دانش آموز</h5>
                                            @foreach ($category->courses as $course)
                                                @php
                                                    $students += $course->students->where('status', '1')->count();
                                                @endphp
                                            @endforeach
                                            <h4>{{ $students }}</h4>
                                        </li>
                                        <li class="card-courses-review" dir="rtl">
                                            @foreach ($category->courses as $course)
                                                @php
                                                    $comments['count'] += 1;
                                                    $comments['total'] += $course->comments
                                                        ->where('status', '1')
                                                        ->avg('star');
                                                @endphp
                                            @endforeach

                                            <h5>{{ $comments['count'] }}</h5>
                                            <ul class="cours-star">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <li
                                                        class="{{ $comments['count'] > 0 ? (round($comments['total'] / $comments['count']) >= $i ? 'active' : '') : '' }}">
                                                        <i class="fa fa-star"></i>
                                                    </li>
                                                @endfor
                                            </ul>
                                        </li>
                                    </ul>
                                </div>
                                <div class="row card-courses-dec">
                                    <div class="col-md-12">
                                        <a href="#" class="btn red outline radius-xl "><i
                                                class="fa fa-stop-circle"></i></a>
                                        <a class="btn green radius-xl outline editBtn" category="{{ $category->id }}"
                                            categoryName="{{ $category->name }}"
                                            categoryPosterPath="{{ !empty($category->poster['path']) ? $category->poster['path'] : asset('assets/images/banner/office-desk-still-life.jpg') }}"
                                            categoryPosterOrginal="{{ $category->poster['orginal'] }}"
                                            data-bs-toggle="modal" data-bs-target="#formModal"><i
                                                class="fa fa-pencil"></i></a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    @endforeach
                    {{ $categories->onEachSide(3)->links('vendor.pagination.bootstrap-5') }}
                    <button data-bs-toggle="modal" data-bs-target="#formModal" class="btn button-sm radius-xl p-3"
                        style="position: fixed; bottom:10px; right:10px; font-size:18px;" id="newCategory">+</button>
                </div>
            </div>
        </div>
        <!-- Your Profile Views Chart END-->
    </div>
@endsection
@section('script')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.3.0/jquery.form.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <script>
        $(function() {
            $(document).ready(function() {
                $('#newCategory').click(function() {
                    document.querySelector('#posterViewer').style.backgroundImage = "url(" +
                        '{!! asset('assets/images/banner/office-desk-still-life.jpg') !!}' + ")";
                    $('#category').val(null);
                    $('#name').val(null);
                    $('#poster').val(null);
                });

                $('.editBtn').click(function(e) {
                    $('#category').val($(this).attr('category'));
                    $('#name').val($(this).attr('categoryName'));
                    $('#posterViewer').css('background-image', 'url(' + $(this).attr(
                        'categoryposterpath') + ')');
                });
                $('#categoryForm').ajaxForm({
                    beforeSend: function() {},
                    success: function(xhr) {
                        swal('موفق', 'دسته بندی مورد نظر با موفقیت ثبت شد', 'success', {
                            button: true,
                            button: 'ممنون :)',
                            timer: 3000
                        });
                        setTimeout(() => {
                            window.location.reload();
                        }, 3000);
                    },
                    error: function(xhr) {
                        console.log(xhr);
                        swal('خطا', 'مشکلی پیش آمده', 'error', {
                            button: true,
                            button: 'فهمیدم',
                            timer: 3000
                        });
                    }
                });
            });
        });

        var loadFile = function(event) {
            var reader = new FileReader();
            reader.onload = function() {
                var fileUploadButton = document.querySelector('#posterViewer').style.backgroundImage = "url(" +
                    reader.result + ")";
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
@endsection
