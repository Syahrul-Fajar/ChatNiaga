@extends('admin.layouts.app')
@section('page_title', __('ChatNiaga AI Revenue'))
@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-end">
                <div class="col-sm mb-2 mb-sm-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-no-gutter">
                            <li class="breadcrumb-item">
                                <a class="breadcrumb-link" href="javascript:void(0)">
                                    @lang('Dashboard')
                                </a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">@lang('ChatNiaga AI Revenue')</li>
                        </ol>
                    </nav>
                    <h1 class="page-header-title">@lang('ChatNiaga AI Revenue')</h1>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="row mb-4">
                        <div class="col-sm-6 col-lg-4 mb-3 mb-lg-0">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h6 class="card-subtitle mb-2 text-uppercase text-muted">Total Pendapatan</h6>
                                    <div class="row align-items-center gx-2">
                                        <div class="col">
                                            <span class="js-counter display-4 text-dark fw-bold">Rp
                                                {{ number_format($totalRevenue, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="col-auto">
                                            <span class="badge bg-soft-success text-success p-2">
                                                <i class="bi-graph-up"></i> +12.5%
                                            </span>
                                        </div>
                                    </div>
                                    <small class="text-muted">Sejak September 2025</small>
                                </div>
                                <div class="card-footer border-0 pt-0 pb-2">
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-primary" role="progressbar" style="width: 75%;"
                                            aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-lg-4 mb-3 mb-lg-0">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h6 class="card-subtitle mb-2 text-uppercase text-muted">Rata-rata Pendapatan / User
                                    </h6>
                                    <div class="row align-items-center gx-2">
                                        <div class="col">
                                            <span class="js-counter display-4 text-dark fw-bold">Rp
                                                {{ number_format($avgRevenue, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                    <small class="text-muted">Analisis per pelanggan</small>
                                </div>
                                <div class="card-footer border-0 pt-0 pb-2">
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-info" role="progressbar" style="width: 60%;"
                                            aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-lg-4 mb-3 mb-lg-0">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h6 class="card-subtitle mb-2 text-uppercase text-muted">Pelanggan Aktif</h6>
                                    <div class="row align-items-center gx-2">
                                        <div class="col">
                                            <span
                                                class="js-counter display-4 text-dark fw-bold">{{ $activeSubscribers }}</span>
                                            <span class="text-body fs-5 ms-1">dari 50 User</span>
                                        </div>
                                        <div class="col-auto">
                                            <span class="badge bg-soft-primary text-primary p-2">Active</span>
                                        </div>
                                    </div>
                                    <small class="text-muted">Tingkat retensi tinggi</small>
                                </div>
                                <div class="card-footer border-0 pt-0 pb-2">
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-warning" role="progressbar"
                                            style="width: {{ ($activeSubscribers / 8) * 100 }}%;"
                                            aria-valuenow="{{ $activeSubscribers }}" aria-valuemin="0" aria-valuemax="8">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Chart Section -->
                    <div class="row mb-4">
                        <div class="col-lg-12">
                            <div class="card h-100">
                                <div class="card-header card-header-content-between">
                                    <h4 class="card-header-title">Grafik Pendapatan (Sept - Nov)</h4>
                                </div>
                                <div class="card-body">
                                    <div id="revenueChart" style="min-height: 350px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Users Table -->
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header card-header-content-md-between">
                                    <div class="mb-2 mb-md-0">
                                        <h4 class="card-header-title">Riwayat Langganan User</h4>
                                    </div>
                                </div>
                                <div class="table-responsive datatable-custom">
                                    <table
                                        class="table table-borderless table-thead-bordered table-nowrap table-align-middle card-table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>User</th>
                                                <th>Paket</th>
                                                <th>Tanggal Beli</th>
                                                <th>Sisa Waktu</th>
                                                <th>Status</th>
                                                <th>Impact Penjualan</th>
                                                <th>Impact Kunjungan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($users as $user)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar avatar-soft-primary avatar-circle">
                                                                <span
                                                                    class="avatar-initials">{{ substr($user->name, 0, 2) }}</span>
                                                            </div>
                                                            <div class="ms-3">
                                                                <span
                                                                    class="d-block h5 text-inherit mb-0">{{ $user->name }}</span>
                                                                <span class="d-block fs-6 text-body">{{ $user->email }}</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @if($user->plan == 'Enterprise')
                                                            <span class="badge bg-soft-purple text-purple">Enterprise</span>
                                                            <div class="small text-muted mt-1">Rp 300.000</div>
                                                        @else
                                                            <span class="badge bg-soft-info text-info">Pro (Promo)</span>
                                                            <div class="small text-muted mt-1">Rp 45.000</div>
                                                        @endif
                                                    </td>
                                                    <td>{{ $user->purchase_date }}</td>
                                                    <td>
                                                        @if($user->days_remaining > 0)
                                                            <div class="d-flex align-items-center">
                                                                <div class="progress flex-grow-1 me-2"
                                                                    style="height: 6px; width: 60px;">
                                                                    <div class="progress-bar {{ $user->days_remaining < 5 ? 'bg-danger' : 'bg-success' }}"
                                                                        role="progressbar"
                                                                        style="width: {{ ($user->days_remaining / 30) * 100 }}%;"
                                                                        aria-valuenow="{{ $user->days_remaining }}"
                                                                        aria-valuemin="0" aria-valuemax="30"></div>
                                                                </div>
                                                                <span class="small">{{ $user->days_remaining }} Hari</span>
                                                            </div>
                                                        @else
                                                            <span class="text-muted small">0 Hari</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($user->status == 'Active')
                                                            <span class="badge bg-soft-success text-success">Aktif</span>
                                                        @else
                                                            <span class="badge bg-soft-danger text-danger">Expired</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="text-success fw-bold">
                                                            <i class="bi-arrow-up-short"></i> {{ $user->sales_increase }}%
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="text-primary fw-bold">
                                                            <i class="bi-mouse"></i> +{{ $user->clicks_increase }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var options = {
                series: [{
                    name: 'Pendapatan',
                    data: @json($chartData['data'])
                }],
                chart: {
                    type: 'area',
                    height: 350,
                    width: '100%', // Force width to 100%
                    toolbar: { show: false },
                    zoom: { enabled: false },
                    parentHeightOffset: 0 // Remove extra padding
                },
                colors: ['#ed8600'], // ChatNiaga Orange color
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.7,
                        opacityTo: 0.9,
                        stops: [0, 90, 100]
                    }
                },
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 3 },
                xaxis: {
                    categories: @json($chartData['categories']),
                    axisBorder: { show: false },
                    axisTicks: { show: false }
                },
                yaxis: {
                    labels: {
                        formatter: function (value) {
                            return "Rp " + new Intl.NumberFormat('id-ID').format(value);
                        }
                    }
                },
                grid: {
                    strokeDashArray: 4,
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return "Rp " + new Intl.NumberFormat('id-ID').format(val)
                        }
                    }
                }
            };

            var chart = new ApexCharts(document.querySelector("#revenueChart"), options);
            chart.render();
        });
    </script>

    <style>
        /* Custom Styles to Match Admin Theme */
        .card {
            box-shadow: 0 0.375rem 1.5rem 0 rgba(140, 152, 164, 0.125);
            border: none;
        }

        .avatar-soft-primary {
            background-color: rgba(55, 125, 255, 0.1);
            color: #377dff;
        }

        .text-purple {
            color: #6f42c1 !important;
        }

        .bg-soft-purple {
            background-color: rgba(111, 66, 193, 0.1) !important;
        }

        .bg-soft-info {
            background-color: rgba(0, 201, 219, 0.1) !important;
        }

        .text-info {
            color: #00c9db !important;
        }

        /* Progress bar styles */
        .progress {
            background-color: #e9ecef;
            border-radius: 0.25rem;
        }

        /* Fix Chart Overflow */
        .apexcharts-canvas {
            max-width: 100%;
        }

        #revenueChart {
            max-width: 100%;
            overflow: hidden;
        }
    </style>
@endsection