<div class="card card-body mb-3 mb-lg-5">
    <div class="row col-lg-divider gx-lg-6">
        <div class="col-lg-4">
            <div class="d-flex">
                <div class="flex-grow-1">
                    <h6 class="card-subtitle mb-3">@lang('This month order')</h6>
                    <h3 class="card-title">{{ $this_month_order }}</h3>
                </div>
                <span class="icon icon-soft-secondary icon-sm icon-circle ms-3">
                <i class="bi-shop"></i>
              </span>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="d-flex">
                <div class="flex-grow-1">
                    <h6 class="card-subtitle mb-3">@lang('Total Orders')</h6>
                    <h3 class="card-title">{{ $total_orders }}</h3>
                </div>
                <span class="icon icon-soft-secondary icon-sm icon-circle ms-3">
                <i class="bi-layout-text-window-reverse"></i>
              </span>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="d-flex">
                <div class="flex-grow-1">
                    <h6 class="card-subtitle mb-3">@lang('Wishlist')</h6>
                    <h3 class="card-title">{{ $wishlist }}</h3>
                </div>
                <span class="icon icon-soft-secondary icon-sm icon-circle ms-3">
                <i class="bi-layout-text-window-reverse"></i>
              </span>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header card-header-content-sm-between">
        <h4 class="card-header-title mb-2 mb-sm-0">@lang('Transaction')</h4>
        <div class="d-grid d-sm-flex gap-2">
            <button id="js-daterangepicker-predefined" class="btn btn-white btn-sm dropdown-toggle">
                <i class="bi-calendar-week"></i>
                <span class="js-daterangepicker-predefined-preview ms-1"></span>
            </button>
        </div>
    </div>

    <div class="card-body">
        <div class="row col-lg-divider" id="transactionChart" style="max-height: 350px">
            <div class="col-lg-9 mb-5 mb-lg-0">
                <div class="chartjs-custom mb-4" style="max-height: 350px">
                    <canvas id="transactionHistorys" style="max-height: 350px"></canvas>
                </div>
            </div>

            <div class="col-lg-3">
                <div class="row">
                    <div class="col-sm-6 col-lg-12">
                        <div class="d-flex justify-content-center flex-column" style="min-height: 9rem;">
                            <h6 class="card-subtitle">@lang('Total')</h6>
                            <span class="d-block display-4 text-dark mb-1 me-3 transactionData">{{ currencyPosition(0) }}</span>
                            <span class="d-block text-success" id="transactionPercent"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@push('css-lib')
    <link rel="stylesheet" href="{{ asset('assets/global/css/daterangepicker.css') }}">
@endpush

@push('js-lib')
    <script src="{{ asset('assets/admin/js/moment.min.js') }}"></script>
    <script src="{{ asset('assets/global/js/daterangepicker.min.js') }}"></script>
@endpush

@push('script')
    <script>
        $(document).ready(function (){
            Notiflix.Block.standard('#transactionChart');

            $('.js-daterangepicker-times').daterangepicker({
                timePicker: true,
                startDate: moment().startOf('hour'),
                endDate: moment().startOf('hour').add(32, 'hour'),
                locale: {
                    format: 'M/DD hh:mm A'
                }
            });

            var start = moment().subtract(29, 'days');
            var end = moment();


            function cb(start, end) {
                $('#js-daterangepicker-predefined .js-daterangepicker-predefined-preview').html(start.format('MMM D') + ' - ' + end.format('MMM D, YYYY'));
                $('#js-daterangepicker-predefined-country .js-daterangepicker-predefined-preview-country').html(start.format('MMM D') + ' - ' + end.format('MMM D, YYYY'));
            }

            $('#js-daterangepicker-predefined').daterangepicker({
                startDate: start,
                endDate: end,
                ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                    'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                    'This Month': [moment().startOf('month'), moment().endOf('month')],
                    'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                }
            }, cb);

            cb(start, end);

            const barColors = ["#377dff"];
            const transactionHistoryData =   new Chart("transactionHistorys", {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: []
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 100,
                                color: '#97a4af',
                                font: {
                                    size: 12,
                                    family: 'Open Sans, sans-serif'
                                },
                                padding: 10
                            }
                        },
                        x: {
                            ticks: {
                                color: '#97a4af',
                                font: {
                                    size: 12,
                                    family: 'Open Sans, sans-serif'
                                },
                                padding: 5
                            },
                            categoryPercentage: 0.5,
                            maxBarThickness: 10
                        }
                    },
                    plugins: {
                        tooltip: {
                            mode: 'index',
                            intersect: false
                        }
                    },
                    hover: {
                        mode: 'nearest',
                        intersect: true
                    }
                }
            });

            function fetchDataAndUpdateChart() {
                let dateRange = $('#js-daterangepicker-predefined').data('daterangepicker');
                let startDate = dateRange.startDate.format('YYYY-MM-DD');
                let endDate = dateRange.endDate.format('YYYY-MM-DD');



                $.ajax({
                    url: '{{ route("user.get.transactionHistory") }}',
                    method: 'GET',
                    data: {
                        start_date: startDate,
                        end_date: endDate
                    },
                    success: function (data) {
                        console.log(data)
                        transactionHistoryData.data.labels = data.labels;
                        transactionHistoryData.data.datasets = data.datasets;
                        transactionHistoryData.update();

                        let transactionPercentage = data.transactionPercentageChange;
                        let transactionPercentageValue = data.transactionPercentageValue;

                        let totalTransaction = data.datasets[0].data.reduce((a, b) => a + b, 0);
                        document.querySelector('.transactionData').innerHTML = currencyPosition(totalTransaction);

                        let transactionIconClass = transactionPercentage.includes('-') ? 'bi-graph-down' : 'bi-graph-up';
                        let transactionColorClass = transactionPercentage.includes('-') ? 'text-danger' : 'text-success';
                        let transactionPercentElement = document.getElementById('transactionPercent');
                        transactionPercentElement.className = transactionColorClass;
                        transactionPercentElement.innerHTML = `<i class="${transactionIconClass} me-1"></i> ${currencyPosition(Math.abs(transactionPercentageValue))} (${Math.abs(parseFloat(transactionPercentage)).toFixed(1)}%)`;
                        Notiflix.Block.remove('#transactionChart');
                    },
                    error: function (error) {
                        console.error('Error fetching data:', error);
                    }
                });
            }
            // Event listeners
            $('#js-daterangepicker-predefined').on('apply.daterangepicker', fetchDataAndUpdateChart);

            // Initial data fetch
            fetchDataAndUpdateChart();
        })



        function currencyPosition(amount) {
            var basic = @json(basicControl());

            amount = parseFloat(amount).toFixed(2);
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



