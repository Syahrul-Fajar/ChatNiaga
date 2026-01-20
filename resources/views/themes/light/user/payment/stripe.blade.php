@extends($theme.'layouts.app')
@section('title')
    {{ __('Pay with ').__(optional($deposit->gateway)->name) }}
@endsection
@section('content')
    <section class="common-banner">
        <div class="bg-layer" style="background: url({{ asset($themeTrue . 'img/common-banner.jpg') }});"></div>
        <div class="container">
            <div class="common-banner-content">
                <div class="common-banner-content-inner">
                    <h2>@lang('Pay with '.optional($deposit->gateway)->name)</h2>
                </div>
            </div>
        </div>
    </section>

    <section class="order-tracking">
        <div class="content container-fluid mx-auto">
            <div class="row justify-content-center">
                <div class="col-md-2">
                    <img src="{{ getFile(optional($deposit->gateway)->driver, optional($deposit->gateway)->image) }}" class="card-img-top gateway-img rounded-2">
                </div>
                <div class="col-md-6 align-content-center">
                    <h3 class="my-3">@lang('Please Pay') {{getAmount($deposit->payable_amount)}} {{$deposit->payment_method_currency}}</h3>
                    <form action="{{ $data->url }}" method="{{ $data->method }}">
                        @csrf
                        <script src="{{ $data->src }}" class="stripe-button"
                                @foreach($data->val as $key=> $value)
                                    data-{{$key}}="{{$value}}"
                            @endforeach>
                        </script>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection



