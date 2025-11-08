@extends('layouts.admin.baseHtml')
@section('title', 'مدیریت کتاب')
@section('head')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
@section('page')

    <div class="container mt-5">
        <div class="row">
            <form id="bookDetailes" class="edit-profile m-b30" method="POST" action="{{ route('bookDetailes') }}"
                enctype="multipart/form-data">
                @csrf
                <div class="">
                    <div class="form-group row" id="errorBox">
                        <label class="col-sm-2 col-form-label"></label>
                        <div class="col-sm-7">
                            <div class="alert alert-danger" role="alert">
                                <ul id="errorList"></ul>
                            </div>
                        </div>
                    </div>
                    <input type="text" name="book" value="{{ !empty($book) ? $book->id : '' }}" hidden>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">پوستر</label>
                        <div class="col-sm-7">
                            <div id="posterViewer">
                                <input type="file" accept="image/*" onchange="loadFile(event)" name="poster"
                                    id="poster" class="posterInput">
                                <img id="output" />
                            </div>
                            @if (!empty($book))
                                <style>
                                    #posterViewer {
                                        background-image: url("{{ !empty($book->poster['orginal']) ? $book->poster['path'] : asset('assets/images/banner/office-desk-still-life.jpg') }}")
                                    }
                                </style>
                            @else
                                <style>
                                    #posterViewer {
                                        background-image: url("{{ asset('assets/images/banner/office-desk-still-life.jpg') }}")
                                    }
                                </style>
                            @endif
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">نام کتاب</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="text" name="title" placeholder="چیزی بنویسید..."
                                value="{{ !empty($book) ? $book->name : old('title') }}" id="name">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">توضیحات</label>
                        <div class="col-sm-7">
                            <textarea rows="3" cols="5" class="form-control" type="text" name="description"
                                placeholder="چیزی بنویسید..." id="description">{{ !empty($book) ? $book->description : old('shortDescription') }}</textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">فایل کتاب</label>
                        <div class="col-sm-7" style="height: 300px;">
                            <div class="input-group">
                                <span class="input-group-text col-2 bg-black text-white" style="height:300px;">
                                    <input class="form-control w-100 h-100" accept=".pdf" type="file" id="pdf"
                                        style="opacity: 0;" name="pdf" onchange="loadPdf(event);">
                                </span>
                                <embed id="pdfPreview" type="application/pdf" class="col-10 border"
                                    style="width: 350px; height:300px;">
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">سطح مطالب کتاب</label>
                        <div class="col-sm-7">
                            <select name="level" class="form-select"
                                value="{{ !empty($book) ? $book->level : old('level') }}" id="level">
                                <option {{ !empty($book) && $book->level == 'مقدماتی' ? 'selected' : '' }}
                                    value="1">مقدماتی</option>
                                <option {{ !empty($book) && $book->level == 'متوسط' ? 'selected' : '' }} value="2">
                                    متوسط</option>
                                <option {{ !empty($book) && $book->level == 'پیشرفته' ? 'selected' : '' }}
                                    value="3">پیشرفته</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">زبان</label>
                        <div class="col-sm-7">
                            <select name="lang" class="form-select" value="2" id="lang">
                                <option {{ !empty($book) && $book->language['orginal'] == '1' ? 'selected' : '' }}
                                    value="1">فارسی</option>
                                <option {{ !empty($book) && $book->language['orginal'] == '2' ? 'selected' : '' }}
                                    value="2">انگلیسی</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">دسته بندی</label>
                        <div class="col-sm-7">
                            <select name="category" class="form-select"
                                value="{{ !empty($book) ? $book->category['id'] : old('category') }}" id="category">
                                @foreach ($categories as $category)
                                    <option {{ !empty($book) && $book->category == "$category->id" ? 'selected' : '' }}
                                        value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label" style="font-size: 14px; font-weight: 400;">درصد آپلود</label>
                        <div class="col-sm-7">
                            <div class="progress">
                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-dark"
                                    role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                                    style="width: 0%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="seperator"></div>

                    <div class="">
                        <div class="">
                            <div class="row">
                                <div class="col-sm-2">
                                </div>
                                <div class="col-sm-7 d-flex justify-content-between">
                                    <button type="submit" class="btn">ثبت</button>
                                    <a href="{{ route('dash') }}" class="btn-secondry">بازگشت</a>
                                </div>
                            </div>
                        </div>
                    </div>
            </form>
        </div>

    </div>
@endsection
@section('script')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.3.0/jquery.form.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <script>
        $(function() {
            $(document).ready(function() {
                $('#errorBox').hide();

                $('#bookDetailes').ajaxForm({
                    beforeSubmit: function(xhr, jqForm, options) {
                        $('.action-btn').hide();
                        var percentage = '0';
                    },
                    uploadProgress: function(event, position, total, percentComplete) {
                        var percentage = percentComplete;
                        $('.progress .progress-bar').css("width", percentage + '%', function() {
                            return $(this).attr("aria-valuenow", percentage) + "%";
                        })
                        $('.progress .progress-bar').html(percentage + '%');
                    },
                    success: function(xhr) {
                        swal('موفق', 'ذخیره سازی با موفقیت انجام شد', 'success', {
                            button: true,
                            button: 'فهمیدم',
                            timer: 3000
                        });
                        setTimeout(function() {
                            window.location = document.referrer;
                        }, 3000);
                    },
                    error: function(xhr) {
                        swal('ناموفق', ' متاسفانه ذخیره سازی با مشکل روبرو شد', 'error', {
                            button: true,
                            button: 'فهمیدم',
                            timer: 3000
                        });
                        console.log(xhr);
                        $('#errorList').empty();
                        Object.keys(xhr.responseJSON.errors)
                            .forEach(element => {
                                $('#' + element).addClass("is-invalid");
                                $('#errorList').append("<li>" + xhr.responseJSON.errors[
                                    element] + "</li>")
                            });
                        $('#errorBox').show();
                    }
                });

            });
        });
    </script>
    <script>
        var loadFile = function(event) {
            var reader = new FileReader();
            reader.onload = function() {
                var fileUploadButton = document.querySelector('#posterViewer').style.backgroundImage = "url(" +
                    reader.result + ")";
            }
            reader.readAsDataURL(event.target.files[0]);
        }
        var loadPdf = function(event) {
            var fileUploadButton = document.querySelector('#pdfPreview').src = URL.createObjectURL(event.target.files[
                0]);
        }
        var loadPdfUrl = function(url) {
            var fileUploadButton = document.querySelector('#pdfPreview').src = url;
        }
    </script>
    @if (!empty($book))
        <script>
            loadPdfUrl("{!! $book->pdf['path'] !!}");
        </script>
    @endif
@endsection
