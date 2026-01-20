
<div class="card">
    <div class="card-header">
        <h4 class="card-header-title">
            @lang('Shipping activity')
            @if($productPurchaseInfo->order != null)
                <span class="badge bg-soft-dark text-dark ms-1">
                    <span class="legend-indicator bg-dark"></span>@lang('Marked as ')<span class="{{ $productPurchaseInfo->order->statusClass($productPurchaseInfo->order->status) }}">
                        {{ __($productPurchaseInfo->order->getStatus($productPurchaseInfo->order->status)) }}
                    </span>
                </span>
            @endif
        </h4>
    </div>
    @if(isset($activitiesByDay) && count($activitiesByDay) > 0)
        <div class="card-body shippingActivities">
            <ul class="step step-icon-xs">
                @foreach($activitiesByDay as $key => $dayWise)
                    <li class="step-item">
                        <div class="step-content-wrapper">
                            <span class="step-divider">{{$key}}</span>
                        </div>
                    </li>
                    @foreach(array_reverse($dayWise->toArray()) as $activity)
                        <li class="step-item">
                            <div class="step-content-wrapper">
                                <span class="step-icon step-icon-soft-dark step-icon-pseudo"></span>

                                <div class="step-content">
                                    <h5 class="mb-1">
                                        <a class="text-dark" href="javascript:void(0)">{{$activity['note']}}</a>
                                    </h5>
                                    @if($activity['status'] == 7)
                                        <p class="fs-6 mb-0">Order <strong>#{{ $orderNumber }} </strong>{{\Illuminate\Support\Carbon::parse($activity['created_at'])->format('h:i A')}}</p>
                                    @else
                                        <p class="fs-6 mb-0">{{\Illuminate\Support\Carbon::parse($activity['created_at'])->format('h:i A')}}</p>
                                    @endif
                                </div>
                            </div>
                        </li>
                    @endforeach
                @endforeach
            </ul>

        </div>
        <div class="card-footer">
            <span class="small">@lang('Times are shown in the local time zone.')</span>
        </div>
    @endif
</div>


@push('css')
    <style>
        .shippingActivities{
            height: 320px;
            overflow: hidden;
            overflow-y: scroll;
        }
         .shippingActivities::-webkit-scrollbar {
            width: 5px;
        }
         .shippingActivities::-webkit-scrollbar-track {
            border-radius: 10px;
        }
         .shippingActivities::-webkit-scrollbar-thumb {
            background: #d7dce3;
            border-radius: 10px;
        }
    </style>
@endpush
