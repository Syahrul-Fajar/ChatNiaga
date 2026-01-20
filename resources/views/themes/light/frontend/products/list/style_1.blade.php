@extends($theme . 'layouts.app')
@section('title',trans('Products'))
@section('content')
    <section class="shop-left">
        <div class="container">
            <div class="shop-offcanvas-container">
                <div class="shop-offcanvas-left">

                    <button class="close-btn clear-sidebar" ><span class="fal fa-times"></span></button>
                    <div class="shop-left-aside">
                        <div class="shop-filter">
                            <h6>@lang('Apply Filter')</h6>
                        </div>
                        <ul class="clear-btn-group appliedData flex-wrap">

                        </ul>

                        <!--Accordian Box-->
                        <div class="accordion" id="accordionPanelsStayOpenExample">
                            <form action="{{ route('products') }}" method="get" id="filterByRangeAndCategory">
                                <div class="accordion-item">
                                    <h5 class="accordion-header" id="panelsStayOpen-headingOne">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseOne"
                                                aria-expanded="true" aria-controls="panelsStayOpen-collapseOne">
                                            @lang('Search')
                                        </button>
                                    </h5>
                                    <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse show">
                                        <div class="accordion-body">
                                            <div class="filter-form productSearch">
                                                <input type="text" class="w-100" placeholder="@lang('Type here')..." name="search" value="{{ str_replace('-', ' ', request()->search) }}"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h5 class="accordion-header" id="panelsStayOpen-headingTwo">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseTwo" aria-expanded="true" aria-controls="panelsStayOpen-collapseTwo">
                                            @lang('Categories')
                                        </button>
                                    </h5>
                                    <div id="panelsStayOpen-collapseTwo" class="accordion-collapse collapse show">
                                        <div class="accordion-body">
                                            <div class="filter-form">
                                                @php
                                                    $selectedCategories = [];
                                                    if (request()->has('category')) {
                                                        $selectedCategories = explode(',', request()->category);
                                                    } elseif (request()->has('categories')) {
                                                        $selectedCategories = explode(',', request()->categories);
                                                    }
                                                @endphp
                                                @forelse($categories as $key => $category)
                                                    @if($category->product_count > 0)
                                                        <label class="custom-checkbox">
                                                            <input
                                                                type="checkbox"
                                                                class="checkbox"
                                                                name="category[]"
                                                                value="{{ $category->id }}"
                                                                id="{{ $key }}"
                                                                data-category-name="{{ $category->name }}"
                                                                data-category-slug="{{ $category->slug }}"
                                                                {{ in_array($category->slug, $selectedCategories) ? 'checked' : '' }}
                                                            />
                                                            <span class="checkmark"></span>
                                                            <span class="label-text">{{ $category->name }}</span>
                                                            <span>{{ '('.$category->product_count.')' }}</span>
                                                        </label>
                                                    @endif
                                                @empty
                                                    <p>@lang('No categories available')</p>
                                                @endforelse
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h5 class="accordion-header" id="panelsStayOpen-headingFour">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#panelsStayOpen-collapseFour" aria-expanded="true" aria-controls="panelsStayOpen-collapseFour">
                                            @lang('Price')
                                        </button>
                                    </h5>
                                    <div id="panelsStayOpen-collapseFour" class="accordion-collapse collapse show">
                                        <div class="accordion-body">
                                            <div class="filter-form">
                                                @php
                                                    $ranges = [
                                                        '100-500' => currencyPosition(100) . ' - ' . currencyPosition(500),
                                                        '501-2000' => currencyPosition(501) . ' - ' . currencyPosition(2000),
                                                        '2001-4000' => currencyPosition(2001) . ' - ' . currencyPosition(4000),
                                                        '4001-6000' => currencyPosition(4001) . ' - ' . currencyPosition(6000),
                                                        '6001-10000' => currencyPosition(6001) . ' - ' . currencyPosition(10000),
                                                        '10001-20000' => currencyPosition(10001) . ' - ' . currencyPosition(20000),
                                                        '20001-30000' => currencyPosition(20001) . ' - ' . currencyPosition(30000),
                                                        '30001-40000' => currencyPosition(30001) . ' - ' . currencyPosition(40000),
                                                        '40001-50000' => currencyPosition(40001) . ' - ' . currencyPosition(50000)
                                                    ];
                                                    $selectedPriceRange = request()->price_range;
                                                @endphp
                                                @foreach ($ranges as $range => $label)
                                                    <label class="custom-checkbox">
                                                        <input type="radio" class="checkbox" name="my_range" value="{{ $range }}" {{ $selectedPriceRange == $range ? 'checked' : '' }}>
                                                        <span class="checkmark"></span>
                                                        <span class="label-text">{{ $label }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>

                <div class="shop-offcanvas-right">
                    <div class="filter-body">
                        <div class="filter-body-top">
                            <div class="sorting-container">
                                <div class="sorting-buttton">
                                    <button class="offcanvas-taggle-btn"> <i class="fa-light fa-sliders"></i> @lang('Filters') </button>
                                    @if(isset($sellerProductCount))
                                        <span>{{ $sellerProductCount }} @lang(' items found of ') <b>{{ $sellerName }}</b></span>
                                    @endif
                                </div>
                                <div class="sorting">
                                    <select class="selectpicker nice-select select_sorting" name="sortBy">
                                        <option selected value="">@lang('Default Sorting')</option>
                                        <option value="latest" {{ request()->input('sortBy') == 'latest' ? 'selected' : '' }}>@lang('Latest')</option>
                                        <option value="low_to_high" {{ request()->input('sortBy') == 'low_to_high' ? 'selected' : '' }}>@lang('Low to High')</option>
                                        <option value="high_to_low" {{ request()->input('sortBy') == 'high_to_low' ? 'selected' : '' }}>@lang('High to Low')</option>
                                    </select>
                                </div>
                            </div>
                            <div class="filter-body-content">
                            </div>
                        </div>
                        <div class="row" id="product-list">
                            @forelse($products as $product)
                                <div class="col-lg-4 col-md-6">
                                    <div class="new-arrival-single wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1000ms">
                                        <div class="new-arrival-image-container">
                                            <div class="new-arrival-image">
                                                <a href="{{ route('productDetailsView', [ 'vendor' => optional($product->vendor)->username, 'slug' => $product->slug]) }}" class="productViewContent"
                                                   data-id="{{ $product->id }}"
                                                   data-title="{{ $product->title }}"
                                                   data-price="{{ $product->price }}"
                                                   data-category="{{ optional($product->category)->name }}">
                                                    @foreach($product->media->image as $item)
                                                        <img class="maxWidth" src="{{ getFile(optional($product->media)->image_driver, $item) }}" alt=""/>
                                                        @break
                                                    @endforeach
                                                </a>
                                            </div>
                                            <div class="ribon-container">
                                                <ul>
                                                              @if(0 < $product->product_discount_going)
                                                <li><div class="ribon ribon-red"> {{$product->product_discount_going}}% @lang("OFF")</div></li>
                                                @endif
                                                </ul>
                                            </div>
                                            <div class="new-arrival-icon-list">
                                                <ul>
                                                    <li>
                                                        <a class="cartsButton addToWishList"
                                                           data-product_id="{{ $product->id }}"
                                                           data-name="{{ $product->title }}"
                                                           data-price="{{ $product->price }}"
                                                           data-categoryname="{{ optional($product->category)->name }}">
                                                            <i class="{{ in_array($product->id, $wishlistProductIds) ? 'fa-solid fa-heart text-danger' : 'fa-light fa-heart' }}"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('productDetailsView', ['vendor' => optional($product->vendor)->username, 'slug' => $product->slug]) }}"
                                                           class="lightbox-image productViewContent"
                                                           data-id="{{ $product->id }}"
                                                           data-title="{{ $product->title }}"
                                                           data-price="{{ $product->price }}"
                                                           data-category="{{ optional($product->category)->name }}">
                                                            <i class="fa-light fa-eye"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0)" class="search-btn quickCart" data-product-id="{{ $product->id }}"> <i
                                                                class="fa-light fa-cart-shopping"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="new-arrival-content">
                                            <a href="{{ route('productDetailsView', ['vendor' => optional($product->vendor)->username, 'slug' => $product->slug]) }}" class="productViewContent"
                                               data-id="{{ $product->id }}"
                                               data-title="{{ $product->title }}"
                                               data-price="{{ $product->price }}"
                                               data-category="{{ optional($product->category)->name }}">
                                               @lang($product->title_compact)
                                                <i class="fa-sharp fa-regular fa-arrow-right"></i>
                                            </a>
                                            <p><span>{{ currencyPosition($product->compare_price) }}</span> {{ currencyPosition($product->price) }}</p>
                                        </div>
                                        <input type="hidden" class="product_id" value="{{ $product->id }}">
                                    </div>
                                </div>
                            @empty
                                <div class="notFound text-center p-3">
                                    <img class="w-50" src="{{ asset($themeTrue . 'img/empty.svg') }}" />
                                    <h5 class="mb-0 h5 mt-3">@lang("There isn't found anything")</h5>
                                </div>
                            @endforelse
                        </div>
                        @if(count($products) > 0)
                            <div class="load-more-btn">
                                <a href="javascript:void(0);" class="btn-1" id="load-more" data-offset="0"> @lang('Load More') <i class="fa-solid fa-arrows-rotate"></i> <span></span></a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('script')
    <script>

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('input[name="category[]"]').forEach(function(checkbox) {
                checkbox.addEventListener('change', submitFilterForm1);
            });
            document.querySelectorAll('input[name="my_range"]').forEach(function(radio) {
                radio.addEventListener('change', submitFilterForm1);
            });
            document.querySelector('input[name="search"]').addEventListener('input', submitFilterForm1);
            document.querySelector('select[name="sortBy"]').addEventListener('change', submitFilterForm1);
        });


        $(document).ready(function() {
            function updateSelectedFilters() {
                var $list = $('.clear-btn-group.appliedData');
                $list.empty();

                $('input[type="checkbox"].checkbox:checked').each(function() {
                    var categoryName = $(this).data('category-name');
                    var categoryId = $(this).val();

                    var listItem = `<li>
                                        <a href="javascript:void(0)" class="remove-category" data-category-id="${categoryId}">
                                            <span>${categoryName}</span>
                                            <i class="fa-regular fa-xmark clear-icon"></i>
                                        </a>
                                    </li>`;
                    $list.append(listItem);
                });

                var $selectedPriceRange = $('input[type="radio"].checkbox:checked');
                if ($selectedPriceRange.length) {
                    var priceRangeLabel = $selectedPriceRange.siblings('.label-text').text();
                    var priceRangeValue = $selectedPriceRange.val();

                    var listItem = `<li>
                                        <a href="javascript:void(0)" class="remove-price-range" data-price-range="${priceRangeValue}">
                                            <span>${priceRangeLabel}</span>
                                            <i class="fa-regular fa-xmark clear-icon"></i>
                                        </a>
                                    </li>`;
                    $list.append(listItem);
                }
            }
            updateSelectedFilters();

            $(document).on('change', 'input[type="checkbox"].checkbox, input[type="radio"].checkbox', function() {
                updateSelectedFilters();
            });

            $(document).on('click', '.remove-category', function() {
                var categoryId = $(this).data('category-id');
                $('input[type="checkbox"].checkbox[value="' + categoryId + '"]').prop('checked', false);
                updateSelectedFilters();
                submitFilterForm1()
            });

            $(document).on('click', '.remove-price-range', function() {
                var priceRangeValue = $(this).data('price-range');
                $('input[type="radio"].checkbox[value="' + priceRangeValue + '"]').prop('checked', false);
                updateSelectedFilters();
                submitFilterForm1()
            });



            let wishlistProductIds = {!! json_encode($wishlistProductIds) !!};

            $('#load-more').click(function() {
                let button = $('#load-more');
                let offset = parseInt(button.data('offset'));
                let displayedProductIds = [];
                $('.product_id').each(function() {
                    displayedProductIds.push($(this).val());
                });

                // current filter and sorting parameters from the URL
                let urlParams = new URLSearchParams(window.location.search);
                let params = {
                    offset: offset,
                    search: urlParams.get('search') || '',
                    seller: urlParams.get('seller') || '',
                    category: urlParams.get('category') || urlParams.get('categories') || '',
                    price_range: urlParams.get('price_range') || '',
                    sortBy: urlParams.get('sortBy') || '',
                    displayedProductIds: displayedProductIds,
                    _token: '{{ csrf_token() }}'
                };

                $.ajax({
                    url: "{{ route('load.products') }}",
                    method: 'POST',
                    data: params,
                    success: function(products) {
                        if (products.length > 0) {
                            products.forEach(product => {
                                let imagesHtml = '';
                                if (product.media && product.media.image && product.media.image.length > 0) {
                                    let imageUrl = product.media.formated_image;
                                    if (imageUrl) {
                                        imagesHtml = `<img src="${imageUrl}" alt=""/>`;
                                    }
                                }
                                let vendor = product.vendor.username;
                                let slug = product.slug;
                                let url = "{{ route('productDetailsView', ['vendor' => ':vendor', 'slug' => ':slug']) }}";
                                url = url.replace(':vendor', vendor).replace(':slug', slug);
                                let truncatedTitle = product.title_compact;

                                let productHtml = `<div class="col-lg-4 col-md-6">
                                                        <div class="new-arrival-single wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1000ms">
                                                            <div class="new-arrival-image-container">
                                                                <div class="new-arrival-image">
                                                                    <a href="${url}" class="productViewContent"
                                                                        data-id="${product.id}"
                                                                        data-title="${product.title}"
                                                                        data-price="${product.price}"
                                                                        data-category="${product.category.name}">
                                                                        ${imagesHtml}
                                                                    </a>
                                                                </div>
                                                                <div class="ribon-container">
                                                                    <ul>

                                                                        ${product.product_discount_going > 0 ? `<li>
                                                                    <div class="ribon ribon-red">${product.product_discount_going}% {{ __('OFF') }}</div>
                                                                </li>` : ''}
                                                                    </ul>
                                                                </div>
                                                                <div class="new-arrival-icon-list">
                                                                    <ul>
                                                                        <li>
                                                                            <a class="cartsButton addToWishList"
                                                                                data-product_id="${product.id}"
                                                                                data-name="${product.title}"
                                                                                data-price="${product.price}"
                                                                                data-categoryname="${product.category.name}">
                                                                                <i class="${wishlistProductIds.includes(product.id) ? 'fa-solid fa-heart text-danger' : 'fa-light fa-heart'}"></i>
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a href="${url}" class="lightbox-image">
                                                                                <i class="fa-light fa-eye"></i>
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a href="javascript:void(0)" class="search-btn quickCart" data-product-id="${product.id}">
                                                                                <i class="fa-light fa-cart-shopping"></i>
                                                                            </a>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                            <div class="new-arrival-content">
                                                                <a href="${url}" class="productViewContent"
                                                                    data-id="${product.id}"
                                                                    data-title="${product.title}"
                                                                    data-price="${product.price}"
                                                                    data-category="${product.category.name}">${product.title_compact}
                                                                                                            <i class="fa-sharp fa-regular fa-arrow-right"></i>
                                                                    </a>
                                                                <p><span>${currencyPosition(product.compare_price)}</span> ${currencyPosition(product.price)}</p>
                                                            </div>
                                                            <input type="hidden" class="product_id" value="${product.id}">
                                                        </div>
                                                    </div>`;
                                $('#product-list').append(productHtml);
                            });
                            button.data('offset', offset + 3);
                        } else {
                            button.text('No more products').prop('disabled', true);
                        }
                    },
                });
            });

            function truncateString(str, num) {
                if (str.length <= num) {
                    return str;
                }
                return str.slice(0, num) + '...';
            }
        });


        //quick product cart view
        $(document).on('click','.quickCart',  function (event) {
            event.preventDefault();
            let product_id = $(this).data('product-id');
            let $modalBody = $('#quick_product_cart_view');
            $modalBody.empty();
            Notiflix.Block.dots('#quick_product_cart_view');

            $.ajax({
                url: "{{ route('product.quick.cart.view') }}",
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

        $(document).on('click', '.productViewContent', function (){
            let id = $(this).data('id');
            let title = $(this).data('title');
            let price = $(this).data('price');
            let category = $(this).data('category');
            fbq('track', 'ViewContent', {
                content_name: title,
                content_category: category,
                content_ids: [id],
                content_type: 'product',
                value: price,
                currency: @json(basicControl()->base_currency),
            });
        })

        // Sorting Product
        $(document).on('change', '.select_sorting' ,function () {
            submitFilterForm1()
        });


        $(document).on('click','.clear-sidebar',function(){
            $('.shop-offcanvas-left').toggleClass('collapsed');
            $('.shop-offcanvas-right').toggleClass('expanded');
        })


        function submitFilterForm1() {
            let queryString = '';

            let search = document.querySelector('input[name="search"]').value;
            if (search) {
                search = search.replace(/\s+/g, '-');
                queryString += 'search=' + encodeURIComponent(search) + '&';
            }

            let categories = Array.from(document.querySelectorAll('input[name="category[]"]:checked')).map(cb => cb.getAttribute('data-category-slug'));
            if (categories.length > 0) {
                if (categories.length > 1) {
                    queryString += 'categories=' + categories.join(',') + '&';
                } else {
                    queryString += 'category=' + categories[0] + '&';
                }
            }

            let range = document.querySelector('input[name="my_range"]:checked');
            if (range) {
                queryString += 'price_range=' + range.value + '&';
            }

            let sortBy = document.querySelector('select[name="sortBy"]').value;
            if (sortBy !== '') {
                queryString += 'sortBy=' + sortBy + '&';
            }

            if (queryString.endsWith('&')) {
                queryString = queryString.slice(0, -1);
            }
            let url = new URL(window.location.href);
            url.search = queryString;
            window.location.href = url.toString();
        }
    </script>
@endpush

