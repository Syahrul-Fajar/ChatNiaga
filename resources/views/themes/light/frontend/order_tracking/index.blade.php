@extends($theme . 'layouts.app')
@section('title',trans('Order Tracking'))
@section('content')
    <section class="order-tracking">
        <div id="order" class="order">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div  class="order-wrapper">
                            <form action="{{ route('order_tracking') }}" method="get" id="order-form">
                                <label for="order_id" class="form-label trakingLebel required">@lang('Order Number')</label>
                                <input class="form-control"  placeholder="@lang('Enter order Number')" value="{{ old('order_number', request()->order_number) }}" name="order_number" type="text" id="order_id" required>
                                @if (request()->has('order_number') && is_null($productPurchaseInfo))
                                    <div class="text-danger">@lang('Incorrect Order Number')</div>
                                @endif
                                <button class="w-100 btn-1 mt_30 order-submit orderTrackingBtn" type="submit">@lang('Track Order') <span></span></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @if(isset($productPurchaseInfo))
            <div id="tracking" class="tracking">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="tracking-wrapper">
                                <div class="order-info-box">
                                    <div class="order-info-list">
                                        <ul>
                                            <li><p>@lang('Order Number : ')</p> <span>{{ '#'.$productPurchaseInfo->order_number }}</span></li>
                                            <li><p>@lang('Order Date : ')</p> <span>{{ dateTime($productPurchaseInfo->created_at) }}</span></li>
                                            <li>
                                                @if($productPurchaseInfo->order != null)
                                                    <p>@lang('Order Status : ')</p> <span class="{{ $productPurchaseInfo->order->statusClass($productPurchaseInfo->order->status) }}">{{ $productPurchaseInfo->order->getStatus($productPurchaseInfo->order->status) }}</span>
                                                @else
                                                    <p>@lang('Order Status : ')</p> <span class="text-danger">@lang('Incompleted')</span>
                                                @endif
                                            </li>
                                            <li><p>@lang('Payment Method : ')</p> <span>{{ optional($productPurchaseInfo->order)->gateway_id != null ? optional(optional($productPurchaseInfo->order)->gateway)->name : 'Cash On Delivery (COD)' }}</span></li>
                                            <li><p>@lang('Payment Status : ')</p> <span class="{{ optional($productPurchaseInfo->order)->payment_status == 1 ? 'text-success' : 'text-danger' }}">{{ optional($productPurchaseInfo->order)->payment_status == 1 ? 'Paid' : 'Unpaid' }}</span></li>
                                        </ul>
                                    </div>
                                    <div class="order-info-list">
                                        <ul>
                                            <li><p>@lang('Full Name : ')</p> <span>{{ optional($productPurchaseInfo->shippingInformation)->firstname.' '.optional($productPurchaseInfo->shippingInformation)->lastname }}</span></li>
                                            <li><p>@lang('Phone : ')</p> <span>{{ optional($productPurchaseInfo->shippingInformation)->phone }}</span></li>
                                            <li><p>@lang('Address : ')
                                                </p> <span>{{ optional($productPurchaseInfo->shippingInformation)->address.', '.optional($productPurchaseInfo->shippingInformation)->state.', '.optional($productPurchaseInfo->shippingInformation)->zipCode }}</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="order-table">
                                    <div class="table-responsive overflow-hidden">
                                        <h4 class="mb_10">@lang('Product')</h4>
                                        <table class="table table-striped align-middle">
                                            <thead>
                                                <tr>
                                                    <th scope="col">#</th>
                                                    <th scope="col">@lang('Image')</th>
                                                    <th scope="col">@lang('Product')</th>
                                                    <th scope="col">@lang('Amount')</th>
                                                    <th scope="col">@lang('Quantity')</th>
                                                    <th scope="col">@lang('Total')</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($productPurchaseInfo->productPurchaseDetails as $item)
                                                    <tr>
                                                        <td data-label="Transaction ID">
                                                            <span>{{ $loop->iteration }}</span>
                                                        </td>
                                                        <td data-label="Gateway">
                                                            <span>
                                                                <img class="customImg" src="{{ $item->image }}" alt="">
                                                            </span>
                                                        </td>
                                                        <td data-label="Amount">
                                                            <span>@lang(\Illuminate\Support\Str::limit($item->product_name, 60))</span>
                                                            <p>
                                                                @foreach($item->variants as $k => $v)
                                                                    @lang($k.' : '.$v.', ')
                                                                @endforeach
                                                            </p>
                                                        </td>
                                                        <td data-label="Charge">
                                                            <span>{{ currencyPosition($item->price) }}</span>
                                                        </td>
                                                        <td data-label="Quantity">
                                                            <span class="Quantity">{{ $item->quantity }}</span>
                                                        </td>
                                                        <td data-label="Total">
                                                            <span>{{ currencyPosition($item->price * $item->quantity) }}</span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        <div class="table-info">
                                            <ul>
                                                <li><p>@lang('Shipping Charge : ')</p> <span> {{ currencyPosition($productPurchaseInfo->shipping_charge) }}</span></li>
                                                <li><p>@lang('Tax : ') </p><span> {{ currencyPosition($productPurchaseInfo->tax) }}</span></li>
                                                <li><p>@lang('Vat : ') </p><span> {{ currencyPosition($productPurchaseInfo->vat) }}</span></li>
                                                <li><p>@lang('Discount : ')</p> <span> {{ currencyPosition($productPurchaseInfo->discount) }}</span></li>
                                                <li><p>@lang('Total Amount : ')</p> <span> {{ currencyPosition($productPurchaseInfo->total) }}</span></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </section>
@endsection

@push('script')
    <script>

    </script>
@endpush

