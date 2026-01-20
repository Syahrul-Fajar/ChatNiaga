@extends($theme.'layouts.deliveryman')
@section('title',trans('Peek Up Orders'))
@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-end">
                <div class="col-sm mb-2 mb-sm-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-no-gutter">
                            <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('deliveryman.dashboard') }}">@lang("Dashboard")</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">@lang("PeekUp Orders")</li>
                        </ol>
                    </nav>
                    <h1 class="page-header-title">@lang("Peeked Orders For Delivery")</h1>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header card-header-content-md-between">
                        <div class="mb-2 mb-md-0">
                            <div class="input-group input-group-merge navbar-input-group">
                                <div class="input-group-prepend input-group-text">
                                    <i class="bi-search"></i>
                                </div>
                                <input type="search" id="datatableSearch"
                                       class="search form-control form-control-sm"
                                       placeholder="@lang('Search Peeked Orders')"
                                       aria-label="@lang('Search Peeked Orders')"
                                       autocomplete="off">
                                <a class="input-group-append input-group-text" href="javascript:void(0)">
                                    <i id="clearSearchResultsIcon" class="bi-x d-none"></i>
                                </a>
                            </div>
                        </div>
                        <div class="d-grid d-sm-flex justify-content-md-end align-items-sm-center gap-2">
                            <div class="dropdown">
                                <button type="button" class="btn btn-white btn-sm w-100"
                                        id="dropdownMenuClickable" data-bs-auto-close="false"
                                        id="usersFilterDropdown"
                                        data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                    <i class="bi-filter me-1"></i> @lang('Filter')
                                </button>

                                <div class="dropdown-menu dropdown-menu-sm-end dropdown-card card-dropdown-filter-centered filter_dropdown"
                                     aria-labelledby="dropdownMenuClickable">
                                    <div class="card">
                                        <div class="card-header card-header-content-between">
                                            <h5 class="card-header-title">@lang('Filter')</h5>
                                            <button type="button"
                                                    class="btn btn-ghost-secondary btn-icon btn-sm ms-2"
                                                    id="filter_close_btn">
                                                <i class="bi-x-lg"></i>
                                            </button>
                                        </div>

                                        <div class="card-body">
                                            <form id="filter_form">
                                                <div class="mb-4">
                                                    <span class="text-cap text-body">@lang('Order Number')</span>
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <input type="text" class="form-control"
                                                                   id="order_number_input"
                                                                   autocomplete="off">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm mb-4">
                                                        <small class="text-cap text-body">@lang('Payment Status')</small>
                                                        <div class="tom-select-custom">
                                                            <select
                                                                class="js-select js-datatable-filter form-select form-select-sm"
                                                                id="filter_status"
                                                                data-target-column-index="4" data-hs-tom-select-options='{
                                                                  "placeholder": "Any status",
                                                                  "searchInDropdown": false,
                                                                  "hideSearch": true,
                                                                  "dropdownWidth": "10rem"
                                                                }'>
                                                                <option value="all"
                                                                        data-option-template='<span class="d-flex align-items-center"><span class="legend-indicator bg-secondary"></span>All Status</span>'>
                                                                    @lang('All Status')
                                                                </option>
                                                                <option value="0"
                                                                        data-option-template='<span class="d-flex align-items-center"><span class="legend-indicator bg-warning"></span>Unpaid</span>'>
                                                                    @lang('Unpaid')
                                                                </option>
                                                                <option value="1"
                                                                        data-option-template='<span class="d-flex align-items-center"><span class="legend-indicator bg-success"></span>Paid</span>'>
                                                                    @lang('Paid')
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row gx-2">
                                                    <div class="col">
                                                        <div class="d-grid">
                                                            <button type="button" id="clear_filter"
                                                                    class="btn btn-white">@lang('Clear Filters')</button>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="d-grid">
                                                            <button type="button" class="btn btn-primary"
                                                                    id="filter_button"><i
                                                                    class="bi-search"></i> @lang('Apply')</button>
                                                        </div>
                                                    </div>
                                                </div>

                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class=" table-responsive datatable-custom  ">
                        <table id="datatable"
                               class="js-datatable table table-borderless table-thead-bordered table-nowrap table-align-middle card-table"
                               data-hs-datatables-options='{
                                       "columnDefs": [{
                                          "targets": [0, 6],
                                          "orderable": false
                                        }],
                                        "ordering": false,
                                       "order": [],
                                       "info": {
                                         "totalQty": "#datatableWithPaginationInfoTotalQty"
                                       },
                                       "search": "#datatableSearch",
                                       "entries": "#datatableEntries",
                                       "pageLength": 20,
                                       "isResponsive": false,
                                       "isShowPaging": false,
                                       "pagination": "datatablePagination"
                                     }'>
                            <thead class="thead-light">
                            <tr>
                                <th scope="col">@lang('Order Number')</th>
                                <th scope="col">@lang('Location')</th>
                                <th scope="col">@lang('Phone')</th>
                                <th scope="col">@lang('Delivery Charge')</th>
                                <th scope="col">@lang('Amount')</th>
                                <th scope="col">@lang('Payment Status')</th>
                                <th scope="col">@lang('Action')</th>
                            </tr>
                            </thead>

                            <tbody>

                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer">
                        <div class="row justify-content-center justify-content-sm-between align-items-sm-center">
                            <div class="col-sm mb-2 mb-sm-0">
                                <div
                                    class="d-flex justify-content-center justify-content-sm-start align-items-center">
                                    <span class="me-2">@lang('Showing:')</span>
                                    <div class="tom-select-custom">
                                        <select id="datatableEntries"
                                                class="js-select form-select form-select-borderless w-auto"
                                                autocomplete="off"
                                                data-hs-tom-select-options='{
                                                        "searchInDropdown": false,
                                                        "hideSearch": true
                                                      }'>
                                            <option value="10">10</option>
                                            <option value="15">15</option>
                                            <option value="20" selected>20</option>
                                            <option value="30">30</option>
                                        </select>
                                    </div>
                                    <span class="text-secondary me-2">@lang('of')</span>
                                    <span id="datatableWithPaginationInfoTotalQty"></span>
                                </div>
                            </div>
                            <div class="col-sm-auto">
                                <div class="d-flex  justify-content-center justify-content-sm-end">
                                    <nav id="datatablePagination" aria-label="Activity pagination"></nav>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>


    <!-- Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">@lang('Order Details')</h5>
                    <a href="javascript:void(0)" class="close-btn text-secondary" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fal fa-times"></i>
                    </a>
                </div>
                <div class="modal-body">
                    <div class="row g-3 align-items-end">
                        <div class=" col-12">
                            <div class="row my-2 bg-light py-2">
                                <div class="col-6">@lang('Order No')</div>
                                <div class="col-6 text-end" id="orderNumber"></div>
                            </div>
                            <div class="row my-2 bg-light py-2">
                                <div class="col-6">@lang('Item')</div>
                                <div class="col-6 text-end" id="item"></div>
                            </div>
                            <div class="row my-2 bg-light py-2">
                                <div class="col-6">@lang('Name')</div>
                                <div class="col-6 text-end" id="userName"></div>
                            </div>
                            <div class="row my-2 bg-light py-2">
                                <div class="col-6">@lang('Phone')</div>
                                <div class="col-6 text-end" id="number"></div>
                            </div>
                            <div class="row my-2 bg-light py-2">
                                <div class="col-6">@lang('Location')</div>
                                <div class="col-6 text-end" id="location"></div>
                            </div>
                            <div class="row my-2 bg-light py-2">
                                <div class="col-6">@lang('Delivery Charge')</div>
                                <div class="col-6 text-end" id="deliveryCharge">{{ currencyPosition(basicControl()->delivery_charge) }}</div>
                            </div>
                            <div class="row my-2 bg-light py-2">
                                <div class="col-6">@lang('Total Amount')</div>
                                <div class="col-6 text-end" id="totalAmount">

                                </div>
                            </div>
                            <div class="row my-2 bg-light py-2">
                                <div class="col-6">@lang('Payment Status')</div>
                                <div class="col-6 text-end" id="paymentStatus">

                                </div>
                            </div>
                            <div class="row my-2 bg-light py-2">
                                <div class="col-6">@lang('Order Created')</div>
                                <div class="col-6 text-end" id="orderCreated"></div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-white btn-sm"
                                    data-bs-dismiss="modal">@lang('Close')</button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>



    <!--  shipping confirm Modal -->
    <div class="modal fade" id="confirmShippingModal" tabindex="-1" role="dialog"
         aria-labelledby="confirmShippingModalLabel" data-bs-backdrop="static"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="confirmShippingModalLabel"><i
                            class="bi bi-check2-square"></i> @lang("Confirmation")</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="" method="post" class="setRoute">
                    @csrf
                    <div class="modal-body" id="showLoader">
                        <input type="hidden" value="" name="product_purchase_info_id" id="product_purchase_info_id"/>
                        <input type="hidden" value="3" name="order_status"/> <!-- value 3 = shipped -->
                        @if(basicControl()->delivery_otp_verification == 1)
                            <div class="input-box">
                                <label for="">@lang('OTP')</label>
                                <input type="text" class="form-control" name="otp"
                                       autocomplete="off"
                                       onkeyup="this.value = this.value.replace (/^\.|[^\d\.]/g, '')">
                                @error('otp')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        @else
                            <p>@lang('Has the order been successfully delivered?')</p>
                        @endif
                    </div>
                    <div class="modal-footer">
                        @if(basicControl()->delivery_otp_verification == 1)
                            <button type="button" class="btn btn-warning" id="sendOtp">@lang('Send Otp')</button>
                        @endif
                        <button type="submit" class="btn btn-primary">@lang('Confirm')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End shipping confirm Modal -->
@endsection

@push('css-lib')
    <link rel="stylesheet" href="{{ asset('assets/admin/css/tom-select.bootstrap5.css') }}">
@endpush


@push('js-lib')
    <script src="{{ asset('assets/admin/js/tom-select.complete.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/jquery.dataTables.min.js') }}"></script>
@endpush

@push('script')
    <script>
        "use strict"
        $(document).on('ready', function () {
            HSCore.components.HSTomSelect.init('.js-select', {
                maxOptions: 250,
            })

            HSCore.components.HSDatatables.init($('#datatable'), {
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route("deliveryman.peekup.orders.search") }}",
                },

                columns: [
                    {data: 'order-number', name: 'order-number'},
                    {data: 'location', name: 'location'},
                    {data: 'phone', name: 'phone'},
                    {data: 'delivery-charge', name: 'delivery-charge'},
                    {data: 'amount', name: 'amount'},
                    {data: 'payment-status', name: 'payment-status'},
                    {data: 'action', name: 'action'},
                ],

                language: {
                    zeroRecords: `<div class="text-center p-4">
                    <img class="dataTables-image mb-3" src="{{ asset('assets/admin/img/oc-error.svg') }}" alt="Image Description" data-hs-theme-appearance="default">
                    <img class="dataTables-image mb-3" src="{{ asset('assets/admin/img/oc-error-light.svg') }}" alt="Image Description" data-hs-theme-appearance="dark">
                    <p class="mb-0">No data to show</p>
                    </div>`,
                    processing: `<div><div></div><div></div><div></div><div></div></div>`
                },

            })

            document.getElementById("filter_button").addEventListener("click", function () {
                let orderNumber = $('#order_number_input').val();
                let filterStatus = $('#filter_status').val();

                const datatable = HSCore.components.HSDatatables.getItem(0);
                datatable.ajax.url("{{ route("deliveryman.peekup.orders.search") }}" + "?orderNumber=" + orderNumber + "&filterStatus=" + filterStatus).load();
            });
            $.fn.dataTable.ext.errMode = 'throw';
        });

        $(document).on('click', '.shippingConfirm', function () {
            let route = $(this).data('route');
            let product_purchase_infos_id = $(this).data('product_purchase_infos_id');
            $('.setRoute').attr('action', route);
            $('#product_purchase_info_id').val(product_purchase_infos_id);
        })

        //send order verification OTP
        $(document).on('click', '#sendOtp', function () {
            Notiflix.Block.dots('#showLoader');
            $('#sendOtp').attr('disabled', true);
            let product_purchase_info_id = $("input[name='product_purchase_info_id']").val();
            $.ajax({
                url: "{{ route('deliveryman.peekup.otp.send') }}",
                method: 'POST',
                data: {
                    product_purchase_info_id: product_purchase_info_id,
                    _token: '{{ csrf_token() }}',
                },
                success: function (response) {
                    Notiflix.Block.remove('#showLoader');
                    $('#sendOtp').attr('disabled', false);
                    Notiflix.Notify.success("OTP Send to the customer");
                },
                error: function (error) {
                    console.log(error)
                }
            });
        });



        function viewDetails(id) {
            $.ajax({
                url: "{{ route('deliveryman.orderDetails') }}",
                method: 'POST',
                data: {
                    product_purchase_info_id: id,
                    _token: '{{ csrf_token() }}',
                },
                success: function (response) {
                    let paymentStatus = response.order.payment_status == 0 ? `<span class="badge text-danger">@lang('Unpaid')</span>` : `<span class="badge text-success">@lang('Paid')</span>`;
                    $('#orderNumber').html('#' + response.order_number)
                    $('#item').html(orderItemQuantityCount(response.product_purchase_details))
                    $('#userName').html(response.shipping_information.firstname + " " + response.shipping_information.lastname)
                    $('#number').html(response.shipping_information.phone);
                    $('#location').html(response.shipping_information.address);
                    $('#totalAmount').html(currencyPosition(response.order.total_amount));
                    $('#paymentStatus').html(paymentStatus);
                    $('#orderCreated').html(formateDate(response.created_at))
                }
            });
        }

        function orderItemQuantityCount(orderItemArray) {
            let totalItem = 0;
            orderItemArray.forEach((item) => {
                let quantity = Number(item.quantity);
                totalItem += quantity;
            });
            return totalItem
        }

        function formateDate(dateTime) {
            const options = {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
                hour: 'numeric',
                minute: 'numeric',
                hour12: true
            };
            const date = new Date(dateTime);
            const formattedDate = new Intl.DateTimeFormat('en-US', options).format(date);
            return formattedDate;
        }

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
