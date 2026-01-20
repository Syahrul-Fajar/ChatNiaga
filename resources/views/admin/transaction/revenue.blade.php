@extends('admin.layouts.app')
@section('page_title', 'Transaction Revenue')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header">
        <div class="row align-items-end">
            <div class="col-sm mb-2 mb-sm-0">
                <h1 class="page-header-title">Pendapatan Transaksi</h1>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Pendapatan Transaksi</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- End Page Header -->

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-sm-6 col-lg-4 mb-3 mb-lg-0">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-uppercase text-muted">Pendapatan Kotor (GMV)</h6>
                    <div class="row align-items-center gx-2">
                        <div class="col">
                            <span class="js-counter display-4 text-dark fw-bold">Rp {{ number_format($grossRevenue, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <small class="text-muted">Total nilai transaksi sukses</small>
                </div>
                <div class="card-footer border-0 pt-0 pb-2">
                   <div class="progress" style="height: 6px;">
                       <div class="progress-bar bg-primary" role="progressbar" style="width: 100%;" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                   </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-4 mb-3 mb-lg-0">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-uppercase text-muted">Pendapatan Bersih (Net)</h6>
                    <div class="row align-items-center gx-2">
                        <div class="col">
                            <span class="js-counter display-4 text-success fw-bold">Rp {{ number_format($netRevenue, 0, ',', '.') }}</span>
                        </div>
                        <div class="col-auto">
                            <span class="badge bg-soft-success text-success p-2">2% Fee</span>
                        </div>
                    </div>
                    <small class="text-muted">Keuntungan platform dari transaksi</small>
                </div>
                <div class="card-footer border-0 pt-0 pb-2">
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 100%;" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                 </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-4 mb-3 mb-lg-0">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-uppercase text-muted">Success Rate</h6>
                    <div class="row align-items-center gx-2">
                        <div class="col">
                            <span class="js-counter display-4 text-dark fw-bold">{{ number_format($successRate, 1) }}%</span>
                        </div>
                        <div class="col-auto">
                            <span class="text-muted small">{{ $totalTransactions }} Total Trx</span>
                        </div>
                    </div>
                    <small class="text-muted">Persentase transaksi berhasil</small>
                </div>
                <div class="card-footer border-0 pt-0 pb-2">
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-info" role="progressbar" style="width: {{ $successRate }}%;" aria-valuenow="{{ $successRate }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                 </div>
            </div>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header card-header-content-md-between">
                    <div class="mb-2 mb-md-0">
                        <h4 class="card-header-title">Riwayat Transaksi Terbaru</h4>
                    </div>
                </div>
                <div class="table-responsive datatable-custom">
                    <table class="table table-borderless table-thead-bordered table-nowrap table-align-middle card-table">
                        <thead class="thead-light">
                            <tr>
                                <th>ID Transaksi</th>
                                <th>Pelanggan</th>
                                <th>Produk</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Nilai Transaksi</th>
                                <th>Komisi (2%)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $trx)
                            <tr>
                                <td><span class="text-muted">#{{ $trx->id }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-soft-primary avatar-circle">
                                            <span class="avatar-initials">{{ substr($trx->user_name, 0, 2) }}</span>
                                        </div>
                                        <div class="ms-3">
                                            <span class="d-block h5 text-inherit mb-0">{{ $trx->user_name }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $trx->product }}</td>
                                <td>{{ $trx->date }}</td>
                                <td>
                                    @if($trx->status == 'Success')
                                        <span class="badge bg-soft-success text-success">Success</span>
                                    @elseif($trx->status == 'Pending')
                                        <span class="badge bg-soft-warning text-warning">Pending</span>
                                    @else
                                        <span class="badge bg-soft-danger text-danger">Cancelled</span>
                                    @endif
                                </td>
                                <td>Rp {{ number_format($trx->amount, 0, ',', '.') }}</td>
                                <td>
                                    @if($trx->commission > 0)
                                        <span class="text-success fw-bold">+ Rp {{ number_format($trx->commission, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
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

<style>
    /* Custom Styles */
    .card {
        box-shadow: 0 0.375rem 1.5rem 0 rgba(140, 152, 164, 0.125);
        border: none;
    }
    .avatar-soft-primary {
        background-color: rgba(55, 125, 255, 0.1);
        color: #377dff;
    }
    .bg-soft-success { background-color: rgba(0, 201, 167, 0.1) !important; }
    .text-success { color: #00c9a7 !important; }
    .bg-soft-warning { background-color: rgba(255, 193, 7, 0.1) !important; }
    .text-warning { color: #ffc107 !important; }
    .bg-soft-danger { background-color: rgba(237, 76, 120, 0.1) !important; }
    .text-danger { color: #ed4c78 !important; }
    
    .progress {
        background-color: #e9ecef;
        border-radius: 0.25rem;
    }
</style>
@endsection
