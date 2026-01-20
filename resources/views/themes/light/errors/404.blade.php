
@extends($theme.'layouts.error')
@section('title',trans('Not Found'))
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
                        <div class="error-title">@lang('404')</div>
                        <div class="error-info">@lang("Look like you're lost!") <br> @lang('The page you are looking for not avaible!')</div>
                        <div class="btn-area">
                            <a href="{{ url('/') }}" class="cmn-btn">@lang('Back to Homepage')</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection


