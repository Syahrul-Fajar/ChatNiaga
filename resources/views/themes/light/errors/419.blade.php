
@extends($theme.'layouts.error')
@section('title','419')
@section('content')
    <section class="error-section">
        <div class="container">
            <div class="row g-2 align-items-center">
                <div class="col-sm-6">
                    <div class="error-thum">
                        <img src="{{ asset($themeTrue . 'img/error/error.png') }}" alt="">
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="error-content">
                        <div class="error-title">@lang('419')</div>
                        <div class="error-info">@lang('Sorry, your session has expired!') <br> @lang('The page you are looking for session has expired!')</div>
                        <div class="btn-area">
                            <a href="{{ url('/') }}" class="cmn-btn">@lang('Back to Homepage')</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
