@extends('admin.layouts.app')
@section('page_title',__('Refund Order Details'))
@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-end">
                <div class="col-sm mb-2 mb-sm-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-no-gutter">
                            <li class="breadcrumb-item"><a class="breadcrumb-link" href="javascript:void(0)">@lang("Dashboard")</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">@lang("Manage Orders")</li>
                            <li class="breadcrumb-item" aria-current="page">@lang("Refunds")</li>
                            <li class="breadcrumb-item active" aria-current="page">@lang("Details")</li>
                        </ol>
                    </nav>
                    <div class="d-flex align-items-center">
                        <h1 class="page-header-title m-0">
                            Order #{{ $orderNumber }}
                        </h1>
                        @if($productPurchaseInfo->order->payment_status == 1)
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
                                <span class="badge text-danger">@lang('Unpaid')</span>
                            @endif
                        </div>
                        @if($productPurchaseInfo->order_type == 'ONLINE_STORE')
                            <div>
                                <a class="btn btn-sm btn-primary actionBtn position-relative" id="dropdownMenuButton"
                                   data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-bars pr-2"></i> @lang('Action')
                                </a>
                                <div class="dropdown-menu action-dropdown" aria-labelledby="dropdownMenuButton">
                                    @if(optional($productPurchaseInfo->order)->payment_status == 1 && optional($productPurchaseInfo->order)->status == 5)
                                        <button class="dropdown-item refunded {{ optional($productPurchaseInfo->order)->status == 6 ? 'shippingStatusBG' : '' }}"
                                                type="button" data-bs-toggle="modal" data-bs-target="#stageChange" {{ optional($productPurchaseInfo->order)->status >= 6 ? 'disabled' : ''}}>@lang(optional($productPurchaseInfo->order)->status != 6 ? 'Refund' : 'Refunded')
                                        </button>
                                    @else
                                        <button class="dropdown-item" type="button" title="@lang('Refund not available due to payment or refund time limit')">@lang('Order has already been refunded')</button>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                    <!-- End Header -->

                    <!-- Body -->
                    <div class="card-body">
                        @foreach($productPurchaseInfo->productPurchaseDetails as $details)
                            <div class="parent">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <div class="avatar avatar-xl">
                                            <img class="img-fluid" src="{{ $details->image }}" alt="Image Description">
                                        </div>
                                    </div>

                                    <div class="flex-grow-1 ms-3">
                                        <div class="row">
                                            <div class="col-md-5 mb-3 mb-md-0">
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
                                            <div class="col col-md-1 align-self-center text-end">
                                                <h5 class="text-center">
                                                    <a href="#" class="text-danger {{ ($productPurchaseInfo->order_type == 'ONLINE_STORE' && (optional($productPurchaseInfo->order)->exists && optional($productPurchaseInfo->order)->status < 3)) ? 'removeOrderItem' : '' }}"
                                                       data-product_purchase_details_id="{{ $details->id }}">
                                                        <i class="bi-trash"></i>
                                                    </a>
                                                </h5>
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

                @include('admin.product_orders.partials.shipping_activity')
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-header-title">@lang('Customer')</h4>
                    </div>
                    <!-- Body -->
                    <div class="card-body">
                        <ul class="list-group list-group-flush list-group-no-gutters">
                            <li class="list-group-item">
                                <a class="d-flex align-items-center" href="{{ route('admin.user.view.profile', $productPurchaseInfo->user->id) }}">
                                    <div class="avatar avatar-circle">
                                        <img class="avatar-img" src="{{ getFile($productPurchaseInfo->user->image_driver, $productPurchaseInfo->user->image) }}" alt="Image">
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <span class="text-body text-inherit">{{ $productPurchaseInfo->user->firstname . ' ' . $productPurchaseInfo->user->lastname }}</span>
                                    </div>
                                    <div class="flex-grow-1 text-end">
                                        <i class="bi-chevron-right text-body"></i>
                                    </div>
                                </a>
                            </li>

                            <li class="list-group-item">
                                <a class="d-flex align-items-center" id="beforePurchaseInfo" data-orders="{{ json_encode($beforePurchaseInfo['order_number']) }}" href="javascript:void(0)">
                                    <div class="icon icon-soft-info icon-circle">
                                        <i class="bi-basket"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <span class="text-body text-inherit">@lang($beforePurchaseInfo['beforeOrderCount'].' orders done before')</span>
                                    </div>
                                    <div class="flex-grow-1 text-end">
                                        <i class="bi-chevron-right text-body"></i>
                                    </div>
                                </a>
                            </li>
                            <li class="list-group-item">
                                <div class="d-flex align-items-center">
                                    <div class="icon icon-soft-info icon-circle">
                                        <i class="bi-basket"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <span class="text-body text-inherit">@lang($beforePurchaseInfo['beforeOrderProductCount'].' products purchased before')</span>
                                    </div>
                                    <div class="flex-grow-1 text-end">
                                        <i class="bi-chevron-right text-body"></i>
                                    </div>
                                </div>
                            </li>

                            <li class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5>@lang('Contact info')</h5>
                                </div>

                                <ul class="list-unstyled list-py-2 text-body">
                                    <li><i class="bi-at me-2"></i>{{ $productPurchaseInfo->shippingInformation->email ?? $productPurchaseInfo->user->email }}</li>
                                    <li><i class="bi-phone me-2"></i>{{ $productPurchaseInfo->shippingInformation->phone ?? $productPurchaseInfo->user->phone }}</li>
                                </ul>
                            </li>


                            <li class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5>@lang('Shipping address')</h5>
                                </div>
                                @if($productPurchaseInfo->order_type == 'ONLINE_STORE')
                                    <span class="d-block text-body">
                                    {{ $productPurchaseInfo->shippingInformation->address }}<br>
                                    {{ $productPurchaseInfo->shippingInformation->state }}<br>
                                    {{ $productPurchaseInfo->shippingInformation->zipCode }}<br>
                                </span>
                                @else
                                    <span class="d-block text-body">N/A</span>
                                @endif
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- stageChange Modal -->
    <div class="modal fade" id="stageChange" tabindex="-1" role="dialog" aria-labelledby="primary-header-modalLabel" data-bs-backdrop="static"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="deleteModalLabel"><i
                            class="bi bi-check2-square"></i> @lang("Confirmation")</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{route('admin.product.order.stage.change',$productPurchaseInfo->order->id)}}" method="post" class="setRoute">
                    @csrf
                    <input type="hidden" class="stage" name="status" value="">
                    <input type="hidden" name="order_number" value="{{ $orderNumber }}">
                    <div class="modal-body">
                        <p>@lang("Do you want to change") `<span class="page-name">
                            <strong>{{ $productPurchaseInfo->order->getStatus($productPurchaseInfo->order->status) }}</strong></span>` to `<strong><span class="changingStage"></span></strong>` @lang("stage?")
                        </p>
                        <div class="mb-4" id="cancelModalDiv">

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-white" data-bs-dismiss="modal">@lang('Close')</button>
                        <button type="submit" class="btn btn-primary">@lang('Confirm')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- stageChange End Modal -->
@endsection




@push('css-lib')

@endpush


@push('js-lib')

@endpush

@push('script')
    <script>
        "use strict";
        $(document).on('click', '.actionBtn', function () {
            $('.action-dropdown').toggleClass('show');
        });
        $(document).on('click', function (e) {
            if (!$(e.target).closest('.actionBtn').length && !$(e.target).closest('.action-dropdown').length) {
                $('.action-dropdown').removeClass('show');
            }
        });

        $(document).on('click', '.refunded', function () {
            $('.stage').val(6);
            $('.changingStage').text('refunded');
            $('.action-dropdown').removeClass('show');
        })


        //remove specific order item
        $(document).on('click', '.removeOrderItem', function () {
            let orderNumber = @json($orderNumber);
            let product_purchase_details_id = $(this).data('product_purchase_details_id');
            $.ajax({
                type: 'post',
                url: '{{ route("admin.product.orders.delete") }}',
                data: {
                    product_purchase_details_id: product_purchase_details_id,
                    orderNumber: orderNumber,
                    "_token": "{{ csrf_token() }}",
                },
                success: function(response) {
                    if (response.message === 'success'){
                        window.location.href = '{{ route('admin.product.order.list') }}';
                    }else {
                        $('.subtotalPrice').text(response.orderItemTotal);
                        $('.totalPrice').text(response.orderItemTotal);
                        $('.orderItemCount').text(response.orderItemCount);
                        Notiflix.Notify.success('Order Item Removed');
                    }
                },
            });
            $(this).closest('.parent').remove();
        })

        $(document).on('click', '#beforePurchaseInfo', function () {
            let userName = @json($productPurchaseInfo->user->username);
            let orderNumbers = $(this).data('orders');
            let url = "{{ route('admin.product.user.before.orders', ['userName' => ':userName']) }}";
            url = url.replace(':userName', userName);

            $.ajax({
                type: 'post',
                url: url,
                data: {
                    userName: userName,
                    orderNumbers: orderNumbers,
                    "_token": "{{ csrf_token() }}",
                },
                success: function(response) {
                    if (response.redirect_url) {
                        window.open(response.redirect_url, '_blank')
                    }
                },
            });
        })

    </script>
@endpush



