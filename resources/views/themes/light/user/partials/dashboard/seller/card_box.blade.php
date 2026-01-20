
<div class="card card-body mb-3 mb-lg-5">
    <div class="row col-lg-divider gx-lg-6">
        <div class="col-lg-3">
            <div class="d-flex">
                <div class="flex-grow-1">
                    <h6 class="card-subtitle mb-3">@lang('This month order')</h6>
                    <h3 class="card-title">{{ $this_month_order }}</h3>
                    <div class="d-flex align-items-center">
                        <span class="d-block fs-6">@lang('From '.$total_orders.' orders')</span>
                    </div>
                </div>
                <span class="icon icon-soft-secondary icon-sm icon-circle ms-3">
                <i class="bi-shop"></i>
              </span>
            </div>
        </div>

        <div class="col-lg-3">
            <div class="d-flex">
                <div class="flex-grow-1">
                    <h6 class="card-subtitle mb-3">@lang('This Month Earned')</h6>
                    <h3 class="card-title">{{ currencyPosition($this_month_earning) }}</h3>
                    <div class="d-flex align-items-center">
                        <span class="d-block fs-6">From {{ $this_month_order }} orders</span>
                        <span class="badge bg-soft-success text-success ms-2">
                    <i class="bi-graph-up"></i> {{ ($previous_month_earning != 0) ? round(($this_month_earning - $previous_month_earning) / $previous_month_earning * 100, 2) : '0%' }}
                  </span>
                    </div>
                </div>
                <span class="icon icon-soft-secondary icon-sm icon-circle ms-3">
                <i class="bi-layout-text-window-reverse"></i>
              </span>
            </div>
        </div>

        <div class="col-lg-3">
            <div class="d-flex">
                <div class="flex-grow-1">
                    <h6 class="card-subtitle mb-3">@lang('Total Orders')</h6>
                    <h3 class="card-title">{{ $total_orders }}</h3>
                    <div class="d-flex align-items-center">
                        <span class="d-block fs-6">From {{ $total_orders }} orders</span>
                    </div>
                </div>
                <span class="icon icon-soft-secondary icon-sm icon-circle ms-3">
                <i class="bi-shop"></i>
              </span>
            </div>
        </div>

        <div class="col-lg-3">
            <div class="d-flex">
                <div class="flex-grow-1">
                    <h6 class="card-subtitle mb-3">@lang('Total Earned')</h6>
                    <h3 class="card-title">{{ currencyPosition($total_earned) }}</h3>
                    <div class="d-flex align-items-center">
                        <span class="d-block fs-6">From {{ $total_orders }} orders</span>
                        <span class="badge bg-soft-danger text-danger ms-2">
                    <i class="bi-graph-down"></i> {{ ($previous_total_earned != 0) ? round(($total_earned - $previous_total_earned) / $previous_total_earned * 100, 2) : '0%' }}
                  </span>
                    </div>
                </div>
                <span class="icon icon-soft-secondary icon-sm icon-circle ms-3">
                <i class="bi-layout-text-window-reverse"></i>
              </span>
            </div>
        </div>
    </div>
</div>

<div class="card card-body mb-3 mb-lg-5">
    <div class="row col-lg-divider gx-lg-6">
        <div class="col-lg-3">
            <div class="d-flex">
                <div class="flex-grow-1">
                    <h6 class="card-subtitle mb-3">@lang('Your Available Balance')</h6>
                    <h3 class="card-title">{{ currencyPosition($balance) }}</h3>
                </div>
                <span class="icon icon-soft-secondary icon-sm icon-circle ms-3">
                <i class="bi-shop"></i>
              </span>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="d-flex">
                <div class="flex-grow-1">
                    <h6 class="card-subtitle mb-3">@lang('Last Payout Balance')</h6>
                    <h3 class="card-title">{{ currencyPosition($last_payout) }}</h3>
                </div>
                <span class="icon icon-soft-secondary icon-sm icon-circle ms-3">
                <i class="bi-layout-text-window-reverse"></i>
              </span>
            </div>
        </div>

        <div class="col-lg-3">
            <div class="d-flex">
                <div class="flex-grow-1">
                    <h6 class="card-subtitle mb-3">@lang('Online Sales')</h6>
                    <h3 class="card-title">{{ currencyPosition($onlineTotalSales) }}</h3>
                </div>
                <span class="icon icon-soft-secondary icon-sm icon-circle ms-3">
                <i class="bi-shop"></i>
              </span>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="d-flex">
                <div class="flex-grow-1">
                    <h6 class="card-subtitle mb-3">@lang('In-store Sales')</h6>
                    <h3 class="card-title">{{ currencyPosition($inStoreTotalSales) }}</h3>
                </div>
                <span class="icon icon-soft-secondary icon-sm icon-circle ms-3">
                <i class="bi-shop"></i>
              </span>
            </div>
        </div>
    </div>
</div>

@include($theme.'user.partials.dashboard.salesRevenue')

<div class="row">
    <div class="col-lg-4 mb-3 mb-lg-5">
        <div class="d-grid gap-2 gap-lg-4">
            <!-- Card -->
            <a class="card card-hover-shadow" href="{{ route('user.products.create') }}" id="clearLocalStorage">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <img class="avatar avatar-lg avatar-4x3" src="{{ asset('assets/admin/img/oc-megaphone.svg') }}" alt="" style="min-height: 5rem;" data-hs-theme-appearance="default">
                            <img class="avatar avatar-lg avatar-4x3" src="{{ asset('assets/admin/img/oc-megaphone-light.svg') }}" alt="" style="min-height: 5rem;" data-hs-theme-appearance="dark">
                        </div>

                        <div class="flex-grow-1 ms-4">
                            <h3 class="text-inherit mb-1">@lang('Product')</h3>
                            <span class="text-body">@lang('Create a new product')</span>
                        </div>

                        <div class="ms-2 text-end">
                            <i class="bi-chevron-right text-body text-inherit"></i>
                        </div>
                    </div>
                </div>
            </a>
            <!-- End Card -->

            <!-- Card -->
            <a class="card card-hover-shadow" href="{{ route('user.product.order') }}">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <img class="avatar avatar-lg avatar-4x3" src="{{ asset('assets/admin/img/oc-collection.svg') }}" alt="" style="min-height: 5rem;" data-hs-theme-appearance="default">
                            <img class="avatar avatar-lg avatar-4x3" src="{{ asset('assets/admin/img/oc-collection-light.svg') }}" alt="" style="min-height: 5rem;" data-hs-theme-appearance="dark">
                        </div>

                        <div class="flex-grow-1 ms-4">
                            <h3 class="text-inherit mb-1">@lang('Orders')</h3>
                            <span class="text-body">@lang('Sold Product Collection')</span>
                        </div>

                        <div class="ms-2 text-end">
                            <i class="bi-chevron-right text-body text-inherit"></i>
                        </div>
                    </div>
                </div>
            </a>
            <!-- End Card -->

            <!-- Card -->
            <a class="card card-hover-shadow" href="{{ route('user.payout') }}">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <img class="avatar avatar-lg avatar-4x3" src="{{ asset('assets/admin/img/oc-money-profits.svg') }}" alt="" style="min-height: 5rem;" data-hs-theme-appearance="default">
                            <img class="avatar avatar-lg avatar-4x3" src="{{ asset('assets/admin/img/oc-money-profits-light.svg') }}" alt="Image Description" style="min-height: 5rem;" data-hs-theme-appearance="dark">
                        </div>

                        <div class="flex-grow-1 ms-4">
                            <h3 class="text-inherit mb-1">@lang('Payout')</h3>
                            <span class="text-body">@lang('Create a payout request')</span>
                        </div>

                        <div class="ms-2 text-end">
                            <i class="bi-chevron-right text-body text-inherit"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
    <!-- End Col -->

    <div class="col-lg-8 mb-3 mb-lg-5">
        <div class="card h-100">
            <div class="card-header card-header-content-between">
                <h4 class="card-header-title">Top products</h4>
            </div>
            <div class="card-body-height">
                <div class="table-responsive">
                    <table class="table table-borderless table-thead-bordered table-nowrap table-align-middle card-table">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col">@lang('Item')</th>
                                <th scope="col">@lang('Price')</th>
                                <th scope="col">@lang('Sold')</th>
                                <th scope="col">@lang('Sales')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topProducts as $product)
                                <tr>
                                    <td>
                                        <a class="d-flex align-items-center" href="{{ route('productDetailsView', ['vendor' => optional($product->vendor)->username, 'slug' => $product->slug]) }}">
                                            <div class="flex-shrink-0">
                                                @foreach(optional($product->media)->image as $item)
                                                    <img class="avatar" src="{{ getFile($product->media->image_driver, $item) }}" alt="">
                                                    @break
                                                @endforeach
                                            </div>

                                            <div class="flex-grow-1 ms-3">
                                                <h5 class="text-inherit mb-0">{{ Illuminate\Support\Str::limit($product->title, 60) }}</h5>
                                            </div>
                                        </a>
                                    </td>
                                    <td>{{ currencyPosition($product->price) }}</td>
                                    <td>{{ $product->count }}</td>
                                    <td>
                                        <h4 class="mb-0">{{ currencyPosition($product->price * $product->count) }}</h4>
                                    </td>
                                </tr>
                            @empty
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@include($theme.'user.partials.dashboard.topCountries')

<div class="col-12 d-lg-block">
    <div class="mt-3 pb-0">
        <div class="row">
            <div class="col-xl-6 col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-body">
                        @include($theme.'user.partials.dashboard.total_sales')
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-body">
                        @include($theme.'user.partials.dashboard.total_orders')
                    </div>
                </div>
            </div>
            <div class="col-xl-12 col-lg-12 col-md-12 mt-4">
                <div class="card">
                    @include($theme.'user.partials.dashboard.visitors')
                </div>
            </div>
        </div>
    </div>
</div>
