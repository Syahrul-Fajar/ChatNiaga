
<div id="totalSalesChart">
    <h4>@lang('Total sales')</h4>
    <div class="row align-items-sm-center mt-4 mt-sm-0 mb-4">
        <div class="col-sm mb-3 mb-sm-0">
            <span class="display-6 text-dark me-2">{{ currencyPosition($total_earned) }}</span>
        </div>
        <div class="col-sm-auto">
            <span class="d-block">&mdash; {{ $total_orders }} @lang('orders') <span class="badge bg-soft-dark text-dark rounded-pill ms-1">{{ $today_orders }} today</span></span>
        </div>
    </div>
    <div class="chartjs-custom mb-3">
        <canvas id="ecommerce-total-sales"></canvas>
    </div>
</div>


@push('script')
    <script>
        $(document).ready(function() {
            Notiflix.Block.standard('#totalSalesChart');
            $.ajax({
                url: '{{ route("user.get.totalSalesHistory") }}',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    updateChart(response.labels, response.dataSet1, response.dataSet2);
                    Notiflix.Block.remove('#totalSalesChart');
                },
            });

            function updateChart(labels, dataSet1, dataSet2) {
                var ctx = document.getElementById('ecommerce-total-sales').getContext('2d');
                var chart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Today',
                            data: dataSet1,
                            backgroundColor: "transparent",
                            borderColor: "#377dff",
                            borderWidth: 2,
                            pointRadius: 0,
                            hoverBorderColor: "#377dff",
                            pointBackgroundColor: "#377dff",
                            pointBorderColor: "#fff",
                            pointHoverRadius: 0,
                            tension: 0.4
                        },
                            {
                                label: 'Yesterday',
                                data: dataSet2,
                                backgroundColor: "transparent",
                                borderColor: "#e7eaf3",
                                borderWidth: 2,
                                pointRadius: 0,
                                hoverBorderColor: "#e7eaf3",
                                pointBackgroundColor: "#e7eaf3",
                                pointBorderColor: "#fff",
                                pointHoverRadius: 0,
                                tension: 0.4
                            }
                        ]
                    },
                    options: {
                        scales: {
                            y: {
                                grid: {
                                    color: "#e7eaf3",
                                    drawBorder: false,
                                    zeroLineColor: "#e7eaf3"
                                },
                                ticks: {
                                    beginAtZero: true,
                                    stepSize: 100,
                                    color: "#97a4af",
                                    font: {
                                        size: 12,
                                        family: "Open Sans, sans-serif"
                                    },
                                    padding: 10,
                                }
                            },
                            x: {
                                grid: {
                                    display: false,
                                    drawBorder: false
                                },
                                ticks: {
                                    color: "#97a4af",
                                    font: {
                                        size: 12,
                                        family: "Open Sans, sans-serif"
                                    },
                                    padding: 5
                                }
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
                                    font: {
                                        size: 14,
                                        weight: 'bold'
                                    },
                                    color: '#333',
                                    padding: 20,
                                    boxWidth: 20,
                                    boxHeight: 10,
                                    pointStyle: 'circle',
                                }
                            }
                        },
                        hover: {
                            mode: "nearest",
                            intersect: true
                        }
                    }
                });

            }
        });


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
