
@extends($theme.'layouts.app')
@section('title',trans('Sign Up'))
@section('content')

    <section class="my-account">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 offset-lg-1">
                    <div class="my-account-image">
                        <img src="{{ getFile($content->media->image->driver,$content->media->image->path) }}" alt="image">
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="my-account-right-container">
                        <div class="my-account-tab">
                            <div class="tab-content-box-item">
                                        <div class="quote-tab-content-box-item">

                                            @if(config('socialite.google_status') || config('socialite.facebook_status') || config('socialite.github_status'))
                                                <div class="create-account">
                                                    <h5>@lang('Create account')</h5>
                                                </div>
                                            @endif

                                            <div class="my-account-form">
                                                <form action="{{ route('register') }}" method="post" enctype="multipart/form-data">
                                                    @csrf
                                                    <select class="nice_select" name="customer_type">
                                                        <option selected disabled>@lang('Choose Account Type')</option>
                                                        <option value="0" {{ old('customer_type') == '0' ? 'selected' : '' }}>@lang('Customer')</option>
                                                        <option value="1" {{ old('customer_type') == '1' ? 'selected' : '' }}>@lang('Seller')</option>
                                                    </select>
                                                    @error('customer_type')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror

                                                    <input type="text" name="firstname" class="cmn-input" value="{{old('firstname')}}" placeholder="Masukkan Nama Depan">
                                                    @error('firstname')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror

                                                    <input type="text" name="lastname" class="cmn-input" value="{{old('lastname')}}" placeholder="Masukkan Nama Belakang"">
                                                    @error('lastname')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror

                                                    <input type="text" name="username" class="cmn-input" value="{{old('username')}}" placeholder="Masukkan Nama Pengguna">
                                                    @error('username')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror

                                                    <input type="email" name="email" class="cmn-input" value="{{old('email')}}" placeholder="Masukkan Email">
                                                    @error('email')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror

                                                    <div class="password-box">
                                                        <input type="password" name="password" class="cmn-input" id="id_password" placeholder="Masukkan Kata Sandi" value="{{ old('password') }}">
                                                        <i class="password-icon fa-regular fa-eye" id="togglePassword"></i>
                                                    </div>
                                                    @error('password')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror

                                                    <div class="password-box">
                                                        <input type="password" name="password_confirmation" class="cmn-input" id="id_password_confirmation" placeholder="Ketik Ulang Kata Sandi" value="{{ old('password_confirmation') }}">
                                                        <i class="password-icon fa-regular fa-eye" id="togglePasswordConfirmation"></i>
                                                    </div>
                                                    @error('password_confirmation')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror

                                                    <div class="my-account-agree mb-2">
                                                        <label class="custom-checkbox mt_15">
                                                            <input type="checkbox" class="checkbox" data-red="Rrd" name="agree" value="1" {{ old('agree') ? 'checked' : '' }}>
                                                            <span class="checkmark red-checkmark"></span>
                                                            <span class="label-text">@lang('Agree to') <a href="{{ route('page', 'terms-and-condition') }}" target="_blank">@lang('Terms & Conditions')</a> @lang('and') <a href="{{ route('page', 'privacy-policy') }}" target="_blank">@lang('Privacy Policy')</a></span>
                                                        </label>
                                                    </div>
                                                    @error('agree')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror

                                                    @if($basicControl->google_recaptcha == 1 && basicControl()->reCaptcha_status_registration == 1)
                                                        <div class="col-12 checkColumn mb-2">
                                                            <div class="g-recaptcha @error('g-recaptcha-response') is-invalid @enderror"
                                                                 data-sitekey="{{ env('GOOGLE_RECAPTCHA_SITE_KEY') }}"></div>
                                                            @error('g-recaptcha-response')
                                                            <span class="invalid-feedback d-block text-danger" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                            @enderror
                                                        </div>
                                                    @endif
                                                    @if($basicControl->manual_recaptcha == 1 && basicControl()->reCaptcha_status_registration == 1)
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

                                                    <div class="checkout-right-filter-btn">
                                                        <button type="submit" class="btn-1">@lang('Register Now')<span></span></button>
                                                    </div>
                                                    <a class="my-3" href="{{ route('login') }}">@lang('Sudah punya akun? ' )<span class="text-danger">@lang('Login')</span></a>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


@endsection

@push('js-lib')
    <script src="https://www.google.com/recaptcha/api.js"></script>
@endpush
@push('script')
    <script>
        $(document).ready(function() {
            $('.nice_select').niceSelect();
        });

        $("#togglePassword").on('click', function () {
            var passwordField = $("#id_password");
            var type = passwordField.attr('type');

            passwordField.attr('type', type === 'password' ? 'text' : 'password');

            $(this).toggleClass("fa-eye fa-eye-slash");
        });

        $("#togglePasswordConfirmation").on('click', function () {
            var passwordConfirmationField = $("#id_password_confirmation");
            var type = passwordConfirmationField.attr('type');

            passwordConfirmationField.attr('type', type === 'password' ? 'text' : 'password');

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

