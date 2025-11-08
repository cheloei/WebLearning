@extends('layouts.admin.baseHtml')
@section('title', 'ویرایش پروفایل')
@section('page')
    <div class="container">
        @if (Session::has('status'))
            @if (session('status'))
                <script>
                    swal('موفق', 'پروفایل شما با موفقیت ویرایش شد', 'success', {
                        button: true,
                        button: 'ممنون:)',
                        timer: 3000
                    });
                </script>
            @endif
        @endif
        <form class="edit-profile m-b30" method="POST" action="{{ route('editProfile') }}" enctype="multipart/form-data">
            @csrf
            <div class="">
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">پروفایل</label>
                    <div class="col-sm-7">
                        <div id="profileViewer">
                            <input type="file" accept="image/*" onchange="loadFile(event)" name="profile"
                                class="profileInput">
                            <img id="output" />
                        </div>
                        <style>
                            #profileViewer {
                                background-image: url("{{ !empty($user->profile['orginal']) ? $user->profile['path'] : asset('assets/images/banner/office-desk-still-life.jpg') }}");
                            }
                        </style>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">نام کامل</label>
                    <div class="col-sm-7">
                        <input class="form-control @error('name') is-invalid @enderror" type="text" name="name"
                            value="{{ $user->name }}" placeholder="چیزی بنویسید...">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">وبسایت</label>
                    <div class="col-sm-7">
                        <input class="form-control @error('site') is-invalid @enderror" type="url" name="site"
                            value="{{ $user->webSite }}" placeholder="چیزی بنویسید...">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">تخصص شما</label>
                    <div class="col-sm-7">
                        <input class="form-control @error('skill') is-invalid @enderror" type="text" name="skill"
                            value="{{ $user->skill }}" placeholder="چیزی بنویسید...">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">ایمیل</label>
                    <div class="col-sm-7">
                        <input class="form-control @error('mail') is-invalid @enderror" type="email" name="mail"
                            value="{{ $user->email }}" placeholder="چیزی بنویسید..." disabled>
                    </div>
                </div>

                <div class="seperator"></div>

                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">نام کاربری</label>
                    <div class="input-group col-sm-7">
                        <input class="form-control  @error('username') is-invalid @enderror" type="text" name="username" value="{{ $user->username }}"
                            placeholder="چیزی بنویسید...">
                        <span class="input-group-text" id="basic-addon2">/{{route('home') . '/profile'}}</span>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">شماره شبا</label>
                    <div class="col-sm-7">
                        <input class="form-control" type="text" name="cardDigit" value="{{ $user->cardDigit }}"
                            placeholder="چیزی بنویسید...">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">بیوگرافی</label>
                    <div class="col-sm-7">
                        <textarea name="bio" cols="30" rows="10" class="form-control" placeholder="چیزی بنویسید...">{{ $user->bioGraphy }}</textarea>
                    </div>

                    <div class="m-form__seperator m-form__seperator--dashed m-form__seperator--space-2x"></div>
                </div>
                <div class="">
                    <div class="">
                        <div class="row">
                            <div class="col-sm-2">
                            </div>
                            <div class="col-sm-7 d-flex justify-content-between">
                                <button type="submit" class="btn">ذخیره تغییرات</button>
                                <a href="{{ route('dash') }}" class="btn-secondry">بازگشت</a>
                            </div>
                        </div>
                    </div>
                </div>
        </form>
    @endsection
    @section('script')
        <script>
            var loadFile = function(event) {
                var reader = new FileReader();
                reader.onload = function() {
                    var fileUploadButton = document.querySelector('#profileViewer').style.backgroundImage = "url(" +
                        reader.result + ")";
                }
                reader.readAsDataURL(event.target.files[0]);
            }
        </script>
    @endsection
