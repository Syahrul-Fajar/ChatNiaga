@extends($theme . 'layouts.app')
@section('title',trans('Order Confirmation'))
@section('content')

    <!-- order-confirm-start -->
    <section class="checkout">
        <div class="container">
            <div class="order-box">
                <div class="order-title">
                    <p>@lang('Thank You. Your order has been received.')</p>
                </div>
                @if($productPurchaseInfo)
                <div class="order-details">
                    <div class="table-responsive">

                            <table class="table table-borderless mb-0">
                                <thead>
                                <tr>
                                    <th scope="col">@lang('Order No')</th>
                                    <th scope="col">@lang('Order Date')</th>
                                    <th scope="col">@lang('Payment Type')</th>
                                    <th scope="col">@lang('Shipping Address')</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td data-label="Order No">
                                        <span>#{{ $productPurchaseInfo->order_number }}</span>
                                    </td>
                                    <td data-label="Order Date">
                                        <span>{{ dateTime($productPurchaseInfo->created_at) }}</span>
                                    </td>
                                    <td data-label="Payment Type">
                                        <span>{{ optional($productPurchaseInfo->order)->payment_type == 0 ? __('Cash On Delivery') : __('Payment with '.optional(optional($productPurchaseInfo->order)->gateway)->name) }}</span>
                                    </td>
                                    <td data-label="Shipping Address">
                                        <span>{{ optional($productPurchaseInfo->shippingInformation)->address }}</span><br>
                                        <span>{{ optional($productPurchaseInfo->shippingInformation)->phone }}</span><br>
                                        <span>{{ optional($productPurchaseInfo->shippingInformation)->email }}</span>
                                    </td>
                                </tr>
                                </tbody>
                            </table>


                    </div>
                </div>

                <div class="order-letter">
                    <div class="invoice mb-4">
                        <span class="font-weight-bold d-block mt-4">@lang('Hello, ')<strong>{{ optional($productPurchaseInfo->shippingInformation)->firstname. ' '. optional($productPurchaseInfo->shippingInformation)->lastname }}</strong> </span>
                        <span>@lang('You order has been confirmed and will be shipped in next few days!')</span>
                        <div class="product border-bottom border-top table-responsive mt-5">
                            <div class="table-responsive">

                                <table class="table table-borderless align-middle">
                                    <thead>
                                    <tr>
                                        <th>@lang('Product')</th>
                                        <th>@lang('Quantity')</th>
                                        <th>@lang('Price')</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($productPurchaseInfo->productPurchaseDetails as $data)
                                        <tr class="orderConfirmTr">
                                            <td data-label="Product">
                                                <div class="mr-3"><img src="{{ $data->image }}" alt="user"
                                                                       class="rounded-circle">
                                                    <span class="font-weight-bold text-dark">@lang($data->product_name)</span>
                                                </div>
                                            </td>
                                            <td data-label="Quantity">
                                                <div class="product-qty"><span class="d-block text-dark">{{ $data->quantity }}</span>
                                                </div>
                                            </td>
                                            <td data-label="Price">
                                                <div class="text-right">
                                                    <span class="font-weight-bold text-dark">{{ currencyPosition($data->price) }}</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach

                                    <tr>
                                        <td colspan="2">
                                            <div class="text-end"><span class="font-weight-bold text-dark">@lang('Total - ')</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-right"><span class="font-weight-bold text-dark">{{ currencyPosition($productPurchaseInfo->total) }}</span>
                                            </div>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <p>@lang('We will be sending shipping confirmation email when the item shipped successfully!')</p>
                        <p class="font-weight-bold mb-0">@lang('Thanks for shopping with us!')</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>

    <!-- order-confirm-end -->


    @if($productPurchaseInfo)
        <script>
            fbq('track', 'Purchase', {
                content_order_number: {{ $productPurchaseInfo->order_number }},
                content_type: 'Product Purchase',
                value: {{ $productPurchaseInfo->total }},
                currency: '{{ basicControl()->base_currency }}'
            });
        </script>
    @endif

@endsection


