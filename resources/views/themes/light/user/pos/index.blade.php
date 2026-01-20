@extends($theme.'layouts.user')
@section('title',trans('POS'))
@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-end">
                <div class="col-sm mb-2 mb-sm-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-no-gutter">
                            <li class="breadcrumb-item"><a class="breadcrumb-link"
                                                           href="{{ route('user.dashboard') }}">@lang("Dashboard")</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">@lang("POS")</li>
                        </ol>
                    </nav>
                    <h1 class="page-header-title">@lang("POS")</h1>
                </div>
            </div>
        </div>


        <div class="row">
            <div class="d-flex justify-content-end mb-3 px-3">
                <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasScrolling" aria-controls="offcanvasScrolling">
                    <i class="fa-light fa-cart-shopping"></i>@lang(' Cart Items') (<span id="numberOfItem">0</span>)</button>
            </div>
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="d-flex">
                                <div class="col-md-4 mb-3 mb-md-0">
                                    <label>@lang('Category')</label>
                                    <div class="tom-select-custom">
                                        <select class="js-select form-select @error('category_id') is-invalid @enderror"
                                                id="categorySelect" name="category_id">
                                            <option value="">@lang('Select a category')</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}">@lang($category->name)</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3 mb-md-0 px-1">
                                    <label>@lang('Subcategory')</label>
                                    <div class="tom-select-custom">
                                        <select class="form-select subCategorySelect" id="subcategorySelect"
                                                name="subcategory_id">
                                            <option value="">@lang('Select a subcategory')</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>@lang('Search')</label>
                                        <input type="text" id="searchInput" class="form-control"
                                               placeholder="Search...">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row row-cols-1 row-cols-md-3 mt-4 g-4" id="productItem">
                            @forelse($products as $product)
                                <div class="col-xl-3 col-lg-4  col-md-6  col-sm-6 wow fadeInUp">
                                    <div class="card text-center">
                                        <div class="card-box productItemCard" data-product-id="{{ $product->id }}"
                                             data-bs-toggle="modal" data-bs-target="#product_quick_view_modal">
                                            <div class="card-body">
                                                <div class="new-arrival-single wow fadeInUp d-flex flex-column gap-4"
                                                     data-wow-delay="200ms" data-wow-duration="1000ms">
                                                    <div class="new-arrival-image-container">
                                                        <div class="new-arrival-image">
                                                            @foreach(optional($product->media)->image as $item)
                                                                <img class="maxWidth"
                                                                     src="{{ getFile($product->media->image_driver, $item) }}"
                                                                     alt=""/>
                                                                @break
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                    <div class="new-arrival-content">
                                                        <h4>
                                                            <a href="javascript:void(0)" class="text-dark ">
                                                                {{ Illuminate\Support\Str::limit($product->title, 30) }}
                                                            </a>
                                                        </h4>
                                                        <p class="mb-0">
                                                            <del
                                                                class="text-danger">{{ currencyPosition($product->compare_price) }}</del> {{ currencyPosition($product->price) }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="offcanvas offcanvas-end pos_offcanvas" data-bs-scroll="true" data-bs-backdrop="false" tabindex="-1"
         id="offcanvasScrolling" aria-labelledby="offcanvasScrollingLabel">
        <div class="offcanvas-header">
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-4">
            <form class="cart-form" method="post" action="{{ route('user.pos.checkout') }}">
                @csrf
                <input type="hidden" name="cartItems" id="cartItems">
                <input type="hidden" name="subtotal_amount" id="subtotal_amount" value="0"/>
                <input type="hidden" name="tax" id="tax" value="0"/>
                <input type="hidden" name="vat" id="vat" value="0"/>
                <input type="hidden" name="discount" id="discount" value="0"/>
                <input type="hidden" name="total_amount" id="total_amount" value=""/>

                <level>@lang('Select User')</level>
                <div class="input-group tom-select-custom">
                    <select class="js-select form-select @error('user_id') is-invalid @enderror"
                            id="userSelect" name="user_id">
                        <option value="">@lang('Select a User')</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">@lang($user->firstname.' '.$user->lastname)</option>
                        @endforeach
                    </select>
                    <button type="button" class="btn btn-sm btn-white" data-bs-toggle="modal" data-bs-target="#addNewUserModal">@lang('Add New User')</button>
                </div>
                @error('user_id')
                <span class="invalid-feedback">{{ $message }}</span>
                @enderror

                <div id="item-container" class="item-container">
                    <div id="emptyImage">
                        <svg xmlns="http://www.w3.org/2000/svg" data-name="Capa 1" viewBox="0 0 50 62.5" x="0px"
                             y="0px">
                            <path
                                d="M2.5,6.72A1.88,1.88,0,0,1,4.39,4.83H8a4.4,4.4,0,0,1,4,2.52H44.35a3.15,3.15,0,0,1,3,4l-3.23,12a5.68,5.68,0,0,1-5.48,4.2H16l.43,2.25a1.88,1.88,0,0,0,1.85,1.53H41a1.9,1.9,0,0,1,0,3.79H18.23a5.68,5.68,0,0,1-5.57-4.61L8.6,9.12A.63.63,0,0,0,8,8.61H4.39A1.88,1.88,0,0,1,2.5,6.72ZM12.59,41.39a3.78,3.78,0,1,1,3.78,3.78,3.78,3.78,0,0,1-3.78-3.78Zm26.47-3.78a3.78,3.78,0,0,1,0,7.56h0a3.78,3.78,0,0,1,0-7.56Z"/>
                        </svg>
                        <h4>{{__('Cart Empty')}}</h4>
                    </div>
                </div>

                <div>
                    <div id="order-details">
                        <div class="checkout-content my-3">
                            <div class="item">
                                <h5 class="mb-0">@lang('Subtotal')</h5>
                                <h6 class="mb-0 subTotalValue">0</h6>
                            </div>
                            <div class="item">
                                <h6 class="mb-0">@lang('(+) Tax Charge')</h6>
                                <p class="taxValue mb-0">0</p>
                            </div>
                            <div class="item">
                                <h6 class="mb-0">@lang('(+) Vat Charge')</h6>
                                <p class="vatValue mb-0">0</p>
                            </div>
                            <div class="item">
                                <h5 class="mb-0">@lang('Total')</h5>
                                <h6 class="mb-0 totalAmount">0</h6>
                            </div>
                            <div class="item">
                                <h6 class="mb-0">@lang('(-) Discount')</h6>
                                <p class="mb-0 totalDiscount">0</p>
                            </div>
                            <div class="item">
                                <h5 class="mb-0">@lang('Gross Total')</h5>
                                <h6 class="mb-0 grossAmount">0</h6>
                            </div>
                        </div>

                        <div class="cuppon mb-2">
                            <div class="input-group">
                                <input type="text" class="form-control" name="coupon"
                                       placeholder="Apply your cuppon code"
                                       aria-label="Recipient's username" aria-describedby="applyCoupon">
                                <button type="button" id="applyCoupon"
                                        class="input-group-text">@lang('Apply')</button>
                            </div>
                            <span class="discountMessage mx-2"></span>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 mt-0">
                        @lang('Confirm Order')
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- product quick view Modal -->
    <div class="modal fade" id="product_quick_view_modal" tabindex="-1" aria-labelledby="exampleModalLabel2"
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel2"></h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="cart-single cart-single-1 d-flex flex-column flex-lg-row" id="quick_product_cart_view">
                        <!--product details show here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- add new user Modal -->
    <div class="modal fade" id="addNewUserModal" tabindex="-1" aria-labelledby="addNewUserModalLabel2"
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="addNewUserModalLabel2">@lang('Add New User')</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="{{ route('user.pos.add.new.customer') }}" method="post">
                        @csrf
                        <div class="row mb-1">
                            <label for="firstNameLabel"
                                   class="col-sm-3 col-form-label form-label">@lang('First name')</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control input-field" name="firstName"
                                       id="firstNameLabel"
                                       placeholder="First name" aria-label="First name"
                                       data-target=".full_name"
                                       value="{{ old('firstName') }}" autocomplete="off" required>
                                @error('firstName')
                                <span class="invalid-feedback d-inline">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-1">
                            <label for="firstNameLabel"
                                   class="col-sm-3 col-form-label form-label">@lang('Last Name')</label>
                            <div class="col-sm-9">
                                <div class="input-group input-group-sm-vertical">
                                    <input type="text" class="form-control input-field" name="lastName"
                                           id="lastNameLabel"
                                           placeholder="Last name" aria-label="Last name"
                                           data-target=".full_name"
                                           value="{{ old('lastName') }}" autocomplete="off" required>
                                </div>
                                @error('lastName')
                                <span class="invalid-feedback d-inline">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-1">
                            <label for="userNameLabel"
                                   class="col-sm-3 col-form-label form-label">@lang('Username')</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="username" id="userNameLabel"
                                       value="{{ old("username") }}"
                                       placeholder="@lang("Username")" aria-label="@lang("Username")"
                                       autocomplete="off" required>
                                @error('username')
                                <span class="invalid-feedback d-inline">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-1">
                            <label for="emailLabel"
                                   class="col-sm-3 col-form-label form-label">@lang('Email')</label>
                            <div class="col-sm-9">
                                <input type="email" class="form-control" name="email" id="emailLabel"
                                       placeholder="@lang("Email")"
                                       aria-label="@lang("Email")"
                                       autocomplete="off" value="{{ old("email") }}" required>
                                @error('email')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-1">
                            <label for="phoneLabel"
                                   class="col-sm-3 col-form-label form-label">@lang('Phone')</label>
                            <div class="col-sm-9">
                                <input type="text" class="js-input-mask form-control" name="phone"
                                       id="phoneLabel" placeholder="Phone"
                                       aria-label="Phone" value="{{ old('phone') }}"
                                       autocomplete="off">
                                @error('phone')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary mt-1 float-end">@lang('Submit')</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <!-- Order Confirm Modal -->
    <div id="overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(24, 24, 24, 0.5); z-index: 1040;"></div>

    <div id="orderModal" style="display:none; position:fixed; top:15%; left:50%; transform:translate(-50%, 0); background:white; border:1px solid #ccc; padding:20px; z-index: 1050;">
        <div id="modalContent">

        </div>
        <div class="d-flex mt-3 justify-content-between">
            <button id="closeModal" class="btn btn-sm btn-white">@lang('Close')</button>
            <a href="javascript:void(0)" id="printBtn" class="btn btn-sm btn-primary" target="_blank">@lang('Print')</a>
        </div>
    </div>



@endsection

@push('css-lib')
    <link rel="stylesheet" href="{{ asset('assets/admin/css/tom-select.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/flatpickr.min.css') }}">
@endpush

@push('js-lib')
    <script src="{{ asset('assets/admin/js/tom-select.complete.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/flatpickr.min.js') }}"></script>
@endpush

@push('script')
    <script>
        'use strict';
        $(document).on('ready', function () {
            HSCore.components.HSFlatpickr.init('.js-flatpickr')
            HSCore.components.HSTomSelect.init('.js-select', {
                maxOptions: 250,
            })

            @if(session('productPurchaseInfo') && session('footerInfo'))
                var productPurchaseInfo = @json(session('productPurchaseInfo'));
                var footerInfo = @json(session('footerInfo'));
                var createdAt = new Date(productPurchaseInfo.created_at);
                var humanReadableDate = createdAt.toLocaleDateString();
                var humanReadableTime = createdAt.toLocaleTimeString();

                var modalContent = `<div style="max-width: 350px; border: 1px solid; font-size: 14px; color: #707394; padding: 10px; margin: auto">
                                    <div style="text-align: center; border-bottom: 1px dashed #707394; padding-bottom: 10px;">
                                      <h4 style="font-size: 16px; margin: 0;">{{ basicControl()->site_title }}</h4>
                                      <p style="margin: 0; margin-top: 10px;">${footerInfo[0].description.address}</p>
                                      <p style="margin: 0; margin-top: 5px;">Tel: ${footerInfo[0].description.phone}</p>
                                    </div>
                                    <table style="width: 100%; padding: 5px 0; font-size: 12px;">
                                      <tr>
                                        <td style="padding: 2px 0;">Order ID #${productPurchaseInfo.order_number}</td>
                                      </tr>
                                      <tr>
                                        <td style="padding: 2px 0;">${humanReadableDate}</td>
                                        <td style="padding: 2px 0;">${humanReadableTime}</td>
                                      </tr>
                                    </table>

                                    <table style="width: 100%; padding: 5px 0; font-size: 12px; border-top: 1px dashed #707394; border-bottom: 1px dashed #707394;">
                                      <thead>
                                        <tr>
                                          <th style="text-transform: capitalize; text-align: left; padding: 3px;">qty</th>
                                          <th style="text-transform: capitalize; text-align: left; padding: 3px;">Item Description</th>
                                          <th style="text-transform: capitalize; text-align: left; padding: 3px; text-align: right;">Price</th>
                                        </tr>
                                      </thead>
                                      <tbody>`;

                productPurchaseInfo.product_purchase_details.forEach(function(detail) {
                    modalContent += `<tr>
                                <td style="padding: 2px; padding-top: 5px;">${detail.quantity}</td>
                                <td style="padding: 2px; padding-top: 5px;">${detail.product_name.substring(0, 70)}</td>
                                <td style="padding: 2px; padding-top: 5px; text-align: right;">${currencyPosition(detail.price)}</td>
                            </tr>
                            <tr>
                                <td style="padding: 2px 0;"></td>
                                <td style="padding: 2px 0;">`
                    var variants = detail.variants;
                    var variantEntries = Object.entries(variants);
                    variantEntries.forEach(([key, value], index) => {
                        modalContent += `${value}`;
                        if (index < variantEntries.length - 1) {
                            modalContent += ' | ';
                        }
                    });
                        `</td>
                            </tr>`;
                });

                modalContent += `</tbody>
                        </table>
                        <div style="margin-top: 10px; padding-left: 36px;">
                          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 5px;">
                            <p style="margin: 0;">Subtotal:</p>
                            <p style="margin: 0;">${currencyPosition(productPurchaseInfo.sub_total)}</p>
                          </div>
                          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 5px;">
                            <p style="margin: 0;">Tax Fee:</p>
                            <p style="margin: 0;">${currencyPosition(productPurchaseInfo.tax)}</p>
                          </div>
                          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 5px;">
                            <p style="margin: 0;">Vat Fee:</p>
                            <p style="margin: 0;">${currencyPosition(productPurchaseInfo.vat)}</p>
                          </div>
                          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 5px;">
                            <p style="margin: 0;">Discount:</p>
                            <p style="margin: 0;">${currencyPosition(productPurchaseInfo.discount)}</p>
                          </div>
                          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                            <h5 style="margin: 0; font-size: 14px;">Total:</h5>
                            <h5 style="margin: 0; font-size: 14px;">${currencyPosition(productPurchaseInfo.total)}</h5>
                          </div>
                        </div>
                        <p style="margin: 0; font-size: 12px; padding: 7px 0; border-top: 1px dashed #707394; border-bottom: 1px dashed #707394;">
                          Payment Type: Cash
                        </p>
                        <p style="margin: 0; font-size: 12px; text-align: center; margin-top: 10px;">Thank You</p>
                        <p style="margin: 0; font-size: 12px; text-align: center;">Please Come Again</p>
                      </div>`;

                $('#modalContent').html(modalContent);
                showModal();
            @endif

            function showModal() {
                $('#overlay').show();
                $('#orderModal').show();
            }

            function hideModal() {
                $('#overlay').hide();
                $('#orderModal').hide();
            }

            $(document).on('click', '#printBtn', function() {
                var printContent = $('#modalContent').html();
                var printWindow = window.open('', '_blank');
                printWindow.document.write('<html><head><title>Print Preview</title>');
                printWindow.document.write('<style>/* Add any custom styles here */</style>');
                printWindow.document.write('</head><body>');
                printWindow.document.write(printContent);
                printWindow.document.write('</body></html>');
                printWindow.document.close();
                printWindow.focus();
                printWindow.print();
                printWindow.close();
            });

            $(document).on('click', '#closeModal', function() {
                hideModal();
            });

            var currencySymbol = '{{ basicControl()->currency_symbol }}';
            let content = @json(Cart::getContent());
            let cartItemLength = Object.keys(content).length;
            $('#numberOfItem').text(cartItemLength);
            $('#cartItems').val(JSON.stringify(content));
            renderCartItem(content);
            updateTotal()
        });

        document.addEventListener("DOMContentLoaded", function () {
            new TomSelect("#categorySelect", {
            });
            new TomSelect("#userSelect", {
            });
        });

        //get getSubcategory
        $(document).on('change', '#categorySelect', function () {
            $('select[name="subcategory_id"]').html('');
            var category_id = $('#categorySelect').find(":selected").val();
            $.ajax({
                url: "{{ route('user.products.getSubcategory') }}",
                type: "get",
                data: {
                    category_id: category_id,
                },
                success: function (res) {
                    var response = res.data;
                    $.each(response, function (key, value) {
                        $('select[name="subcategory_id"]').append('<option value=" ' + value.id + '">' + value.details.name + '</option>');
                    })
                },
            });
        })

        //get products
        $(document).on('change input', '#categorySelect, #subcategorySelect, #searchInput', function () {
            var categoryId = $('#categorySelect').val();
            var subcategoryId = $('#subcategorySelect').val();
            var search = $('#searchInput').val();

            $.ajax({
                url: '{{ route('user.pos.search') }}',
                type: 'GET',
                data: {
                    categoryId: categoryId,
                    subcategoryId: subcategoryId,
                    search: search
                },
                dataType: 'json',
                beforeSend: function () {
                    Notiflix.Loading.dots('Finding Item...');
                },
                success: function (response) {
                    productItem(response)
                    Notiflix.Loading.remove();
                },
                error: function (error) {
                    Notiflix.Loading.remove();
                }
            });
        })

        //quick product cart view
        $(document).on('click', '.productItemCard', function (event) {
            event.preventDefault();
            let product_id = $(this).data('product-id');
            let $modalBody = $('#quick_product_cart_view');
            $modalBody.empty();
            Notiflix.Block.dots('#quick_product_cart_view');

            $.ajax({
                url: "{{ route('user.pos.quick.cart.view') }}",
                method: 'GET',
                data: {
                    product_id: product_id,
                    _token: '{{ csrf_token() }}'
                },
                success: function (response) {
                    $modalBody.html(response);
                },
            });
        });

        // add to cart
        $(document).on('submit', '.addToCart', function (e) {
            e.preventDefault();
            var url = $(this).attr('action');
            var request = $(this).serialize();

            if ($('.productVariantQty').text() === 'Out of Stock') {
                Notiflix.Notify.failure('Product Variant is Out of Stock');
            } else {
                $.ajax({
                    url: url,
                    type: 'post',
                    async: false,
                    data: request,
                    success: function (response) {
                        updateTotal()
                        renderCartItem(response.totalCartItem);
                        $('#product_quick_view_modal').modal('hide');
                        Notiflix.Notify.success(response.message);
                    }
                });
            }
        });

        // remove cart item
        $(document).on('click', '.remove-item', function () {
            var itemId = $(this).data('item-id');

            $.ajax({
                url: "{{ route('cart.remove') }}",
                type: 'POST',
                data: {
                    itemId: itemId,
                    _token: '{{ csrf_token() }}',
                },
                success: function (response) {
                    updateTotal()
                    renderCartItem(response.totalCartItem);
                    Notiflix.Notify.success(response.message);
                }
            });
        });

        // Increment button click
        $(document).on('click', '.offcanvasItemIncrement', function () {
            let inputField = $(this).closest('.count').find('#offcanvasItemCountInput');
            let currentQuantity = parseInt(inputField.val());
            let quantity = currentQuantity + 1;
            inputField.val(quantity);
            let itemId = $(this).closest('.prodcutCartItem').data('item_id');
            updateCartITem(itemId, quantity);
            updateTotal()
        });


        // Decrement button click
        $(document).on('click', '.offcanvasItemDecrement', function () {
            let inputField = $(this).closest('.count').find('#offcanvasItemCountInput');
            if (parseInt(inputField.val()) > 0) {
                inputField.val(parseInt(inputField.val()) - 1);
                let itemId = $(this).closest('.prodcutCartItem').data('item_id');
                let quantity = inputField.val();
                updateCartITem(itemId, quantity);
                updateTotal()
            }
            if (parseInt(inputField.val()) === 0) {
                let itemId = $(this).closest('.prodcutCartItem').data('item_id');
                $.ajax({
                    url: "{{ route('cart.remove') }}",
                    type: 'POST',
                    data: {
                        itemId: itemId,
                        _token: '{{ csrf_token() }}',
                    },
                    success: function (response) {
                        updateTotal()
                        renderCartItem(response.totalCartItem);
                    }
                });
            }
        });

        // Event listener for applying coupon
        $(document).on('click', '#applyCoupon', function () {
            var couponCode = $('input[name="coupon"]').val();

            $.ajax({
                type: 'POST',
                url: '{{ route("validate.coupon") }}',
                data: {
                    coupon_code: couponCode,
                    _token: "{{ csrf_token() }}"
                },
                success: function (response) {
                    if (response) {
                        var currentDate = new Date();
                        var endDate = new Date(response.end_date);

                        if (endDate >= currentDate) {
                            let currencySymbol = '{{ basicControl()->currency_symbol }}';
                            let discount = response.discount;
                            let minimumOrderPrice = response.minimum_order_price;
                            let currentTotalVal = $('.totalAmount').text().replace(currencySymbol, '');
                                currentTotalVal = currentTotalVal.replace(/,/g, '');
                            let currentTotal = parseFloat(currentTotalVal);

                            if (currentTotal >= minimumOrderPrice) {
                                if (response.discount_type === '0') {
                                    $('.totalDiscount').text(currencyPosition(discount));
                                    $('.discountMessage').text('You got ' + currencyPosition(discount) + ' discount').css({'color': 'green'});
                                    updateTotal();
                                }
                                if (response.discount_type === '1') {
                                    let discountAmount = (currentTotal * discount / 100);
                                    $('.totalDiscount').text(currencyPosition(discountAmount));
                                    $('.discountMessage').text('You got ' + currencyPosition(discountAmount) + ' discount').css({'color': 'green'});
                                    updateTotal();
                                }
                            } else {
                                handleDiscountErrors('Minimum order price not met. ', 'red');
                            }
                        } else {
                            handleDiscountErrors('Coupon has expired. ' + '', 'red');
                        }
                    } else {
                        handleDiscountErrors('Invalid coupon code.', 'red');
                    }
                }
            });
        });

        function getTaxAndVat(cartItems){
            var productsId = [];
            Object.keys(cartItems).forEach(productId => {
                productsId.push(cartItems[productId].attributes.product_id);
            });
            $.ajax({
                type: 'POST',
                url: '{{ route("get.shipping.charge") }}',
                data: {
                    productsId: productsId,
                    _token: "{{ csrf_token() }}"
                },
                success: function (response) {
                    $('.taxValue').text(currencyPosition(response.tax));
                    $('.vatValue').text(currencyPosition(response.vat));
                    $('#tax').val(response.tax);
                    $('#vat').val(response.vat);
                }
            });
        }

        // Function to update cart data
        function updateCartITem(itemId, quantity) {
            $.ajax({
                url: "{{ route('cart.update') }}",
                type: 'POST',
                data: {
                    item_id: itemId,
                    new_quantity: quantity,
                    _token: '{{ csrf_token() }}',
                },
                success: function (response) {
                    updateTotal()
                    renderCartItem(response.totalCartItem);
                }
            });
        }

        // Function to handle error states
        function handleDiscountErrors(message, color) {
            $('#totalDiscount').text(currencyPosition(0));
            $('.discountMessage').text(message).css({'color': color});
        }

        function updateTotal() {
            $.ajax({
                url: "{{ route('get.cart.data') }}",
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                },
                success: function (response) {
                    let currencySymbol = '{{ basicControl()->currency_symbol }}';
                    getTaxAndVat(response.totalCartItem)
                    var subtotal = response.subTotalPrice;
                    var totalTax = parseFloat($('.taxValue').text().replace(currencySymbol, ''));
                    var totalVat = parseFloat($('.vatValue').text().replace(currencySymbol, ''));
                    var totalDiscount = parseFloat($('.totalDiscount').text().replace(currencySymbol, ''));
                    var total = subtotal + totalTax + totalVat;
                    var grossTotal = total - totalDiscount;

                    $('.subTotalValue').text(currencyPosition(subtotal));
                    $('.taxValue').text(currencyPosition(totalTax));
                    $('.vatValue').text(currencyPosition(totalVat));
                    $('.totalAmount').text(currencyPosition(total));
                    $('.totalDiscount').text(currencyPosition(totalDiscount));
                    $('.grossAmount').text(currencyPosition(grossTotal));


                    // Hidden input field value
                    $('#cartItems').val(JSON.stringify(response.totalCartItem));
                    $('#subtotal_amount').val(subtotal);
                    $('#tax').val(totalTax);
                    $('#vat').val(totalVat);
                    $('#discount').val(totalDiscount);
                    $('#total_amount').val(total);

                }
            });
        }



        //function to fetch products
        function productItem(data) {
            $('#productItem').html('');

            if (data.length) {
                let markup = '';
                data.forEach(item => {
                    let productTitle = item.title ? item.title : 'No Title';
                    let truncatedTitle = productTitle.length > 30 ? productTitle.substring(0, 30) + '...' : productTitle;
                    let price = item.price ? currencyPosition(item.price) : '';
                    let comparePrice = item.compare_price ? currencyPosition(item.compare_price) : '';
                    let image = item.media.image;

                    markup += `<div class="col-xl-3 col-lg-4  col-md-6  col-sm-6 wow fadeInUp">
                                    <div class="card text-center">
                                        <div class="card-box productItemCard" data-product-id="${item.id}"
                                             data-bs-toggle="modal" data-bs-target="#product_quick_view_modal">
                                            <div class="card-body">
                                                <div class="new-arrival-single wow fadeInUp d-flex flex-column gap-4"
                                                     data-wow-delay="200ms" data-wow-duration="1000ms">
                                                    <div class="new-arrival-image-container">
                                                        <div class="new-arrival-image">
                                                            <img class="maxWidth" src="${image}" alt=""/>
                                                        </div>
                                                    </div>
                                                    <div class="new-arrival-content">
                                                        <h4><a href="javascript:void(0)" class="text-dark ">${truncatedTitle}</a></h4>
                                                        <p class="mb-0"><del class="text-danger">${comparePrice}</del> ${price}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>`;
                });

                $('#productItem').append(markup);
            } else {
                $('#productItem').html('<p>No products found.</p>');
            }
        }

        //function to render cart Item
        let renderCartItem = function (totalItem) {
            let cartHtml = '';
            $('#emptyImage').remove();
            $('#item-container').html('');

            $.each(totalItem, function (index, value) {
                if (value.quantity > 0) {
                    cartHtml += `<div class="item prodcutCartItem parent" data-item_id="${value.id}">
                                    <div class="img-box">
                                        <img class="img-fluid" src="${value.attributes.image}" alt=""/>
                                    </div>
                                <div class="text-box">
                                        <h5 class="title">${value.name}</h5>
                                        <div class="d-flex flex-column gap-1">
                                            <div class="d-flex align-items-center flex-wrap variant-items">`

                    $.each(value.attributes.variants, function (variantKey, variantValue) {
                        if (variantValue !== null && variantValue !== '') {
                            cartHtml += `<p class="mb-0 fs-6">${variantKey}: ${variantValue}</p>`;
                        }
                    });

                    cartHtml += `</div>
                                            <div class="prize">
                                                <h6 class="mb-0"><span class="itemPrice" data-price="${value.price}">${currencyPosition(value.price)}</span></h6>
                                            </div>
                                        </div>
                                        <div class="count d-flex mt-2">
                                            <button type="button" class="offcanvasItemDecrement"><i class="fa-solid fa-minus"></i></button>
                                            <input type="text" class="form-control product_qty text-center" id="offcanvasItemCountInput" name="quantity" value="${value.quantity}">
                                            <button type="button" class="offcanvasItemIncrement"><i class="fa-solid fa-plus"></i></button>
                                        </div>
                                        <a href="javascript:void(0)" class="remove-item" data-item-id="${value.id}"><i class="fa-solid fa-xmark"></i></a>
                                </div>

                            </div>`;
                }
            })
            $('#numberOfItem').text(Object.keys(totalItem).length);
            if (Object.keys(totalItem).length > 0) {
                $('#item-container').append(cartHtml);
            } else {
                let html = `<div id="emptyImage">
                            <svg xmlns="http://www.w3.org/2000/svg" data-name="Capa 1" viewBox="0 0 50 62.5" x="0px" y="0px"><path d="M2.5,6.72A1.88,1.88,0,0,1,4.39,4.83H8a4.4,4.4,0,0,1,4,2.52H44.35a3.15,3.15,0,0,1,3,4l-3.23,12a5.68,5.68,0,0,1-5.48,4.2H16l.43,2.25a1.88,1.88,0,0,0,1.85,1.53H41a1.9,1.9,0,0,1,0,3.79H18.23a5.68,5.68,0,0,1-5.57-4.61L8.6,9.12A.63.63,0,0,0,8,8.61H4.39A1.88,1.88,0,0,1,2.5,6.72ZM12.59,41.39a3.78,3.78,0,1,1,3.78,3.78,3.78,3.78,0,0,1-3.78-3.78Zm26.47-3.78a3.78,3.78,0,0,1,0,7.56h0a3.78,3.78,0,0,1,0-7.56Z"/></svg>
                            <h4>{{__('Cart Empty')}}</h4>
                        </div>`
                $('#item-container').append(html);
            }

        }


        function currencyPosition(amount) {
            var basic = @json(basicControl());

            amount = parseFloat(amount).toFixed(2);
            // Convert amount to a number and apply locale formatting with thousand separator and two digits after the decimal point
            amount = parseFloat(amount).toLocaleString(undefined, {minimumFractionDigits: (amount % 1 === 0 ? 0 : 1), maximumFractionDigits: 2});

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

