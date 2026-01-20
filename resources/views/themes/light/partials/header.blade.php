
<div class="header-lower">
    <div class="container">
        <div class="inner-container d-flex align-items-center justify-content-between">

            <div class="left-column">
                <div class="logo-box">
                    <div class="logo">
                        <a href="{{ url('/') }}">
                            <img src="{{ getFile(basicControl()->logo_driver,basicControl()->logo) }}" alt="logo">
                        </a>
                    </div>
                </div>
            </div>

            <div class="middle-column d-flex align-items-center">
                <div class="nav-outer">
                    <div class="mobile-nav-toggler"><img src="{{ asset($themeTrue. 'img/icons/icon-bar.png') }}" alt="icon"></div>
                    <nav class="main-menu navbar-expand-md navbar-light">
                        <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                            {!! renderHeaderMenu(getHeaderMenuData()) !!}
                        </div>
                    </nav>
                </div>
            </div>

            <div class="right-column d-flex align-items-center">
                <div class="header-right-inner">
                    <div class="header-right-form search-box">
                        <form class="search-form">
                            <div class="hrader-search-input select-option">
                                <input type="text" class="soValue optionSearch" id="searchInput" placeholder="@lang('Search here')" aria-label="Search"/>
                            </div>
                            <div class="search-content-box">
                                <ul class="search-options" id="suggestions">

                                </ul>
                            </div>
                        </form>
                    </div>
                    <div class="wishlist">
                        <a href="{{ route('wish.list') }}" class="header-right-icon"><i class="fa-light fa-heart"></i> <span class="wishListNumber">{{ $wishlistCount ?? 0 }}</span></a>
                    </div>
                    <div class="cart">
                        <a href="{{ route('cart.list') }}" class="header-right-icon"><i class="fa-light fa-cart-shopping"></i> <span id="cartNumber" class="cartNumber">{{ Cart::getTotalQuantity() }}</span></a>
                    </div>
                    <div class="sign-up">
                        @guest
                            <a href="{{ route('login') }}" class="header-right-icon"><i class="fa-light fa-user"></i></a>
                        @else
                            <div class="account">
                                @if(Auth::user()->image)
                                    <img src="{{ getFile(Auth::user()->image_driver, Auth::user()->image) }}" alt="">
                                @else
                                    <img src="{{ asset($themeTrue . 'img/no-image.png') }}" alt="">
                                @endif
                                <ul class="acount-dropdown dropdown">
                                    <li><a href="{{ route('user.dashboard') }}">@lang('Dashboard')</a></li>
                                    <li><a href="{{ route('logout') }}"
                                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            @lang('Sign Out')
                                        </a>
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                            @csrf
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- sticky header -->
<div class="sticky-header">
    <div class="header-upper">
        <div class="container">
            <div class="inner-container d-flex align-items-center justify-content-between">
                <div class="left-column d-flex align-items-center">
                    <div class="logo-box">
                        <div class="logo">
                            <a href="{{ url('/') }}">
                                <img src="{{ getFile(basicControl()->logo_driver,basicControl()->logo) }}" alt="logo">
                            </a>
                        </div>
                    </div>
                </div>

                <div class="nav-outer">
                    <div class="mobile-nav-toggler"><img src="{{ asset($themeTrue. 'img/icons/icon-bar.png') }}" alt=""></div>
                    <nav class="main-menu navbar-expand-md navbar-light">
                    </nav>
                </div>

                <div class="right-column d-flex align-items-center">
                    <div class="header-right-inner">
                        <div class="wishlist">
                            <a href="{{ route('wish.list') }}" class="header-right-icon"><i class="fa-light fa-heart"></i> <span class="wishListNumber">{{ $wishlistCount ?? 0 }}</span></a>
                        </div>
                        <div class="cart">
                            <a href="{{ route('cart.list') }}" class="header-right-icon"><i class="fa-light fa-cart-shopping"></i> <span id="cartNumber" class="cartNumber">{{ Cart::getTotalQuantity() }}</span></a>
                        </div>
                        <div class="sign-up">
                            @guest
                                <a href="{{ route('login') }}" class="header-right-icon"><i class="fa-light fa-user"></i></a>
                            @else
                                <div class="account">
                                    @if(Auth::user()->image)
                                        <img src="{{ getFile(Auth::user()->image_driver, Auth::user()->image) }}" alt="">
                                    @else
                                        <img src="{{ asset($themeTrue . 'img/no-image.png') }}" alt="">
                                    @endif
                                    <ul class="acount-dropdown dropdown">
                                        <li><a href="{{ route('user.dashboard') }}">@lang('Dashboard')</a></li>
                                        <li><a href="{{ route('logout') }}"
                                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                                @lang('Sign Out')
                                            </a>
                                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                                @csrf
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            @endguest
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- sticky header -->



<!-- mobile menu -->
<div class="mobile-menu">
    <div class="menu-backdrop"></div>
    <div class="close-btn"><span class="fal fa-times"></span></div>

    <nav class="menu-box">
        <div class="nav-logo"><a href="{{ url('/') }}"><img src="{{ getFile(basicControl()->admin_dark_mode_logo_driver,basicControl()->admin_dark_mode_logo) }}" alt="logo"></a></div>
        <div class="menu-outer">

        </div>
        <div class="right-column d-flex align-items-center">
            <div class="header-right-inner">
                <div class="wishlist">
                    <a href="{{ route('wish.list') }}" class="header-right-icon"><i class="fa-light fa-heart"></i> <span class="wishListNumber">{{ $wishlistCount ?? 0 }}</span></a>
                </div>
                <div class="cart">
                    <a href="{{ route('cart.list') }}" class="header-right-icon"><i class="fa-light fa-cart-shopping"></i> <span id="cartNumber" class="cartNumber">{{ Cart::getTotalQuantity() }}</span></a>
                </div>
                <div class="sign-up">
                    @guest
                        <a href="{{ route('login') }}" class="header-right-icon"><i class="fa-light fa-user"></i></a>
                    @else
                        <div class="account">
                            @if(Auth::user()->image)
                                <img src="{{ getFile(Auth::user()->image_driver, Auth::user()->image) }}" alt="">
                            @else
                                <img src="{{ asset($themeTrue . 'img/no-image.png') }}" alt="">
                            @endif
                            <ul class="acount-dropdown dropdown">
                                <li><a href="{{ route('user.dashboard') }}">@lang('Dashboard')</a></li>
                                <li><a href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        @lang('Sign Out')
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>
</div>

@push('js-lib')

@endpush

@push('script')
    <script>


        $(document).ready(function () {
            let content = @json(Cart::getContent());
            renderCartItem(content);
        })

        // add to cart
        $(document).on('submit', '.addToCart', function (e) {
            e.preventDefault();
            var url = $(this).attr('action');
            var request = $(this).serialize();

            let product_id = $(this).data('product_id');
            let name = $(this).data('name');
            let price = $(this).data('price');
            let category = $(this).data('categoryname');
            fbq('track', 'AddToCart', {
                content_name: name,
                content_category: category,
                content_ids: [product_id],
                content_type: 'product',
                value: price,
                currency: @json(basicControl()->base_currency)
            });

            if ($('.productVariantQty').text() === 'Out of Stock') {
                Notiflix.Notify.failure('Product Variant is Out of Stock');
            } else {
                $.ajax({
                    url: url,
                    type: 'post',
                    async: false,
                    data: request,
                    success: function (response) {
                        $('.cartNumber').text(response.totalQuantity);
                        $('#subtotalAmount').text(currencyPosition(response.totalPrice));
                        renderCartItem(response.totalCartItem);
                        Notiflix.Notify.success(response.message);
                        $('#search-popup-two').removeClass('popup-visible');
                    }
                });
            }

        });


        // delete  cart item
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
                    let cartTotalQty = response.totalQuantity;
                    $('.cartNumber').text(response.totalQuantity);
                    $('.cartSubTotal').text(currencyPosition(response.subTotalPrice));
                    $('#subtotalAmount').text(currencyPosition(response.subTotalPrice));
                    $('.cartTotalPrice').text(currencyPosition(response.totalPrice));
                    renderCartItem(response.totalCartItem);
                    Notiflix.Notify.success(response.message);
                    if (cartTotalQty === 0) {
                        window.location.href = "{{ route('products') }}";
                    }
                }
            });
            $(this).closest('.cart-single').remove();
        });


        // for add to wish lish
        $(document).on('click', '.addToWishList', function () {
            let product_id = $(this).data('product_id');
            let icon = $(this).find('i');

            let name = $(this).data('name');
            let price = $(this).data('price');
            let category = $(this).data('categoryname');
            fbq('track', 'AddToWishlist', {
                content_name: name,
                content_category: category,
                content_ids: [product_id],
                content_type: 'product',
                value: price,
                currency: @json(basicControl()->base_currency)
            });

            $.ajax({
                url: '{{ route("wishList.add") }}',
                method: 'POST',
                data: {
                    product_id: product_id,
                    _token: '{{ csrf_token() }}'
                },
                success: function (response) {
                    Notiflix.Notify.success(response.message);
                    $('.wishListNumber').text(response.wishlist_count);
                    if (response.message === 'Product added to wishlist') {
                        icon.removeClass('fa-light').addClass('fa-solid text-danger');
                    } else {
                        icon.removeClass('fa-solid text-danger').addClass('fa-light');
                    }
                }
            });
        });


        let renderCartItem = function (totalItem) {
            let cartHtml = '';
            $.each(totalItem, function (index, value) {
                if (value.quantity > 0) {
                    cartHtml += `<div class="cart-box d-flex align-items-center prodcutCartItem parent">
                                <div class="cart-img">
                                    <img class="img-fluid" src="${value.attributes.image}" alt=""/>
                                </div>
                                <div class="cart-content-box w-50">
                                    <div class="cart-content">
                                        <h5>${value.name}</h5>
                                        <div class="cart-details">`

                    $.each(value.attributes.variants, function (variantKey, variantValue) {
                        if (variantValue !== null && variantValue !== '') {
                            cartHtml += `<h6>${variantKey}: ${variantValue}</h6>`;
                        }
                    });
                    cartHtml += `<h6> Seller_id: #${value.attributes.vendor_id[0].vendor_id}</h6>`;

                    cartHtml += `</div>
                                    </div>
                                    <div class="cart-info d-flex align-items-center justify-content-between">
                                        <div class="prize">
                                            <h6><span class="itemPrice">${currencyPosition(value.price)}</span></h6>
                                        </div>
                                        <div class="cart-quantity">
                                            <span class="cartItemsQty">${value.quantity} qty</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="trash-icon">
                                    <a href="javascript:void(0)" class="remove-item" data-item-id="${value.id}"><i class="fa-light fa-trash removeCartItem"></i></a>

                                </div>
                            </div>`;
                }
            });
            $('#cartItemRender').empty().append(cartHtml);

        }


        //search
        $('#searchInput').keyup(function() {
            var query = $(this).val();
            if (query.length > 2) {
                $.ajax({
                    url: '{{ route("product.search") }}',
                    method: 'GET',
                    data: { query: query },
                    success: function(response) {
                        var suggestions = '';
                        if (response.length > 0) {
                            $.each(response, function(index, product) {
                                let vendor = product.vendor.username;
                                let slug = product.slug;
                                let url = "{{ route('productDetailsView', ['vendor' => ':vendor', 'slug' => ':slug']) }}";
                                url = url.replace(':vendor', vendor).replace(':slug', slug);
                                url += `?search=true`;
                                suggestions += '<li><a href="javascript:void(0)" class="d-flex align-items-center searchItemValue" data-query="'+query+'" data-url="'+url+'" data-vendor="'+vendor+'" data-slug="'+slug+'"><div class="options-list-icon me-2"><img src="' + product.media.image + '"></div><div class="options-list-inner"><p class="lh-sm">' + product.title + '</p></div></a></li>';
                            });
                        } else {
                            suggestions = '<li>Not found</li>';
                        }
                        $('.search-content-box').addClass('productSearchBox');
                        $('#suggestions').html(suggestions).css('display', 'block');
                    }
                });
            } else {
                $('.search-content-box').removeClass('productSearchBox');
                $('#suggestions').html('').css('display', 'none');
            }
        });


        $(document).on('click', '.searchItemValue', function (e){
            e.preventDefault();
            let url = $(this).data('url');
            let query = $(this).data('query');
            fbq('track', 'Search', {
                search_string: query
            });

            $.ajax({
                url: url,
                method: 'GET',
                data: {
                    search: true,
                    query: query
                },
                success: function(response) {
                    window.location.href = url;
                }
            });
        })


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
