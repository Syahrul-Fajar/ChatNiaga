
@extends($theme.'layouts.error')
@section('title','403 Forbidden')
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
                        <div class="error-title">@lang('403')</div>
                        <div class="error-info">@lang('Look like Forbidden') <br> @lang("You don't have permission to access on this server")</div>
                        <div class="btn-area">
                            <a href="{{ url('/') }}" class="cmn-btn">@lang('Back to Homepage')</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection



