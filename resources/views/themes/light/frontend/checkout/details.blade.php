@extends($theme . 'layouts.app')
@section('title',trans('checkout'))
@section('content')
    <!-- cart-start -->
    <section class="checkout">
        <div class="container">
            <form action="{{ route('store.shipping.details') }}" method="post">
                @csrf
                <input type="hidden" name="cartItems" id="cartItems">
                <input type="hidden" name="subtotal_amount" value="{{ $SubTotalPrice }}"/>
                <input type="hidden" name="shipping_charge" id="shipping_charge" value="0"/>
                <input type="hidden" name="tax" id="tax" value="0"/>
                <input type="hidden" name="vat" id="vat" value="0"/>
                <input type="hidden" name="discount" id="discount" value="0"/>
                <input type="hidden" name="total_amount" id="total_amount" value=""/>
                <div class="row">
                    <div class="col-lg-8">
                    <div class="checkout-title">
                        <h4 class="mb-0">@lang('Shipping information')</h4>
                        @if(Auth::check())
                            <div class="mt-1 mb-2">
                                @lang('User: ') <b>@lang(Auth::user()->username)</b> @lang(' - '.Auth::user()->email)
                            </div>

                            <div class="checkout-left-container">
                                @if($productPurchaseInfoWithShipping->isNotEmpty())
                                    <div class="checkout-left-title">
                                        <h6>@lang('Choose Address')</h6>
                                    </div>
                                    <div class="mt-2">
                                        @foreach($productPurchaseInfoWithShipping as $item)
                                            <div class="information" id="shipping_information_{{ $item->shipping_information_id }}">
                                                <div class="row">
                                                    <div class="col-md-11 col-sm-11 d-flex align-items-center ">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio" name="chooseAddress"
                                                                   value="{{ optional($item->shippingInformation)->id }}"
                                                                   id="{{ $item->shipping_information_id }}" checked
                                                            >
                                                            <label class="form-check-label" for="{{ $item->shipping_information_id }}">
                                                                {{ optional($item->shippingInformation)->address . ', '. optional($item->shippingInformation)->state .
                                                                     ', '. optional($item->shippingInformation)->zipCode. ', '. optional($item->shippingInformation)->phone.
                                                                     ', '. optional($item->shippingInformation)->email }}
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-1 col-sm-1">
                                                        <div class="edit-information text-end">
                                                            <button type="button" class="bg-transparent modalShow"
                                                                    onclick="viewDetails({{ $item->shipping_information_id }})">
                                                                <i class="edit_icon fa-regular fa-pen-to-square"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                                <div class="mt-2 form-group">
                                    <input id="addNewAddressBtn" type="checkbox">
                                    <label class="form-label" for="addNewAddressBtn">@lang('Add New Address')</label>
                                </div>

                                <div class="addNewAddressForm">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <input type="text" class="cmn-input mt-0 p-2 @error('new_shipping_address.firstname') is-invalid @enderror"
                                                   placeholder="@lang('Enter First Name')" name="new_shipping_address[firstname]" value="{{ old('new_shipping_address.firstname') }}">
                                            @error('new_shipping_address.firstname')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="col-lg-6">
                                            <input type="text" class="cmn-input mt-0 p-2 @error('new_shipping_address.lastname') is-invalid @enderror"
                                                   name="new_shipping_address[lastname]" placeholder="@lang('Enter Last Name')" value="{{ old('new_shipping_address.lastname') }}">
                                            @error('new_shipping_address.lastname')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <input type="email" class="cmn-input  p-2 @error('new_shipping_address.email') is-invalid @enderror"
                                                   placeholder="@lang('Enter Email')" name="new_shipping_address[email]" value="{{ old('new_shipping_address.email') }}">
                                            @error('new_shipping_address.email')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="col-lg-6">
                                            <input class="cmn-input  p-2 @error('new_shipping_address.phone') is-invalid @enderror"
                                                   name="new_shipping_address[phone]" type="tel" placeholder="@lang('Enter Phone')" value="{{ old('new_shipping_address.phone') }}">
                                            @error('new_shipping_address.phone')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <input type="text" class="cmn-input  p-2 @error('new_shipping_address.state') is-invalid @enderror"
                                                   placeholder="@lang('Enter State')" name="new_shipping_address[state]" value="{{ old('new_shipping_address.state') }}">
                                            @error('new_shipping_address.state')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="col-lg-6">
                                            <input type="text" class="cmn-input  p-2 @error('new_shipping_address.zipCode') is-invalid @enderror"
                                                   name="new_shipping_address[zipCode]" placeholder="@lang('Enter zip Code')" value="{{ old('new_shipping_address.zipCode') }}">
                                            @error('new_shipping_address.zipCode')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <textarea name="new_shipping_address[address]" class="cmn-input  p-2 text-dark h-50" placeholder="@lang('Apartment, Street Address')">{{ old('new_shipping_address.address') }}</textarea>
                                    @error('new_shipping_address.address')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                    <div class="mt-3">
                                        <h4 class="mb-0">@lang('Billing information')</h4>
                                        <div class="mb-1 form-group">
                                            <input id="billing_address_same_as_shipping_address" name="billing_address_same_as_shipping_address"
                                                   type="checkbox" value="1">
                                            <label class="form-label" for="billing_address_same_as_shipping_address">@lang('Same as shipping information')</label>
                                        </div>
                                        <div class="billing-address-group">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <input type="text" class="cmn-input mt-2 p-2 @error('billing_address.firstname') is-invalid @enderror"
                                                           placeholder="@lang('Enter First Name')" name="billing_address[firstname]" value="{{ old('billing_address.firstname') }}">
                                                    @error('billing_address.firstname')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6">
                                                    <input type="text" class="cmn-input mt-2 p-2 @error('billing_address.lastname') is-invalid @enderror"
                                                           name="billing_address[lastname]" placeholder="@lang('Enter Last Name')" value="{{ old('billing_address.lastname') }}">
                                                    @error('billing_address.lastname')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <input type="email" class="cmn-input p-2 @error('billing_address.email') is-invalid @enderror"
                                                           placeholder="@lang('Enter Email')" name="billing_address[email]" value="{{ old('billing_address.email') }}">
                                                    @error('billing_address.email')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6">
                                                    <input class="cmn-input p-2 @error('billing_address.phone') is-invalid @enderror" name="billing_address[phone]" type="tel"
                                                           placeholder="@lang('Enter Phone')" value="{{ old('billing_address.phone') }}">
                                                    @error('billing_address.phone')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <input type="text" class="cmn-input p-2 @error('billing_address.state') is-invalid @enderror" placeholder="@lang('Enter State')"
                                                           name="billing_address[state]" value="{{ old('billing_address.state') }}">
                                                    @error('billing_address.state')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6">
                                                    <input type="text" class="cmn-input p-2 @error('billing_address.zipCode') is-invalid @enderror" name="billing_address[zipCode]"
                                                           placeholder="@lang('Enter zip Code')" value="{{ old('billing_address.zipCode') }}">
                                                    @error('billing_address.zipCode')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <textarea name="billing_address[address]" class="cmn-input p-2 text-dark h-50" placeholder="@lang('Apartment, Street Address')">{{ old('billing_address.address') }}</textarea>
                                            @error('billing_address.address')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                            </div>
                        @else
                            <div class="mt-1 mb-2">
                                @lang('Already have an account? ') <a class="text-decoration-underline" href="{{ route('login') }}">@lang('Login')</a>
                            </div>
                            <div class="checkout-left-container">
                                <div class="">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <input type="text" class="cmn-input mt-2 p-2 @error('shipping_address.firstname') is-invalid @enderror" placeholder="@lang('Enter First Name')"
                                                   name="shipping_address[firstname]" value="{{ old('shipping_address.firstname') }}">
                                            @error('shipping_address.firstname')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-lg-6">
                                            <input type="text" class="cmn-input mt-2 p-2 @error('shipping_address.lastname') is-invalid @enderror" name="shipping_address[lastname]"
                                                   placeholder="@lang('Enter Last Name')" value="{{ old('shipping_address.lastname') }}">
                                            @error('shipping_address.lastname')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <input type="email" class="cmn-input p-2 @error('shipping_address.email') is-invalid @enderror" placeholder="@lang('Enter Email')"
                                                   name="shipping_address[email]" value="{{ old('shipping_address.email') }}">
                                            @error('shipping_address.email')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="col-lg-6">
                                            <input class="cmn-input p-2 @error('shipping_address.phone') is-invalid @enderror" name="shipping_address[phone]"
                                                   type="tel" placeholder="@lang('Enter Phone')" value="{{ old('shipping_address.phone') }}">
                                            @error('shipping_address.phone')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <input type="text" class="cmn-input p-2 @error('shipping_address.state') is-invalid @enderror" placeholder="@lang('Enter State')" name="shipping_address[state]"
                                                   value="{{ old('shipping_address.state') }}">
                                            @error('shipping_address.state')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="col-lg-6">
                                            <input type="text" class="cmn-input p-2 @error('shipping_address.zipCode') is-invalid @enderror" name="shipping_address[zipCode]"
                                                   placeholder="@lang('Enter zip Code')" value="{{ old('shipping_address.zipCode') }}">
                                            @error('shipping_address.zipCode')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <textarea name="shipping_address[address]" class="cmn-input p-2 text-dark h-50" placeholder="@lang('Apartment, Street Address')">{{ old('shipping_address.address') }}</textarea>
                                    @error('shipping_address.address')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mt-1">
                                    <div class="mb-1 form-group">
                                        <input id="create_account" name="create_account" type="checkbox" value="1">
                                        <label class="form-label" for="create_account">@lang('Register an account with above information?')</label>
                                    </div>
                                    <div class="password-group mb-3">
                                        <div class="row">
                                            <div class="col-md-6 col-12">
                                                <div class="form-group  ">
                                                    <div class="form-input-wrapper">
                                                        <label for="password">@lang('Password')</label>
                                                        <input class="cmn-input mt-0 p-2 @error('password') is-invalid @enderror" id="password" name="password" type="password" autocomplete="new-password">
                                                        @error('password')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                        @enderror
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="col-md-6 col-12">
                                                <div class="form-group ">
                                                    <div class="form-input-wrapper">
                                                        <label for="password-confirm">@lang('Password confirmation')</label>
                                                        <input class="cmn-input mt-0 p-2 @error('password_confirmation') is-invalid @enderror" id="password-confirm" name="password_confirmation" type="password" autocomplete="password-confirmation">
                                                        @error('password_confirmation')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-1 form-group">
                                    <input id="billing_address_same_as_shipping_address" name="billing_address_same_as_shipping_address"
                                           type="checkbox" value="1">
                                    <label class="form-label" for="billing_address_same_as_shipping_address">@lang('Billing information same as shipping information')</label>
                                </div>

                                <div class="mt-2 billing-address-group">
                                    <h4 class="mb-0">@lang('Billing information')</h4>
                                    <div>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <input type="text" class="cmn-input mt-2 p-2 @error('billing_address.firstname') is-invalid @enderror"
                                                       placeholder="@lang('Enter First Name')" name="billing_address[firstname]" value="{{ old('billing_address.firstname') }}">
                                                @error('billing_address.firstname')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-lg-6">
                                                <input type="text" class="cmn-input mt-2 p-2 @error('billing_address.lastname') is-invalid @enderror" name="billing_address[lastname]"
                                                       placeholder="@lang('Enter Last Name')" value="{{ old('billing_address.lastname') }}">
                                                @error('billing_address.lastname')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <input type="email" class="cmn-input p-2 @error('billing_address.email') is-invalid @enderror" placeholder="@lang('Enter Email')"
                                                       name="billing_address[email]" value="{{ old('billing_address.email') }}">
                                                @error('billing_address.email')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-lg-6">
                                                <input class="cmn-input p-2 @error('billing_address.phone') is-invalid @enderror" name="billing_address[phone]" type="tel"
                                                       placeholder="@lang('Enter Phone')" value="{{ old('billing_address.phone') }}">
                                                @error('billing_address.phone')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <input type="text" class="cmn-input p-2 @error('billing_address.state') is-invalid @enderror" placeholder="@lang('Enter State')"
                                                       name="billing_address[state]" value="{{ old('billing_address.state') }}">
                                                @error('billing_address.state')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-lg-6">
                                                <input type="text" class="cmn-input p-2 @error('billing_address.zipCode') is-invalid @enderror" name="billing_address[zipCode]"
                                                       placeholder="@lang('Enter zip Code')" value="{{ old('billing_address.zipCode') }}">
                                                @error('billing_address.zipCode')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <textarea name="billing_address[address]" class="cmn-input p-2 text-dark h-50" placeholder="@lang('Apartment, Street Address')">{{ old('billing_address.address') }}</textarea>
                                        @error('billing_address.address')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                        <button type="submit" class="btn-1 mt-2 addPaymentInfo">@lang('Go to Payment') <span></span></button>
                </div>
                    <div class="col-lg-4">
                        <div class="checkout-right-wrapper">
                            <div class="checkout-title">
                                <h4>@lang('Order Summary')</h4>
                            </div>
                            <div class="checkout-right-container">
                                <div class="checkout-content checkout-totla my-2 py-2">
                                    <div class="cart-right-title checkout_border mb-2">
                                        <h5>@lang('Subtotal')</h5>
                                        <h5>{{ currencyPosition($SubTotalPrice) }}</h5>
                                    </div>
                                    <div class="cart-right-title checkout_border mb-2">
                                        <h6>@lang('(+) Shipping Charge')</h6>
                                        <h6 class="shippingValue">0</h6>
                                    </div>
                                    <div class="cart-right-title checkout_border mb-2">
                                        <h6>@lang('(+) Tax Charge')</h6>
                                        <h6 class="taxValue">0</h6>
                                    </div>
                                    <div class="cart-right-title checkout_border mb-2">
                                        <h6>@lang('(+) Vat Charge')</h6>
                                        <h6 class="vatValue">0</h6>
                                    </div>
                                    <div class="cart-right-title checkout_border mb-2">
                                        <h5>@lang('Total')</h5>
                                        <h5 id="totalAmount">0</h5>
                                    </div>
                                    <div class="cart-right-title checkout_border mb-2">
                                        <h6>@lang('(-) Discount')</h6>
                                        <h6 id="totalDiscount">{{ currencyPosition(0) }}</h6>
                                    </div>
                                    <div class="cart-right-title">
                                        <h5>@lang('Gross Total')</h5>
                                        <h5 id="grossAmount">0</h5>
                                    </div>
                                </div>
                                <div class="cuppon my-2">
                                    <div class="input_group">
                                        <input type="text" class="cmn-input" name="coupon" placeholder="@lang('Apply your cuppon code')"
                                               aria-label="Recipient's username" aria-describedby="button-addon2">
                                        <button type="button" id="button-addon2">@lang('Apply')</button>
                                    </div>
                                    <span class="discountMessage mx-2"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </form>
        </div>
    </section>

    <!-- Shipping Address Edit Modal -->
    <div id="shippingModalShow" class="search-popup-two">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="login-container">
                        <div class="close-search theme-btn"><span class="fal fa-times"></span></div>
                        <div class="cart-single cart-single-1">
                                <div class="modal-content p-3">
                                    <form class="row g-3 updateShippingAddressForm" action="" method="post">
                                        @csrf
                                        <div class="checkout-left-container" id="shippingInfoEditModalBody">
                                            <input type="hidden" class="form-control" name="id" id="id">
                                            <div class="col-md-12 d-flex">
                                                <div class="col-6 pe-2">
                                                    <input type="text" class="cmn-input" name="firstname" id="firstname" placeholder="@lang('Enter First Name')" required>
                                                </div>
                                                <div class="col-6">
                                                    <input type="text" class="cmn-input" name="lastname" id="lastname" placeholder="@lang('Enter Last Name')" required>
                                                </div>
                                            </div>
                                            <div class="col-md-12 d-flex">
                                                <div class="col-6 pe-2">
                                                    <input type="email" class="cmn-input" name="email" id="email" placeholder="@lang('Enter Email')" required>
                                                </div>
                                                <div class="col-6">
                                                    <input class="cmn-input" name="phone" id="phone" type="tel" placeholder="@lang('Enter Phone')" required>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <input type="text" class="cmn-input" placeholder="@lang('Apartment, Street Address')" name="address" id="address" required>
                                            </div>
                                            <div class="col-md-12 d-flex">
                                                <div class="col-6 pe-2">
                                                    <input type="text" class="cmn-input" placeholder="@lang('Enter State')" name="state" id="state" required>
                                                </div>
                                                <div class="col-6">
                                                    <input type="text" class="cmn-input" name="zipCode" id="zipCode" placeholder="@lang('Enter zip Code')" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="checkout-left-title">
                                            <button type="submit" class="btn-1">@lang('Confirm')</button>
                                        </div>
                                    </form>
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        //modal show
        $('.modalShow').on('click', function() {
            $('#shippingModalShow').addClass('popup-visible');
        });
        //modal Hide
        $('.close-search,.search-popup-two .overlay-layer').on('click', function() {
            $('#shippingModalShow').removeClass('popup-visible');
        });

        var currencySymbol = '{{ basicControl()->currency_symbol }}';
        var subtotal = parseFloat('{{ Cart::getTotal() }}');


        $(document).ready(function() {
            $('.password-group').hide();
            $('#create_account').on('change', function() {
                if ($(this).is(':checked')) {
                    $('.password-group').slideDown();
                } else {
                    $('.password-group').slideUp();
                }
            });
            $('#billing_address_same_as_shipping_address').on('change', function() {
                if ($(this).is(':checked')) {
                    $('.billing-address-group').slideUp();
                } else {
                    $('.billing-address-group').slideDown();
                }
            });

            @auth()
                $('.addNewAddressForm').hide();
            @endauth

            $('input[name="chooseAddress"]').click(function(){
                $('.addNewAddressForm').slideUp();
                $('#addNewAddressBtn').prop('checked', false);

            });

            $('#addNewAddressBtn').on('change', function() {
                if ($(this).is(':checked')) {
                    $('.addNewAddressForm').slideDown();
                    $('input[name="chooseAddress"]').prop('checked', false);
                } else {
                    $('.addNewAddressForm').slideUp();
                    $('input[name="chooseAddress"]').prop('checked', true);
                }
            });

            let content = @json(Cart::getContent());
            // console.log(content)
            $('#cartItems').val(JSON.stringify(content));

            var productsId = [];
            Object.keys(content).forEach(productId => {
                productsId.push(content[productId].attributes.product_id);
            });

            $.ajax({
                type: 'POST',
                url: '{{ route("get.shipping.charge") }}',
                data: {
                    productsId: productsId,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    $('.shippingValue').text(currencyPosition(response.shipping_charge));
                    $('.taxValue').text(currencyPosition(response.tax));
                    $('.vatValue').text(currencyPosition(response.vat));

                    $('#shipping_charge').val(response.shipping_charge);
                    $('#tax').val(response.tax);
                    $('#vat').val(response.vat);
                    updateTotal();
                }
            });
            updateTotal();
            handleValidationErrors();
        });

        // Event listener for applying coupon
        $('#button-addon2').click(function() {
            var couponCode = $('input[name="coupon"]').val();

            $.ajax({
                type: 'POST',
                url: '{{ route("validate.coupon") }}',
                data: {
                    coupon_code: couponCode,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response) {
                        var isAuthenticated = {{ Auth::check() ? 'true' : 'false' }};
                        var currentDate = new Date();
                        var endDate = new Date(response.end_date);
                        var itemTotalAmount = $('#total_amount').val();

                        if(isAuthenticated == true){
                            if(itemTotalAmount > response.discount){
                                if (endDate >= currentDate) {
                                    var discount = response.discount;
                                    var minimumOrderPrice = response.minimum_order_price;
                                    var currentTotal = parseFloat('{{ Cart::getTotal() }}');

                                    if (currentTotal >= minimumOrderPrice) {
                                        $('#button-addon2').prop('disabled', true);
                                        if (response.discount_type == 0) {
                                            $('#totalDiscount').text(currencyPosition(discount));
                                            $('.discountMessage').text('You got ' + currencyPosition(discount) + ' discount').css({ 'color': 'green' });
                                            updateTotal()
                                        }
                                        if (response.discount_type == 1) {
                                            let discountAmount = (currentTotal * discount / 100);
                                            $('#totalDiscount').text(currencyPosition(discountAmount));
                                            $('.discountMessage').text('You got ' + currencyPosition(discountAmount) + ' discount').css({ 'color': 'green' });
                                            updateTotal()
                                        }
                                    } else {
                                        $('#totalDiscount').text(currencyPosition(0));
                                        handleDiscountErrors('Minimum order price not met. ', 'red');
                                    }
                                } else {
                                    $('#totalDiscount').text(currencyPosition(0));
                                    handleDiscountErrors('Coupon has expired. ' + '', 'red');
                                }
                            }else {
                                handleDiscountErrors('Your purchase amount not met to get discount. ', 'red');
                            }
                        }else {
                            $('#totalDiscount').text(currencyPosition(0));
                            handleDiscountErrors('Please log in to use the discount.', 'red');
                        }
                    } else {
                        $('#totalDiscount').text(currencyPosition(0));
                        handleDiscountErrors('Invalid coupon code.', 'red');
                    }
                }
            });
        });

        //updateTotal start
        function updateTotal() {
            var totalShip = parseFloat($('.shippingValue').text().replace(currencySymbol, ''));
            var totalTax = parseFloat($('.taxValue').text().replace(currencySymbol, ''));
            var totalVat = parseFloat($('.vatValue').text().replace(currencySymbol, ''));
            var totalDiscount = parseFloat($('#totalDiscount').text().replace(currencySymbol, ''));
            var total = subtotal + totalShip + totalTax + totalVat;
            var grossTotal = total - totalDiscount;

            $('#totalAmount').text(currencyPosition(total));
            $('#grossAmount').text(currencyPosition(grossTotal));

            $('#discount').val(totalDiscount);
            $('#total_amount').val(grossTotal);
        }

        // Function to handle error states
        function handleDiscountErrors(message, color) {
            $('.discountMessage').text(message).css({'color': color});
            updateTotal();
        }

        $(document).on('submit', '.updateShippingAddressForm', function (event) {
            event.preventDefault();
            let formData = $(this).serialize();

            $.ajax({
                url: "{{ route('user.update.shipping.information') }}",
                method: 'POST',
                async: false,
                data: {
                    data: formData,
                    _token: '{{ csrf_token() }}',
                },
                success: function (response) {
                    Notiflix.Notify.success(response.message);
                    renderUpdatedShippingInfo(response.updatedShippingInfo);
                    $('#shippingModalShow').removeClass('popup-visible');
                }
            });

        })


        $(document).on('click', '.addPaymentInfo', function (){
            let content = @json(Cart::getContent());
            let contentArray = Object.values(content);
            let ids = contentArray.map(item => item.id);
            let num_of_items = contentArray.reduce((sum, item) => sum + parseInt(item.quantity), 0);
            let price = "{{ Cart::getTotal() }}";
            let contents = contentArray.map(item => ({
                id: item.id,
                quantity: item.quantity,
                item_price: item.price
            }));
            fbq('track', 'AddPaymentInfo', {
                contents: contents,
                content_ids: [ids],
                content_type: 'product',
                value: price,
                num_items: num_of_items,
                currency: @json(basicControl()->base_currency)
            });
        })


        function renderUpdatedShippingInfo(shippingInfo) {
            var newShippingInfoHTML = shippingInfo.address + ', ' +
                shippingInfo.state + ', ' +
                shippingInfo.zipCode + ', ' +
                shippingInfo.phone + ', ' +
                shippingInfo.email;

            var shippingInfoId = shippingInfo.id;
            $('#shipping_information_' + shippingInfoId + ' .form-check-label').html(newShippingInfoHTML);
        }


        function viewDetails(id) {
            Notiflix.Block.dots('#shippingInfoEditModalBody');
            $('.updateShippingAddressForm button[type="submit"]').prop('disabled', true);
            $.ajax({
                url: "{{ route('user.get.shipping.information') }}",
                method: 'POST',
                data: {
                    shippingInformationId: id,
                    _token: '{{ csrf_token() }}',
                },
                success: function (response) {
                    Notiflix.Block.remove('#shippingInfoEditModalBody');
                    $('.updateShippingAddressForm button[type="submit"]').prop('disabled', false);
                    $('#id').val(response.id);
                    $('#firstname').val(response.firstname);
                    $('#lastname').val(response.lastname);
                    $('#email').val(response.email);
                    $('#phone').val(response.phone);
                    $('#address').val(response.address);
                    $('#state').val(response.state);
                    $('#zipCode').val(response.zipCode);
                }
            });
        }


        function handleValidationErrors() {
            @if (session('errors'))
                var isBillingSame = @json(old('billing_address_same_as_shipping_address', false));
                $('#billing_address_same_as_shipping_address').prop('checked', isBillingSame).trigger('change');

                var isCreateAccount = @json(old('create_account', false));
                $('#create_account').prop('checked', isCreateAccount).trigger('change');

                var hasNewShippingAddress = @json(old('new_shipping_address', false));
                if (hasNewShippingAddress) {
                    $('input[name="chooseAddress"]').prop('checked', false);
                    $('#addNewAddressBtn').prop('checked', true);
                    $('.addNewAddressForm').slideDown();
                }
            @endif
        }
    </script>
@endpush
