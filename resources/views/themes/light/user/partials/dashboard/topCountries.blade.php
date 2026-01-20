<div id="cardFullScreenEg" class="card overflow-hidden mb-3 mb-lg-5">
    <div class="card-header card-header-content-between">
        <h4 class="card-header-title">@lang('Top countries ')<i class="bi-patch-check-fill text-primary"  title="This report is based on 100% of Purchase History."></i></h4>
        <div class="d-grid d-sm-flex gap-2">
            <button id="js-daterangepicker-predefined-country" class="btn btn-white btn-sm dropdown-toggle">
                <i class="bi-calendar-week"></i>
                <span class="js-daterangepicker-predefined-preview-country ms-1"></span>
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="row col-sm-divider">
            <div class="col-sm-3">
                <div class="d-lg-flex align-items-lg-center">
                    <div class="flex-shrink-0">
                        <i class="bi-person fs-1"></i>
                    </div>
                    <div class="flex-grow-1 ms-lg-3">
                        <span class="d-block fs-6">@lang('Users')</span>
                        <div class="d-flex align-items-center" id="userCountDiv">

                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-3">
                <div class="d-lg-flex align-items-lg-center">
                    <div class="flex-shrink-0">
                        <i class="bi-clock-history fs-1"></i>
                    </div>

                    <div class="flex-grow-1 ms-lg-3">
                        <span class="d-block fs-6">@lang('Total Purchase Amount')</span>
                        <div class="d-flex align-items-center">
                            <h3 class="mb-0" id="totalPurchaseAmount"></h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-3">
                <div class="d-lg-flex align-items-lg-center">
                    <div class="flex-shrink-0">
                        <i class="bi-files-alt fs-1"></i>
                    </div>

                    <div class="flex-grow-1 ms-lg-3">
                        <span class="d-block fs-6">@lang('Average Purchase Amount')</span>
                        <div class="d-flex align-items-center">
                            <h3 class="mb-0" id="averagePurchaseAmount"></h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-3">
                <div class="d-lg-flex align-items-lg-center">
                    <div class="flex-shrink-0">
                        <i class="bi-pie-chart fs-1"></i>
                    </div>

                    <div class="flex-grow-1 ms-lg-3">
                        <span class="d-block fs-6">@lang('Cancellation rate')</span>
                        <div class="d-flex align-items-center">
                            <h3 class="mb-0" id="cancellationRateChange"></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr class="my-0">

    <div class="card-body">
        <div class="row no-gutters">
            <div class="col-lg-7">
                <div style="height: 20.5rem;">
                    <div class="js-jsvectormap jsvectormap-custom" data-hs-js-vector-map-options='{
                      "regionStyle": {
                        "initial": {
                          "fill": "#bdc5d1"
                        },
                        "hover": {
                          "fill": "#77838f"
                        }
                      },
                      "markerStyle": {
                        "initial": {
                          "stroke-width": 2,
                          "fill": "#377dff",
                          "stroke": "#fff",
                          "stroke-opacity": 1,
                          "r": 6
                        },
                        "hover": {
                          "fill": "#377dff",
                          "stroke": "#377dff"
                        }
                      }
										}'>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="table-responsive">
                    <table class="table table-lg table-borderless table-thead-bordered table-nowrap table-align-middle card-table">
                        <thead>
                            <tr>
                                <th class="border-top-0">@lang('Country')</th>
                                <th class="border-top-0">@lang('Orders')</th>
                                <th class="border-top-0">@lang('Purchases')</th>
                                <th class="border-top-0">@lang('Change')</th>
                            </tr>
                        </thead>
                        <tbody id="topCountriesDataTable">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


@push('css-lib')
    <link rel="stylesheet" href="{{ asset('assets/admin/css/jsvectormap.min.css') }}">
@endpush

@push('js-lib')
    <script src="{{ asset('assets/admin/js/jsvectormap.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/world.js') }}"></script>
@endpush

@push('script')
    <script>
        $(document).ready(function () {
            setTimeout(() => {
                HSCore.components.HSJsVectorMap.init('.js-jsvectormap', {
                    backgroundColor: HSThemeAppearance.getAppearance() === 'dark' ? '#25282a' : '#ffffff'
                })

                const vectorMap = HSCore.components.HSJsVectorMap.getItem(0)

                window.addEventListener('on-hs-appearance-change', e => {
                    vectorMap.setBackgroundColor(e.detail === 'dark' ? '#25282a' : '#ffffff')
                })
            }, 300)


            function fetchTopCountryData() {
                let dateRange = $('#js-daterangepicker-predefined-country').data('daterangepicker');
                let startDate = dateRange.startDate.format('YYYY-MM-DD');
                let endDate = dateRange.endDate.format('YYYY-MM-DD');

                $.ajax({
                    url: '{{ route("user.get.topCountriesHistory") }}',
                    method: 'GET',
                    data: {
                        start_date: startDate,
                        end_date: endDate
                    },
                    success: function (data) {
                        let tableBody = $('#topCountriesDataTable');
                        tableBody.empty();
                        data.productPurchaseInfos.forEach(function (item) {
                            let row = `<tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-shrink-0">
                                                        <img class="avatar-xss avatar-circle" src="${item.countryCode}" alt="" />
                                                    </div>
                                                    <div class="flex-grow-1 ms-2">${item.countryName}</div>
                                                </div>
                                            </td>
                                            <td>${item.order_items}</td>
                                            <td>${item.purchases}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    ${item.changePercentage} <i class="bi-graph-${item.changeDirection} text-${item.changeColor} ms-1"></i>
                                                </div>
                                            </td>
                                        </tr>`;
                            tableBody.append(row);
                        });

                        let userCountDiv = $('#userCountDiv');
                        userCountDiv.empty();
                        let html = `<h3 class="mb-0" id="usersCount">${data.users}</h3>
                            <span class="badge bg-soft-${data.userGrowthColor} text-${data.userGrowthColor} ms-2">
                              <i class="bi-graph-${data.userGrowthDirection}"> ${data.userGrowthPercentage}</i>
                            </span>`
                        userCountDiv.append(html);
                        $('#totalPurchaseAmount').text(data.totalPurchaseAmount);
                        $('#averagePurchaseAmount').text(data.averagePurchaseAmount);
                        $('#cancellationRateChange').text(data.cancellationRateChange);
                    },
                    error: function (error) {
                        console.error('Error fetching data:', error);
                    }
                });
            }
            $('#js-daterangepicker-predefined-country').on('apply.daterangepicker', fetchTopCountryData);
            fetchTopCountryData()
        })
    </script>
@endpush
