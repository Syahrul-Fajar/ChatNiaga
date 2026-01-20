@php
    use App\Models\Content;
    $content = Content::with('contentDetails')->where('name', 'login')->where('type', 'single')->first();
 @endphp

@extends($theme.'layouts.app')
@section('title','Reset Password')
@section('content')
    <!-- Reset-password-start -->
    <section class="my-account">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 align-content-center">
                    <div class="my-account-right-container">
                        <div class="my-account-tab">
                            <div class="tab-content-box-item">
                                <div class="quote-tab-content-box-item">
                                    @if (session('status'))
                                        <div class="alert alert-success" role="alert">
                                            {{ session('status') }}
                                        </div>
                                    @endif
                                    <h4>@lang('Reset Your Password')</h4>
                                    <div class="my-account-form">
                                        <form action="{{ route('password.email') }}" method="post" class="php-email-form">
                                            @csrf

                                            <input type="email" class="cmn-input @error('email') is-invalid @enderror" name="email" placeholder="Enter Your Email" value="{{ old('email') }}" required autocomplete="email">
                                            @error('email')
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror

                                            <div class="checkout-right-filter-btn mt-3">
                                                <button type="submit" class="btn-1">@lang('Send Password Reset Link')<span></span></button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="my-account-image">
                        <img src="{{ getFile($content->media->image->driver,$content->media->image->path) }}" alt="image">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Reset-password-end -->

@endsection
