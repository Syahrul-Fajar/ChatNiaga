@extends($theme.'layouts.user')
@section('title',trans('Order View'))
@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-end">
                <div class="col-sm mb-2 mb-sm-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-no-gutter">
                            <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('user.dashboard') }}">@lang("Dashboard")</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">@lang("My Order List")</li>
                            <li class="breadcrumb-item active" aria-current="page">@lang("Order Details")</li>
                        </ol>
                    </nav>
                    <div class="d-flex align-items-center">
                        <h1 class="page-header-title m-0">
                            Order #{{ $orderNumber }}
                        </h1>
                        @if($productPurchaseInfo->order)
                            <span class="badge bg-soft-dark mx-2 {{ $productPurchaseInfo->order->statusClass($productPurchaseInfo->order->status) }}">{{ __($productPurchaseInfo->order->getStatus($productPurchaseInfo->order->status)) }}</span>
                        @else
                            <span class="badge bg-soft-danger text-danger mx-2"><span class="legend-indicator bg-danger"></span>@lang('Incomplete')</span>
                        @endif
                        @if($productPurchaseInfo->order != null && $productPurchaseInfo->order->payment_status == 1)
                            <span class="badge bg-soft-success text-success mx-2"><span class="legend-indicator bg-success"></span>@lang('Paid')</span>
                        @else
                            <span class="badge bg-soft-danger text-danger mx-2"><span class="legend-indicator bg-danger"></span>@lang('Unpaid')</span>
                        @endif
                        <span class="">{{ dateTime($productPurchaseInfo->created_at) }}</span>

                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8 mb-3 mb-lg-0">
                <div class="card mb-3 mb-lg-5">
                    <!-- Header -->
                    <div class="card-header card-header-content-between">
                        <div class="d-flex">
                            <h4 class="card-header-title">@lang('Order Details') <span class="badge bg-soft-dark text-dark orderItemCount">{{ $orderItemCount }}</span></h4>
                            @if($productPurchaseInfo->order)
                                <span class="badge bg-soft-dark mx-2 {{ $productPurchaseInfo->order->statusClass($productPurchaseInfo->order->status) }}">{{ __($productPurchaseInfo->order->getStatus($productPurchaseInfo->order->status)) }}</span>
                            @else
                                <span class="badge bg-soft-danger text-danger mx-2"><span class="legend-indicator bg-danger"></span>@lang('Incomplete')</span>
                            @endif
                            @if($productPurchaseInfo->order != null && $productPurchaseInfo->order->payment_status == 1)
                                <span class="badge bg-soft-success text-success mx-2"><span class="legend-indicator bg-success"></span>@lang('Paid')</span>
                            @else
                                <span class="badge bg-soft-danger text-danger mx-2"><span class="legend-indicator bg-danger"></span>@lang('Unpaid')</span>
                            @endif
                        </div>
                    </div>
                    <!-- End Header -->

                    <!-- Body -->
                    <div class="card-body">
                        @foreach($productPurchaseInfo->productPurchaseDetails as $details)
                            <div class="parent">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <div class="avatar avatar-xl">
                                            <img class="img-fluid" src="{{ $details->image }}" alt="Image">
                                        </div>
                                    </div>

                                    <div class="flex-grow-1 ms-3">
                                        <div class="row">
                                            <div class="col-md-6 mb-3 mb-md-0">
                                                <a class="h5 d-block" href="#">{{ $details->product_name }}</a>
                                                @foreach($details->variants as $key => $value)
                                                    <div class="fs-6 text-body">
                                                        <span>{{ $key }}:</span>
                                                        <span class="fw-semibold">{{ $value }}</span>
                                                    </div>
                                                @endforeach
                                                <span>seller: <span class="fw-semibold">{{ $details->vendor->firstname . ' '. $details->vendor->lastname }}</span></span>
                                            </div>
                                            <div class="col col-md-2 align-self-center">
                                                <h5>{{ currencyPosition($details->price) }}</h5>
                                            </div>
                                            <div class="col col-md-2 align-self-center">
                                                <h5>{{ $details->quantity }}</h5>
                                            </div>
                                            <div class="col col-md-2 align-self-center text-end">
                                                <h5>{{ currencyPosition($details->price * $details->quantity) }}</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                            </div>
                        @endforeach

                        <div class="row justify-content-md-end mb-3">
                            <div class="col-md-8 col-lg-7">
                                <dl class="row text-sm-end">
                                    <dt class="col-sm-6">@lang('Subtotal:')</dt>
                                    <dd class="col-sm-6 subtotalPrice">{{ currencyPosition($productPurchaseInfo->sub_total) }}</dd>
                                    <dt class="col-sm-6">@lang('Shipping fee:')</dt>
                                    <dd class="col-sm-6">{{ currencyPosition($productPurchaseInfo->shipping_charge) }}</dd>
                                    <dt class="col-sm-6">@lang('Tax:')</dt>
                                    <dd class="col-sm-6">{{ currencyPosition(0) }}</dd>
                                    <dt class="col-sm-6">@lang('Total:')</dt>
                                    <dd class="col-sm-6 totalPrice">{{ currencyPosition($productPurchaseInfo->total) }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>


                @include($theme.'partials.shipping_activity')

            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-header-title">@lang('Information')</h4>
                    </div>
                    <!-- Body -->
                    <div class="card-body">
                        <ul class="list-group list-group-flush list-group-no-gutters">
                            <li class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5>@lang('Seller')</h5>
                                </div>
                                <a class="d-flex align-items-center" href="javascript:void(0)">
                                    <div class="avatar avatar-circle">
                                        <img class="avatar-img" src="{{ getFile($productPurchaseInfo->productPurchaseDetails[0]->vendor->image_driver, $productPurchaseInfo->productPurchaseDetails[0]->vendor->image) }}" alt="Image">
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <span class="text-body text-inherit">{{ optional(optional($productPurchaseInfo->productPurchaseDetails[0])->vendor)->firstname . ' ' . optional(optional($productPurchaseInfo->productPurchaseDetails[0])->vendor)->lastname }}</span>
                                    </div>
                                    <div class="flex-grow-1 text-end">
                                        <i class="bi-chevron-right text-body"></i>
                                    </div>
                                </a>
                            </li>
                            <li class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5>@lang('Seller Contact')</h5>
                                </div>
                                <ul class="list-unstyled list-py-2 text-body">
                                    <li><i class="bi-at me-2"></i>{{ optional(optional($productPurchaseInfo->productPurchaseDetails[0])->vendor)->email ?? '' }}</li>
                                    <li><i class="bi-phone me-2"></i>{{ optional(optional($productPurchaseInfo->productPurchaseDetails[0])->vendor)->phone_code.' '.optional(optional($productPurchaseInfo->productPurchaseDetails[0])->vendor)->phone ?? '' }}</li>
                                </ul>
                            </li>
                            <li class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5>@lang('Shipping info')</h5>
                                </div>
                                @if($productPurchaseInfo->order_type == 'ONLINE_STORE' && $productPurchaseInfo->shippingInformation != null)
                                    <ul class="list-unstyled list-py-2 text-body">
                                        <li><i class="bi bi-info me-2"></i>@lang($productPurchaseInfo->shippingInformation->firstname.' '.$productPurchaseInfo->shippingInformation->lastname)</li>
                                        <li class="pt-0"><i class="bi-at me-2"></i>{{ $productPurchaseInfo->shippingInformation->email }}</li>
                                        <li class="pt-0"><i class="bi-phone me-2"></i>{{ $productPurchaseInfo->shippingInformation->phone }}</li>
                                        <li class="pt-0"><i class="bi bi-geo-alt me-2"></i>{{ $productPurchaseInfo->shippingInformation->address.', '.$productPurchaseInfo->shippingInformation->state.', '.$productPurchaseInfo->shippingInformation->zipCode }}</li>
                                    </ul>
                                @else
                                    <span class="d-block text-body">@lang('N/A')</span>
                                @endif
                            </li>

                            <li class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5>@lang('Billing info')</h5>
                                </div>
                                @if($productPurchaseInfo->order_type == 'ONLINE_STORE' && $productPurchaseInfo->billingInformation != null)
                                    <ul class="list-unstyled list-py-2 text-body">
                                        <li><i class="bi bi-info me-2"></i>@lang($productPurchaseInfo->billingInformation->firstname.' '.$productPurchaseInfo->billingInformation->lastname)</li>
                                        <li class="pt-0"><i class="bi-at me-2"></i>{{ $productPurchaseInfo->billingInformation->email }}</li>
                                        <li class="pt-0"><i class="bi-phone me-2"></i>{{ $productPurchaseInfo->billingInformation->phone }}</li>
                                        <li class="pt-0"><i class="bi bi-geo-alt me-2"></i>{{ $productPurchaseInfo->billingInformation->address.', '.$productPurchaseInfo->billingInformation->state.', '.$productPurchaseInfo->billingInformation->zipCode }}</li>
                                    </ul>
                                @else
                                    <span class="d-block text-body">@lang('N/A')</span>
                                @endif
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')

@endpush

@push('css-lib')

@endpush

@push('js-lib')

@endpush

@push('script')


@endpush

