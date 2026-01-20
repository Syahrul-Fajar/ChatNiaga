<div class="col-12 d-lg-none">
    <div class="row g-4 card-box-wrapper owl-carousel card-boxes">
        <div class="card-box col-sm-6 me-0">
            <div class="d-flex justify-content-between">
                <h4>{{ currencyPosition($balance) }}</h4>
                <i class="fa-light fa-file-chart-pie"></i>
            </div>
            <p class="mb-0">@lang('Your Available Balance')</p>
        </div>
        <div class="card-box col-sm-6 me-0">
            <div class="d-flex justify-content-between">
                <h4>{{ currencyPosition($last_payout) }}</h4>
                <i class="fa-light fa-file-chart-pie"></i>
            </div>
            <p class="mb-0">@lang('Last Payout Balance')</p>
        </div>
        <div class="card-box col-sm-6 me-0">
            <div class="d-flex justify-content-between">
                <h4>{{ $this_month_order }}</h4>
                <i class="fa-light fa-file-chart-pie"></i>
            </div>
            <p class="mb-0">@lang('This month order')</p>
        </div>
        <div class="card-box col-sm-6 me-0">
            <div class="d-flex justify-content-between">
                <h4>{{ currencyPosition($this_month_earning) }}</h4>
                <i class="fa-light fa-file-chart-pie"></i>
            </div>
            <p class="mb-0">@lang('This Month Earning')</p>
        </div>
        <div class="card-box col-sm-6 me-0">
            <div class="d-flex justify-content-between">
                <h4>{{ $total_orders }}</h4>
                <i class="fa-light fa-file-chart-pie"></i>
            </div>
            <p class="mb-0">@lang('Total Orders completed')</p>
        </div>
        <div class="card-box col-sm-6 me-0">
            <div class="d-flex justify-content-between">
                <h4>{{ currencyPosition($total_earned) }}</h4>
                <i class="fa-light fa-file-chart-pie"></i>
            </div>
            <p class="mb-0">@lang('Total Earned')</p>
        </div>
    </div>
    <div class="card-box mt-3 pb-0">
        <div class="row col-lg-divider">
            @include($theme.'user.partials.dashboard.total_sales')
            @include($theme.'user.partials.dashboard.total_orders')
        </div>
    </div>
</div>
