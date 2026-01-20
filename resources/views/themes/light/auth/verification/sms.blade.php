@extends($theme.'layouts.app')
@section('title',$page_title)

@section('content')
    <section class="login">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 offset-lg-1 pr_0">
                    <div class="login-left-container">
                        <div class="login-left-inner">
                            <div class="login-left-image mt_10">
                                <img src="{{ getFile($content->media->image->driver,$content->media->image->path) }}" alt="image">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 pl_0">
                    <div class="sign-in-container">
                        <div class="sign-in-container-inner">
                            <div class="sign-in-form">
                                <h4>@lang('Verification Code')</h4>
                                <form action="{{ route('user.smsVerify') }}" method="post">
                                    @csrf
                                    <div class="row">
                                            <div class="sign-in-form-group">
                                                <input type="text" name="code" class="sign-in-input otp-input" value="{{old('code')}}" placeholder="@lang('Code')">
                                                @error('code')<span class="text-danger  mt-1">{{ $message }}</span>@enderror
                                                @error('error')<span class="text-danger  mt-1">{{ $message }}</span>@enderror
                                            </div>
                                    </div>

                                    <div class="sign-in-btn">
                                        <button type="submit" class="btn-1">@lang('Submit') <span></span></button>
                                    </div>
                                </form>
                                <div class="media-login">
                                    <div class="signup-account">
                                        <p>@lang('Didn’t receive the Code? ')<a href="{{ route('user.resendCode') }}?type=mobile">@lang('Resend code')</a></p>
                                    </div>
                                </div>
                            </div>
                            <div class="sign-in-container-navigation">
                                <ul>
                                    <li></li>
                                    <li class="active"></li>
                                    <li></li>
                                    <li></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

