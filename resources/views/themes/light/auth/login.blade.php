@extends($theme.'layouts.app')
@section('title',trans('Login'))
@section('content')

    <section class="my-account">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 offset-lg-1">
                    <div class="my-account-image">
                        <img src="{{ getFile(optional(optional($content->media)->image)->driver,optional(optional($content->media)->image)->path) }}" alt="image">
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="my-account-right-container">
                        <div class="my-account-tab">
                            <div class="tab-content-box-item">
                                <div class="quote-tab-content-box-item">

                                    <div class="my-account-form">
                                        <form action="{{ route('login') }}" method="post" class="php-email-form">
                                            @csrf
                                            <div class="my-account-login-text">
                                                <h5>@lang('Login with Credentials')</h5>
                                            </div>

                                            <input type="text" class="cmn-input" name="username" placeholder="Email/Nama pengguna" value="{{ old('username',request()->username) }}">
                                            @error('username')
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                            <div class="password-box">
                                                <input type="password" name="password" value="{{ old('password',request()->password) }}" class="cmn-input password @error('password') is-invalid @enderror" id="id_password" placeholder="Kata Sandi" >
                                                <i class="password-icon fa-regular fa-eye" id="togglePassword"></i>
                                            </div>
                                            @error('password')
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror

                                            @if($basicControl->google_recaptcha == 1 && $basicControl->reCaptcha_status_login == 1)
                                                <div class="col-12 checkColumn">
                                                    <div class="g-recaptcha @error('g-recaptcha-response') is-invalid @enderror"
                                                         data-sitekey="{{ env('GOOGLE_RECAPTCHA_SITE_KEY') }}"></div>
                                                    @error('g-recaptcha-response')
                                                    <span class="invalid-feedback d-block text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                    @enderror
                                                </div>
                                            @endif
                                            @if($basicControl->manual_recaptcha == 1 && $basicControl->reCaptcha_status_login == 1)
                                                <div class="col-12 checkColumn">
                                                    <div class="mb-4">
                                                        <div class="input-group input-group-merge">
                                                            <img src="{{ route('captcha') . '?rand=' . rand() }}" id="captcha_image" class="img-fluid rounded" alt="Captcha Image">
                                                            <div class="input-group-append ps-3 d-flex">
                                                                <input type="text" tabindex="2" class="form-control" name="captcha" id="captcha" autocomplete="off" placeholder="Enter Captcha" required>
                                                                <a href="javascript: refreshCaptcha();" class="input-group-text ms-1 bg-transparent">
                                                                    <i class="fas fa-sync-alt text-primary" aria-hidden="true"></i>
                                                                </a>
                                                            </div>
                                                        </div>
                                                        @error('captcha')
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            @endif
                                            <div class="checkout-right-filter-btn mt-3">
                                                <button type="submit" class="btn-1">@lang('Submit')<span></span></button>
                                            </div>

                                            <div class="forget-pw d-flex justify-content-between">
                                                <a href="{{ route('register') }}">@lang("Don't have an account?")</a>
                                                <a href="{{ route('password.request') }}">{{ __('Forgot Your Password') }}</a>
                                            </div>
                                        </form>
                                    </div>

                                    @if(config('socialite.google_status') || config('socialite.facebook_status') || config('socialite.github_status'))
                                        <hr>
                                        <div class="create-account">
                                            <h6>@lang('Or')</h6>
                                            <div class="create-account-media mt-2">
                                                <ul>
                                                    @if(config('socialite.google_status'))
                                                        <li><a href="{{ route('socialiteLogin','google') }}"><i class="fa-brands fa-google"></i></a></li>
                                                    @endif
                                                    @if(config('socialite.facebook_status'))
                                                        <li><a href="{{ route('socialiteLogin','facebook') }}"><i class="fa-brands fa-facebook-f"></i></a></li>
                                                    @endif
                                                    @if(config('socialite.github_status'))
                                                        <li><a href="{{ route('socialiteLogin','github') }}"><i class="fa-brands fa-github"></i></a></li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



@endsection

@push('script')
    <script src="https://www.google.com/recaptcha/api.js"></script>
    <script>
        $("#togglePassword").on('click', function () {
            var passwordField = $("#id_password");
            var type = passwordField.attr('type');

            passwordField.attr('type', type === 'password' ? 'text' : 'password');

            $(this).toggleClass("fa-eye fa-eye-slash");
        });


        function refreshCaptcha() {
            let img = document.images['captcha_image'];
            img.src = img.src.substring(
                0, img.src.lastIndexOf("?")
            ) + "?rand=" + Math.random() * 1000;
        }
    </script>
@endpush

