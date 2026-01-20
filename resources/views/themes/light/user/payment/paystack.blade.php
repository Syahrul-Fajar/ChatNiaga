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

    <div class="payment-section">
        <div class="content container">
            <div class="row">
                <div class="col-xl-6 col-lg-8 col-md-10 mx-auto">
                    <div class="payment-box">
                        <div class="img-box">
                            <img src="{{getFile(optional($deposit->gateway)->driver,optional($deposit->gateway)->image)}}" class="card-img-top gateway-img rounded-2 img-fluid">
                        </div>
                        <div class="text-box">
                            <h4 class="pb-2">@lang('Please Pay') {{getAmount($deposit->payable_amount)}} {{$deposit->payment_method_currency}}</h4>
                            <button type="button" class="btn-1 py-2" id="btn-confirm">@lang('Pay Now') <span></span> </button>
                            <form
                                action="{{ route('ipn', [optional($deposit->gateway)->code, $deposit->utr]) }}"
                                method="POST">
                                @csrf
                                <script src="//js.paystack.co/v1/inline.js"
                                        data-key="{{ $data->key }}"
                                        data-email="{{ $data->email }}"
                                        data-amount="{{$data->amount}}"
                                        data-currency="{{$data->currency}}"
                                        data-ref="{{ $data->ref }}"
                                        data-custom-button="btn-confirm">
                                </script>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

