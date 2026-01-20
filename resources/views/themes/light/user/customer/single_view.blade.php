@extends($theme.'layouts.user')
@section('title',trans('Order View'))
@section('content')

    <div class="container-fluid">
        <div class="main row">
            <div class="col-lg-12 d-flex">
                <div class="col-lg-8 customCard">
                    <div class="dashboard-heading">
                        <h4 class="mb-0">@lang('Order Details - ')#{{ $orderNumber }}</h4>
                    </div>
                    <table class="table table-hover nowrap w-100">
                        <thead>
                        <tr>
                            <th>@lang("SL No.")</th>
                            <th>@lang("Product")</th>
                            <th>@lang("Attributes")</th>
                            <th>@lang("Product Price")</th>
                            <th>@lang("Product Qty")</th>
                            <th>@lang("Order Date")</th>
                            <th>@lang("Status")</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($orderItem->productPurchaseDetails as $data)
                            @if($data->vendor_id == Auth::id())
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex">
                                            <img class="product_image" src="{{ $data->image }}" alt=""/>
                                            <p class="ms-2 my-auto">{{ $data->product_name }}</p>
                                        </div>
                                    </td>
                                    <td>
                                        @foreach($data->variants as $key => $value)
                                            @if($value !== null)
                                                <span>{{ ucfirst($key) . ' : ' . ucfirst($value) }}</span>
                                            @endif
                                        @endforeach
                                    </td>
                                    <td> {{ currencyPosition(getAmount($data->price)) }}</td>
                                    <td> {{ $data->quantity }}</td>

                                    <td>{{ dateTime($orderItem->created_at) }}</td>
                                    <td>
                                        @if($orderItem->order)
                                            <span class="badge {{ optional($orderItem->order)->statusClass(optional($orderItem->order)->status) }}">{{ __(optional($orderItem->order)->getStatus(optional($orderItem->order)->status)) }}</span>
                                        @else
                                            <span class="badge text-danger">@lang('Unpaid')</span>
                                        @endif
                                    </td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td class="text-center py-3" colspan="5">@lang('No data found')</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="col-lg-4 px-4">
                    <div class="customCard">
                        <div class="mb-3 d-flex justify-content-between">
                            <h4 class="card-title mb-0">@lang('Customer Information')</h4>
                            @if($orderItem->order)
                                <span class="badge {{ $orderItem->order->statusClass(optional($orderItem->order)->status) }}">{{ __($orderItem->order->getStatus(optional($orderItem->order)->status)) }}</span>
                            @else
                                <span class="badge text-danger">@lang('Unpaid')</span>
                            @endif
                        </div>
                        <div>
                            <ul class="list-group">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>@lang('First Name')</span>
                                    <span>{{ optional($orderItem->shippingInformation)->firstname }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>@lang('Last Name')</span>
                                    <span>{{ optional($orderItem->shippingInformation)->lastname }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>@lang('Phone')</span>
                                    <span>{{ optional($orderItem->shippingInformation)->phone }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>@lang('Email')</span>
                                    <span>{{ optional($orderItem->shippingInformation)->email }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>@lang('Address')</span>
                                    <span>{{ optional($orderItem->shippingInformation)->address }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>@lang('State')</span>
                                    <span>{{ optional($orderItem->shippingInformation)->state }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>@lang('Postcode')</span>
                                    <span>{{ optional($orderItem->shippingInformation)->zipCode }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection


