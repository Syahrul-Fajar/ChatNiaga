@extends($theme . 'layouts.app')
@section('title',trans('checkout'))
@section('content')
    <section class="checkout">
        <div class="container">
            <form action="{{ route('payment.request') }}" method="post">
                @csrf
                <input type="hidden" name="product_purchase_info_id" value="{{ $productPurchaseInfo->id }}">
                <input type="hidden" name="cvt_amount" value="" id="cvtAmount">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card shadow p-3">
                            <div class="checkout-title">
                                <h4 class="mb-0">@lang('Payment Option')</h4>
                            </div>
                            <div class="checkout-left-container">
                                <div class="checkout-left-title">
                                    <div class="payment-box">
                                        <ul class="payment-container-list">
                                            <li class="payment_method">
                                                <input class="form_check_input" type="radio" id="cash_on_delivery" checked
                                                       name="payment_method" value="cash_on_delivery">
                                                <label class="form-check-label" for="cash_on_delivery">
                                                    <div class="image-area">
                                                        <img src="{{ asset($themeTrue.'img/gateway/cod-pay.png') }}" alt="">
                                                    </div>
                                                    <div class="content-area">
                                                        <h5>@lang('Cash On Delivery')</h5>
                                                        <p>@lang('It allow you to order without pre-payment')</p>
                                                    </div>
                                                </label>
                                            </li>

                                            @forelse($gateways as $key => $gateway)
                                                <li class="paymentCheck">
                                                    <input type="radio" class="form_check_input selectPayment"
                                                           name="gateway_id"
                                                           id="{{ $gateway->name }}"
                                                           value="{{ $gateway->id }}"
                                                           autocomplete="off"/>
                                                    <label class="form-check-label" for="{{ $gateway->name }}">
                                                        <div class="image-area">
                                                            <img src="{{ asset(getFile($gateway->driver, $gateway->image)) }}" alt="">
                                                        </div>
                                                        <div class="content-area">
                                                            <h5>@lang($gateway->name)</h5>
                                                            <p>@lang($gateway->description)</p>
                                                        </div>
                                                    </label>
                                                </li>
                                            @empty
                                            @endforelse
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="checkout-right-wrapper">
                            <div class="checkout-title">
                                <h4>@lang('Payment Summary')</h4>
                            </div>
                            <div class="checkout-right-container">
                                <div class="checkout-content checkout-totla my-2 py-2">
                                    <div class="cart-right-title checkout_border mb-2">
                                        <h5>@lang('Amount')<sub class="fw-normal">( {{ basicControl()->currency_symbol }} )</sub></h5>
                                        <input type="text" class="form-control w-50 no-focus text-end bg-white" name="amount" id="total_amount" value="" readonly/>
                                    </div>
                                    <span class="text-danger selectedCurrecyCvtAmountError"></span>
                                    <div class="col-md-12 input-box mt-3 selectCurrencyInput selectItemInput">
                                        <label for="">@lang('Select Currency')</label>
                                        <select class="js-example-basic-single form-control"
                                                name="supported_currency"
                                                id="supported_currency">
                                        </select>
                                    </div>
                                    <div class="col-md-12 input-box mt-3 add-select-field selectCurrencyInput selectItemInput">

                                    </div>

                                    <div class="showCharge cart-total mt-3">

                                    </div>
                                </div>
                                <div class="checkout-right-filter-btn">
                                    <button type="submit" class="btn-1">@lang('Go to Payment') <span></span></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            $('.js-example-basic-single').select2()

            //updateTotal start
            function updateTotal() {
                var productPurchaseInfo = {!! json_encode($productPurchaseInfo) !!};
                var total = parseFloat(productPurchaseInfo.total).toFixed(2);
                $('#total_amount').val(total);
            }
            updateTotal();
            //updateTotal end

            let amountField = $('#total_amount');
            let amountStatus = false;
            let selectedGateway = "";
            function clearMessage(fieldId) {
                $(fieldId).removeClass('is-valid')
                $(fieldId).removeClass('is-invalid')
                $(fieldId).closest('div').find(".invalid-feedback").html('');
                $(fieldId).closest('div').find(".is-valid").html('');
            }

            $(document).on('click', '.selectPayment', function () {
                let id = this.id;
                selectedGateway = $(this).val();
                supportCurrency(selectedGateway);
            });

            function supportCurrency(selectedGateway) {
                if (!selectedGateway) {
                    console.error('Selected Gateway is undefined or null.');
                    return;
                }
                $('#supported_currency').empty();
                $('#supported_crypto_currency').empty();
                $('.add-select-field').empty();
                $('.showCharge').empty();

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: "{{ route('supported.currency') }}",
                    data: {gateway: selectedGateway},
                    type: "GET",
                    success: function (response) {

                        if (response.data == "") {
                            let markup = ``;
                            $('#supported_currency').append(markup);
                        }

                        let markup = '<option value="">Selected Currency</option>';
                        $('#supported_currency').append(markup);


                        if (response.currencyType == 1) {
                            $(response.data).each(function (index, value) {
                                let markup = `<option value="${value}">${value}</option>`;
                                $('#supported_currency').append(markup);
                            });
                        } else {
                            let markup = `<option value="USD">USD</option>`;
                            $('#supported_currency').append(markup);
                        }

                        let markup2 = '<option value="">Selected Crypto Currency</option>';
                        $('#supported_crypto_currency').append(markup2);

                        if (response.currencyType == 0){
                            let markup2 = `<label for="" class="">Pay To Crypto Currency</label>
                                        <select class="js-example-basic-single form-control mb-3"
                                                name="supported_crypto_currency"
                                                id="supported_crypto_currency">
                                              <option value="">Selected Crypto Currency</option>
                                        </select>`;
                            $('.add-select-field').append(markup2);
                            $('#supported_crypto_currency').select2();

                            $(response.data).each(function (index, value) {
                                let markupOption = `<option value="${value}">${value}</option>`;
                                $('#supported_crypto_currency').append(markupOption);
                            });
                        }
                    },
                    error: function (error) {
                        console.error('AJAX Error:', error);
                    }
                });
            }

            $(document).on('change, input', "#totalAmount, #supported_currency, .selectPayment, #supported_crypto_currency", function (e) {

                let amount = amountField.val();

                let selectedCurrency = $('#supported_currency').val();
                let selectedCryptoCurrency = $('#supported_crypto_currency').val();
                let currency_type = 1;

                if (!isNaN(amount) && amount > 0) {

                    let fraction = amount.split('.')[1];
                    let limit = currency_type == 0 ? 8 : 2;

                    if (fraction && fraction.length > limit) {
                        amount = (Math.floor(amount * Math.pow(10, limit)) / Math.pow(10, limit)).toFixed(limit);
                        amountField.val(amount);
                    }

                    checkAmount(amount, selectedCurrency, selectedGateway, selectedCryptoCurrency)

                    if (selectedCurrency != null) {

                    }
                } else {
                    clearMessage(amountField)
                    $('.showCharge').html('')
                }
            });

            function checkAmount(amount, selectedCurrency, selectGateway, selectedCryptoCurrency = null) {
                $.ajax({
                    method: "GET",
                    url: "{{ route('deposit.checkConvertAmount') }}",
                    dataType: "json",
                    data: {
                        'amount': amount,
                        'selected_currency': selectedCurrency,
                        'select_gateway': selectGateway,
                        'selectedCryptoCurrency': selectedCryptoCurrency,
                    }
                }).done(function (response) {
                    if(response.status == false){
                        $('.selectedCurrecyCvtAmountError').text(response.message);
                    }
                    $('#cvtAmount').val(response.amount);
                    let amountField = $('#total_amount');
                    if (response.status) {
                        $('.selectedCurrecyCvtAmountError').text('');
                        clearMessage(amountField);
                        $(amountField).addClass('is-valid');
                        $(amountField).closest('div').find(".valid-feedback").html(response.message);
                        amountStatus = true;
                        let base_currency = "{{basicControl()->base_currency}}"
                        showCharge(response, base_currency);
                    } else {
                        amountStatus = false;
                        $('.showCharge').html('');
                        clearMessage(amountField);
                        $(amountField).addClass('is-invalid');
                        $(amountField).closest('div').find(".invalid-feedback").html(response.message);
                    }
                });
            }

            function showCharge(response, currency) {
                let txnDetails = `<ul class="list-group">
                                        <li class="list-group-item d-flex justify-content-between">
                                            <span>{{ __('Amount In') }} ${response.currency}</span>
                                            <span class="text-dark"> ${response.amount} ${response.currency}</span>
                                        </li>

                                        <li class="list-group-item d-flex justify-content-between">
                                            <span>{{ __('Charge') }}</span>
                                            <span class="text-dark">  ${response.charge} ${response.currency}</span>
                                        </li>


                                        <li class="list-group-item d-flex justify-content-between">
                                            <span>{{ __('Payable Amount') }}</span>
                                            <span class="text-dark"> ${response.payable_amount} ${response.currency}</span>
                                        </li>

                                        <li class="list-group-item d-flex justify-content-between">
                                            <span>{{ __('Payable Amount') }} <sub>(In Base Currency)</sub></span>
                                            <span class="text-dark"> ${response.amount_in_base_currency} ${currency}</span>
                                        </li>
                                    </ul>`;
                $('.showCharge').html(txnDetails)
            }


            $('#cash_on_delivery').prop('checked', true);
            $('#supported_currency').empty().parent().hide();
            $('.showCharge').empty();
        });

        $(document).on('click', '#cash_on_delivery', function () {
            $(".paymentCheck .form_check_input").prop("checked", false);
            $('#supported_currency').empty();
            $('#supported_currency').parent().hide();
            $('.showCharge').empty();
        });
        $(document).on('click', '.paymentCheck', function () {
            $("#cash_on_delivery").prop("checked", false);
            $('#supported_currency').parent().show();
        });
    </script>
@endpush

