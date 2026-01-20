@extends('admin.layouts.app')
@section('page_title',__('Order Invoice'))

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
                            <li class="breadcrumb-item active" aria-current="page">@lang("Orders")</li>
                        </ol>
                    </nav>
                    <h1 class="page-header-title">@lang("Invoice")</h1>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8 mb-5 mb-lg-0 mx-auto">
                <div class="card card-lg mb-5">
                    <div class="card-body" id="printable-area">
                        <div class="row justify-content-lg-between">
                            <div class="col-sm order-2 order-sm-1 mb-3">
                                <div class="mb-2">
                                    <img src="{{ getFile(basicControl()->logo_driver, basicControl()->logo) }}" alt="{{ basicControl()->site_title }}">
                                </div>
                            </div>

                            <div class="col-sm-auto order-1 order-sm-2 text-sm-end mb-3">
                                <div class="mb-3">
                                    <h2>@lang('Invoice #')</h2>
                                    <span class="d-block">{{ $productPurchaseInfo->order_number }}</span>
                                </div>
                                @if($productPurchaseInfo->order_type == 'ONLINE_STORE' && $productPurchaseInfo->shippingInformation != null)
                                    <address class="text-dark">
                                        {{ optional($productPurchaseInfo->shippingInformation)->address }}<br>
                                        {{ optional($productPurchaseInfo->shippingInformation)->state }}<br>
                                        {{ optional($productPurchaseInfo->shippingInformation)->zipCode }}
                                    </address>
                                @else
                                @endif
                            </div>
                        </div>

                        <div class="row justify-content-md-between mb-3">
                            <div class="col-md">
                                <h4>@lang('Bill to:')</h4>
                                @if($productPurchaseInfo->order_type == 'ONLINE_STORE' && $productPurchaseInfo->billingInformation != null)
                                    <h4>@lang(optional($productPurchaseInfo->billingInformation)->firstname.' '.optional($productPurchaseInfo->billingInformation)->lastname)</h4>
                                    <address>
                                        {{ optional($productPurchaseInfo->billingInformation)->address }}<br>
                                        {{ optional($productPurchaseInfo->billingInformation)->state }}<br>
                                        {{ optional($productPurchaseInfo->billingInformation)->zipCode }}
                                    </address>
                                @else
                                    <h4>@lang('N/A')</h4>
                                @endif
                            </div>
                            <!-- End Col -->

                            <div class="col-md text-md-end">
                                <dl class="row">
                                    <dt class="col-sm-6">@lang('Invoice date:')</dt>
                                    <dd class="col-sm-6">{{ dateTime($productPurchaseInfo->created_at) }}</dd>
                                </dl>
                                <dl class="row">
                                    <dt class="col-sm-6">@lang('Order Status:')</dt>
                                    <dd class="col-sm-6 {{ $productPurchaseInfo->order->payment_status == 1 ? 'text-success' : 'text-danger' }}">@lang($productPurchaseInfo->order->payment_status == 1 ? 'Paid' : 'Unpaid')</dd>
                                </dl>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-borderless table-nowrap table-align-middle">
                                <thead class="thead-light">
                                    <tr>
                                        <th>@lang('Item')</th>
                                        <th>@lang('Quantity')</th>
                                        <th>@lang('Rate')</th>
                                        <th class="table-text-end">@lang('Amount')</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($productPurchaseInfo->productPurchaseDetails as $item)
                                        <tr>
                                            <th>@lang(Illuminate\Support\Str::limit($item->product_name, 50))</th>
                                            <td>{{ $item->quantity }}</td>
                                            <td>{{ currencyPosition($item->price) }}</td>
                                            <td class="table-text-end">{{ currencyPosition($item->quantity * $item->price) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <hr class="my-5">

                        <div class="row justify-content-md-end mb-3">
                            <div class="col-md-8 col-lg-7">
                                <dl class="row text-sm-end">
                                    <dt class="col-sm-6">@lang('Subtotal:')</dt>
                                    <dd class="col-sm-6">{{ currencyPosition($productPurchaseInfo->sub_total) }}</dd>
                                    <dt class="col-sm-6">@lang('Charge:')</dt>
                                    <dd class="col-sm-6">{{ currencyPosition($productPurchaseInfo->shipping_charge + $productPurchaseInfo->tax + $productPurchaseInfo->vat) }}</dd>
                                    <dt class="col-sm-6">@lang('Discount:')</dt>
                                    <dd class="col-sm-6 text-danger">{{ $productPurchaseInfo->discount > 0 ? '-'.currencyPosition($productPurchaseInfo->discount) : 0 }}</dd>
                                    <dt class="col-sm-6">@lang('Total:')</dt>
                                    <dd class="col-sm-6">{{ currencyPosition($productPurchaseInfo->total) }}</dd>
                                </dl>
                            </div>
                        </div>

                        <div class="mb-3">
                            <h3>@lang('Thank you!')</h3>
                            <p>@lang('If you have any questions concerning this invoice, contact with seller or admin')</p>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end d-print-none gap-3">
                    <a class="btn btn-primary" href="javascript:void(0)" onclick="printInvoice()">
                        <i class="bi-printer me-1"></i> @lang('Print Invoice')
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

<script>
    function printInvoice() {
        var printContents = document.getElementById('printable-area').innerHTML;
        var originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
    }
</script>
