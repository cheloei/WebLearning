@extends('layouts.admin.baseHtml')
@section('title', 'مدیریت دوره')
@section('head')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
@section('page')

    <div class="container mt-5">
        <div class="row">
            <form id="courseDetailes" class="edit-profile m-b30" method="POST" action="{{ route('courseDetailes') }}"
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
                    <input type="text" name="course" value="{{ !empty($course) ? $id : '' }}" hidden>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">پوستر</label>
                        <div class="col-sm-7">
                            <div id="posterViewer">
                                <input type="file" accept="image/*" onchange="loadFile(event)" name="poster"
                                    id="poster" class="posterInput">
                                <img id="output" />
                            </div>
                            @if (!empty($course))
                                <style>
                                    #posterViewer {
                                        background-image: url("{{ !empty($course->newPoster['orginal']) ? $course->newPoster['path'] : asset('assets/images/banner/office-desk-still-life.jpg') }}")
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
                        <label class="col-sm-2 col-form-label">عنوان</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="text" name="title" placeholder="چیزی بنویسید..."
                                value="{{ !empty($course) ? $course->newTitle : old('title') }}" id="title">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">توضیحات کوتاه</label>
                        <div class="col-sm-7">
                            <textarea rows="3" cols="5" class="form-control" type="text" name="shortDescription"
                                placeholder="چیزی بنویسید..." id="shortDescription">{{ !empty($course) ? $course->newShortDescription : old('shortDescription') }}</textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">توضیحات بلند</label>
                        <div class="col-sm-7">
                            <textarea rows="3" cols="5" class="form-control" type="text" name="longDescription"
                                placeholder="چیزی بنویسید..." id="longDescription">{{ !empty($course) ? $course->newLongDescription : old('longDescription') }}</textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">قیمت (تومان)</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="text" name="price" placeholder="چیزی بنویسید..."
                                value="{{ !empty($course) ? $course->newPrice : old('price') }}" id="price">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">تخفیف (درصد)</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="text" name="descount" placeholder="چیزی بنویسید..."
                                value="{{ !empty($course) ? $course->newDescount : old('descount') }}" id="descount">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">پیش نیاز ها (به صورت خط به خط بنویسید)</label>
                        <div class="col-sm-7">
                            <textarea rows="3" cols="5" class="form-control" type="text" name="required"
                                placeholder="چیزی بنویسید..." id="required">{{ !empty($course) ? $course->newRequired['text'] : old('required') }}</textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">جامعه هدف (به صورت خط به خط بنویسید)</label>
                        <div class="col-sm-7">
                            <textarea rows="3" cols="5" class="form-control" type="text" name="target" placeholder="چیزی بنویسید..."
                                id="target">{{ !empty($course) ? $course->newTarget['text'] : old('target') }}</textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">سطح دوره</label>
                        <div class="col-sm-7">
                            <select name="level" class="form-select">
                                <option {{ !empty($course) && $course->newLevel == 'مقدماتی' ? 'selected' : '' }} value="1">مقدماتی</option>
                                <option {{ !empty($course) && $course->newLevel == 'متوسط' ? 'selected' : '' }} value="2">متوسط</option>
                                <option {{ !empty($course) && $course->newLevel == 'پیشرفته' ? 'selected' : '' }} value="3">پیشرفته</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">زبان</label>
                        <div class="col-sm-7">
                            <select name="lang" class="form-select" id="lang">
                                <option {{ !empty($course) && $course->newLanguage['orginal'] == '1' ? 'selected' : '' }} value="1">فارسی</option>
                                <option {{ !empty($course) && $course->newLanguage['orginal'] == '2' ? 'selected' : '' }} value="2">انگلیسی</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">دسته بندی</label>
                        <div class="col-sm-7">
                            <select name="category" class="form-select">
                                @foreach ($categories as $category)
                                    <option {{ !empty($course) && $course->newCategory == "$category->id" ? 'selected' : '' }} value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="seperator"></div>

                    <div class="">
                        <div class="">
                            <div class="row">
                                <div class="col-sm-2">
                                </div>
                                <div class="col-sm-7 d-flex justify-content-between">
                                    <button type="submit" class="btn">ادامه</button>
                                    <a href="{{ route('dash') }}" class="btn-secondry">بازگشت</a>
                                </div>
                            </div>
                        </div>
                    </div>
            </form>
        </div>
        <div class="row" id="courses">
            @if ($course != null)
                @php
                    $sectionId = 0;
                    $lessonId = 0;
                @endphp
                @for ($i = 0; $i < $course->tempLessons->count(); $i++)
                    @if ($course->tempLessons[$i]->type == 1)
                        @php
                            $sectionId++;
                        @endphp
                        <div class="row my-5 mx-3">
                            <div
                                class="row p-3 text-white bg-black rounded-3 h4 m-0 d-flex justify-content-between flex-row-reverse">
                                <h4 class="w-auto">فصل {{ $sectionId }}</h4>
                                <a onclick="operateOk('{{ route('dash') . '/delete/section/' . $id . '/' . $course->tempLessons[$i]->id }}')"
                                    class="btn btn-primary action-btn deleteSection" style="width: fit-content;"><i
                                        class="fa fa-trash-o"></i></a>
                            </div>
                            <div class="row bg-white p-1 rounded-3 border m-0">
                                <div class="form-group row" dir="rtl">
                                    <label class="col-sm-2 col-form-label"
                                        style="font-size: 14px; font-weight: 400; border-left: .5px solid;">عنوان
                                        فصل</label>
                                    <div class="col-sm-7">
                                        <input class="form-control border-0" type="text" name="title"
                                            value="{{ $course->tempLessons[$i]->title }}" placeholder="چیزی بنویسید...">
                                    </div>
                                </div>
                                @for ($k = 0; $k < $course->tempLessons->count(); $k++)
                                    @if (
                                        !empty($course->tempLessons[$k]->section) &&
                                            ($course->tempLessons[$k]->section == $course->tempLessons[$i]->simulateId ||
                                                $course->tempLessons[$k]->section == $course->tempLessons[$i]->id))
                                        @php
                                            $lessonId++;
                                        @endphp
                                        <div class="row my-5">
                                            <div class="row d-flex justify-content-between flex-row-reverse mx-1">
                                                <h5 style="width: fit-content;">درس <span
                                                        class="p-3 bg-black text-white text-center"
                                                        style="border-radius: 50%; width: fit-content;">{{ $lessonId }}</span>
                                                </h5>
                                                <div class="row d-flex justify-content-between"
                                                    style="width: fit-content;">
                                                    <a onclick="operateOk('{{ route('dash') . '/delete/lesson/' . $id . '/' . $course->tempLessons[$k]->id }}')"
                                                        class="btn-secondry action-btn"
                                                        style="width: fit-content; color:white;"><i
                                                            class="fa fa-trash-o"></i></a>
                                                    <a href='{{ route('dash') . '/lock/lesson/' . $id . '/' . $course->tempLessons[$k]->id }}'
                                                        class="btn-secondry action-btn ms-2"
                                                        style="width: fit-content; color:white;"><i
                                                            class="{{ $course->tempLessons[$k]->locked == 1 ? 'fa fa-lock' : 'fa fa-unlock' }}"></i></a>
                                                </div>
                                            </div>
                                            <form class="fileUploadForm" uploaderId="lessonUploader{{ $lessonId }}"
                                                method="POST" action="{{ route('uploadLesson') }}"
                                                enctype="multipart/form-data" class="my-4" dir="rtl">
                                                @csrf
                                                <input type="hidden" name="lesson"
                                                    value="{{ $course->tempLessons[$k]->id }}">
                                                <input type="hidden" name="course" value="{{ $id }}">
                                                <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label"
                                                        style="font-size: 14px; font-weight: 400;">عنوان
                                                        درس</label>
                                                    <div class="col-sm-7">
                                                        <input class="form-control" type="text" name="name"
                                                            placeholder="چیزی بنویسید..."
                                                            value="{{ $course->tempLessons[$k]->title }}" id="price"
                                                            id="title">
                                                    </div>
                                                </div>

                                                <div class="form-group row" onclick="">
                                                    <label class="col-sm-2 col-form-label"
                                                        style="font-size: 14px; font-weight: 400;">ویدیو</label>
                                                    <div class="col-sm-7">
                                                        <input accept=".mp4" name="video"
                                                            id="video{{ $lessonId }}" type="file"
                                                            class="form-control my-3 videoInput" id="url">
                                                    </div>
                                                </div>


                                                <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label"
                                                        style="font-size: 14px; font-weight: 400;"></label>
                                                    <div class="col-sm-7">
                                                        <video class="col-12 video{{ $lessonId }}"
                                                            style=" {{ $course->tempLessons[$k]->url['url'] == null ? 'display:none;' : '' }}"
                                                            src="{{ $course->tempLessons[$k]->url['url'] != null ? $course->tempLessons[$k]->url['path'] : '' }}"
                                                            poster="{{ $course->tempLessons[$k]->url['url'] != null ? $course->poster['path'] : '' }}"
                                                            controls></video>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label"
                                                        style="font-size: 14px; font-weight: 400;">فایل ضمیمه ( zip
                                                        )
                                                        @if (!empty($course->tempLessons[$k]->sourceFile['orginal']))
                                                            <a target="_blank"
                                                                href="{{ $course->tempLessons[$k]->sourceFile['path'] }}"
                                                                class="d-block btn btn-primary action-btn deleteSection"
                                                                style="width: fit-content;"><i
                                                                    class="fa fa-download"></i></a>
                                                        @endif
                                                    </label>
                                                    <div class="col-sm-7">
                                                        <input accept=".zip" name="source" type="file"
                                                            class="form-control my-3 sourceFile" id="sourceFile">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label"
                                                        style="font-size: 14px; font-weight: 400;">درصد آپلود</label>
                                                    <div class="col-sm-7">
                                                        <div class="progress">
                                                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-dark"
                                                                role="progressbar" aria-valuenow="0" aria-valuemin="0"
                                                                aria-valuemax="100" style="width: 0%"></div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label"></label>
                                                    <div class="col-sm-7">
                                                        <button type="submit"
                                                            class="col-12 btn-secondry action-btn">آپلود <i
                                                                class="fa fa-upload"></i></button>
                                                    </div>
                                                </div>

                                            </form>
                                        </div>
                                    @endif
                                @endfor
                                <div class="form-group row my-5">
                                    <label class="col-sm-2 col-form-label"></label>
                                    <div class="col-sm-12">
                                        <a href="{{ route('dash') . '/insert/lesson/' . $id . '/' . $course->tempLessons[$i]->id }}"
                                            class="col-12 btn-secondry action-btn"
                                            style="width: fit-content; float: right;">+</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endfor
            @endif
        </div>
        <a href="{{ route('dash') . '/insert/section/' . $id }}" class="btn button-sm radius-xl p-3 action-btn"
            style="position: fixed; bottom:10px; right:10px; font-size:18px; width: fit-content;" id="fab">+</a>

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
                $('#courses').hide();
                $('#errorBox').hide();
                $('#fab').hide();

                $('#courseDetailes').ajaxForm({
                    beforeSend: function() {},
                    success: function(xhr) {
                        $('#courseDetailes').hide();
                        $('#courses').show();
                        $('#fab').show();
                    },
                    error: function(xhr) {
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

                $('.fileUploadForm').ajaxForm({
                    beforeSubmit: function(xhr, jqForm, options) {
                        $('.action-btn').hide();
                        var jform = jqForm;
                        var percentage = '0';
                    },
                    uploadProgress: function(event, position, total, percentComplete) {
                        // console.log(jform);
                        var percentage = percentComplete;
                        $('.progress .progress-bar').css("width", percentage + '%',
                            function() {
                                return $(this).attr("aria-valuenow", percentage) + "%";
                            })
                        $('.progress .progress-bar').html(percentage + '%');
                    },
                    success: function(xhr) {
                        $('.action-btn').show();
                        swal('موفق', 'ذخیره سازی با موفقیت انجام شد', 'success', {
                            button: true,
                            button: 'ممنون',
                            timer: 3000
                        });
                    },
                    error: function(xhr) {
                        console.log(xhr);
                        swal('خطا', 'مشکلی پیش آمده', 'error', {
                            button: true,
                            button: 'فهمیدم',
                            timer: 3000
                        });
                        $('.action-btn').show();
                    }
                });

                $('.videoInput').on('change', function(e) {
                    var target = $(this);
                    if ($(this).prop("files")[0].type.split('/')[1] == 'mp4') {
                        var reader = new FileReader();
                        reader.onload = function() {
                            var fileUploadButton = $('.' + target.attr('id')).attr('src', reader
                                .result);
                            $('.' + target.attr('id')).show();
                        }
                        reader.readAsDataURL(target.prop("files")[0]);
                    } else {

                        $('.' + target.attr('id')).hide();
                        $(this).val(null);
                    }
                });

                $('.sourceFile').on('change', function(e) {
                    var target = $(this);
                    if ($(this).prop("files")[0].type.split('/')[1] == 'zip' || $(this).prop(
                            "files")[0].type.split('-')[1] == 'zip') {
                        var reader = new FileReader();
                        reader.onload = function() {
                            //var fileUploadButton = $('.' + target.attr('id')).attr('src', reader.result); $('.' + target.attr('id')).show();
                        }
                        reader.readAsDataURL(target.prop("files")[0]);
                    } else {
                        //$('.' + target.attr('id')).hide();
                        $(this).val(null);
                    }
                });

                if ('{{ Session::exists('targetBack') }}') {
                    $('#courseDetailes').hide();
                    $('#courses').show();
                    $('#fab').show();
                }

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

        var operateOk = (url) => {
            if (confirm(' آیا از انجام این عملیات اطمینان دارید؟ این عملیات غیر قابل بازگشت است')) {
                window.location.href = url;
            }
        }
    </script>
@endsection
