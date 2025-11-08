@section('footer')
    <footer>
        <div class="footer-top p-5">
            <div class="container d-rtl">
                <div class="row">
                    <div class="col-lg-4 col-md-12 col-sm-12 footer-col-4">
                        <div class="widget">
                            <h5 class="footer-title">عضویت در خبرنامه</h5>
                            <p class="text-capitalize m-b20">لطفا براای اطلاع از آخرین اخبار , در خبرنامه ما عضو
                                شوید</p>
                            <div class="subscribe-form m-b20">
                                <form class="subscription-form-disabled"
                                    action="" method="post">
                                    <div class="ajax-message"></div>
                                    <div class="input-group">
                                        <input name="email" required="required" class="form-control bg-white"
                                            placeholder="لطفا آدرس ایمیل خود را وارد کنید" type="email">
                                        <span class="input-group-btn">
                                            <button disabled name="submit" value="Submit" type="submit" class="btn"><i
                                                    class="fa fa-arrow-left"></i></button>
                                        </span>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-5 col-md-7 col-sm-12">
                        <div class="row d-flex justify-content-between">
                            <div class="col-4 col-lg-4 col-md-4 col-sm-4">
                                <div class="widget footer_widget">
                                    <h5 class="footer-title">تیم پشتیبان</h5>
                                    <ul>
                                        <li><a href="faq-1.html">راهنمای انتخاب مسیر</a></li>
                                        <li><a href="faq-1.html">سوالات متوادل</a></li>
                                        <li><a href="about-1.html">درباره ما</a></li>
                                        <li><a href="contact-1.html">ارتباط با ما</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-4 col-lg-4 col-md-4 col-sm-4">
                                <div class="widget footer_widget">
                                    <h5 class="footer-title">واحد مدیریت محتوا</h5>
                                    <ul>
                                        <li><a href="{{route('courses')}}">دوره ها</a></li>
                                        <li><a href="{{route('books')}}">کتاب ها</a></li>
                                        <li><a href="{{route('dash')}}">پنل
                                                مدرسین</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 text-center">
                        اراته شده توسط تیم وب لرنینگ &copy;
                    </div>
                </div>
            </div>
    </footer>
@endsection
