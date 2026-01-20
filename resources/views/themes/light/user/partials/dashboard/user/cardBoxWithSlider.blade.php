<div class="col-12 d-lg-none">
    <div class="row g-4 g-0 card-box-wrapper owl-carousel card-boxes">
        <div class="card-box">
            <div class="d-flex justify-content-between">
                <h4>{{ $this_month_order }}</h4>
                <i class="fa-light fa-file-chart-pie"></i>
            </div>
            <p class="mb-0">@lang('This month order')</p>
        </div>
        <div class="card-box">
            <div class="d-flex justify-content-between">
                <h4>{{ $total_orders }}</h4>
                <i class="fa-light fa-file-chart-pie"></i>
            </div>
            <p class="mb-0">@lang('Total Orders')</p>
        </div>
    </div>

    <div class="col-xl-12 col-lg-12 col-md-12 mt-3">
        <div class="card-box" id="transactionChart">
            <div class="d-flex justify-content-between">
                <h4>@lang('Current Month Transaction')</h4>
            </div>
            <canvas id="transactionHistorys">

            </canvas>
        </div>
    </div>
</div>


@push('script')
    <script>
        $(document).ready(function (){
            Notiflix.Block.standard('#transactionChart');
            const barColors = ["#377dff"];
            const transactionHistoryData =   new Chart("transactionHistorys", {
                type: "bar",
                data: {
                    labels: [],
                    datasets: [{
                        data: [],
                        label:'Transaction History',
                        backgroundColor: barColors,
                        maxBarThickness: 8,

                    }],
                },
                options: {
                    scales: {
                        x: {
                            grid: {
                                display: false,
                                drawBorder: false
                            },
                            ticks: {
                                color: "#666262",
                                font: {
                                    size: 12,
                                    family: "Open Sans, sans-serif"
                                },
                                padding: 5
                            },
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    var label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed.y !== null) {
                                        label +=  currencyPosition(context.parsed.y);
                                    }
                                    return label;
                                }
                            },
                            mode: "index",
                            intersect: false,
                            lineMode: true,
                            lineWithLineColor: "rgba(19, 33, 68, 0.075)"
                        },
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                            }
                        }
                    },
                }
            });
            getSalesHistory();
            async function getSalesHistory(){
                let $url = "{{ route('user.get.transactionHistory') }}"
                await axios.get($url)
                    .then(function (res) {
                        transactionHistoryData.config.data.labels = res.data.labels;
                        transactionHistoryData.config.data.datasets[0].data = res.data.depositHistory;
                        transactionHistoryData.update();
                        Notiflix.Block.remove('#transactionChart');
                    })
                    .catch(function (error) {

                    });
            }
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
