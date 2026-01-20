@extends($theme.'layouts.user')
@section('title',trans('Analytics'))
@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-end">
                <div class="col-sm mb-2 mb-sm-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-no-gutter">
                            <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('user.dashboard') }}">@lang("Dashboard")</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">@lang("Analytics")</li>
                        </ol>
                    </nav>
                    <h1 class="page-header-title">@lang("Analytics")</h1>
                </div>
            </div>
        </div>

        <div class="row d-flex">
            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                <div class="card">
                    <div class="card-box">
                        @include($theme.'user.analytics.partials.total_sales')
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                <div class="card">
                    <div class="card-box">
                        @include($theme.'user.analytics.partials.total_orders')
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                <div class="card">
                    <div class="card-box">
                        @include($theme.'user.analytics.partials.average_order_value')
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')

@endpush

@push('css-lib')
    <script src="{{ asset('assets/admin/js/chart.min.js') }}"></script>
    <script src="{{ asset('assets/global/js/apexcharts.min.js') }}"></script>
@endpush

@push('js-lib')

@endpush

@push('script')
    <script>
        function currencyPosition(amount) {
            var basic = @json(basicControl());

            amount = parseFloat(amount).toFixed(2);
            // Convert amount to a number and apply locale formatting with thousand separator and two digits after the decimal point
            amount = parseFloat(amount).toLocaleString(undefined, { minimumFractionDigits: (amount % 1 === 0 ? 0 : 1), maximumFractionDigits: 2 });

            if (basic.is_currency_position === 'left' && basic.has_space_between_currency_and_amount) {
                return basic.currency_symbol + ' ' + amount;
            } else if (basic.is_currency_position === 'left' && !basic.has_space_between_currency_and_amount) {
                return basic.currency_symbol + amount;
            } else if (basic.is_currency_position === 'right' && basic.has_space_between_currency_and_amount) {
                return amount + ' ' + basic.currency_symbol;
            } else {
                return amount + ' ' + basic.currency_symbol;
            }
        }
    </script>
@endpush

