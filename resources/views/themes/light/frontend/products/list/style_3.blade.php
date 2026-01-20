@extends($theme . 'layouts.app')
@section('title',trans('Products'))
@section('content')
    <section class="shop-left">
        <div class="container">
            <div class="shop-offcanvas-container">
                <div class="shop-offcanvas-left">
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
                            @forelse($products as $key => $product)
                                <div class="col-lg-12">
                                    <div class="shop-list-single">
                                        <input type="hidden" class="product_id" value="{{ $product->id }}">
                                        <div class="shop-list-image">
                                            <a href="{{ route('productDetailsView', [ 'vendor' => optional($product->vendor)->username, 'slug' => $product->slug]) }}" class="productViewContent maxWidth"
                                               data-id="{{ $product->id }}"
                                               data-title="{{ $product->title }}"
                                               data-price="{{ $product->price }}"
                                               data-category="{{ optional($product->category)->name }}">
                                                @if(!empty($product->media->image))
                                                    @foreach($product->media->image as $item)
                                                        <img src="{{ getFile(optional($product->media)->image_driver, $item) }}" alt=""/>
                                                        @break
                                                    @endforeach
                                                @endif
                                            </a>
                                        </div>
                                        <div class="shop-list-content">
                                            <div class="ribon-container">
                                                <ul>
                                                    <li>
                                                        <div class="ribon ribon-red">
                                                            {{ number_format((($product->compare_price - $product->price) / $product->compare_price) * 100, 0) }}% @lang('OFF')
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <a class="cartsButton addToWishList"
                                                           data-product_id="{{ $product->id }}"
                                                           data-name="{{ $product->title }}"
                                                           data-price="{{ $product->price }}"
                                                           data-categoryname="{{ optional($product->category)->name }}" title="Add to Wishlist">
                                                            <i class="{{ in_array($product->id, $wishlistProductIds) ? 'fa-solid fa-heart text-danger' : 'fa-light fa-heart' }}"></i>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>

                                            <div class="shop-list-title">
                                                <h4>{{ Illuminate\Support\Str::limit($product->title, 50) }}</h4>
                                                <h5>
                                                    <span>{{ currencyPosition($product->compare_price) }}</span> {{ currencyPosition($product->price) }}
                                                </h5>
                                                <div class="filter-form color-filter">
                                                    <form>
                                                        @php
                                                            $allVariants = collect([]);
                                                            foreach ($product->variants_price as $item) {
                                                                $allVariants->push($item->variants);
                                                            }
                                                            $result = [];

                                                            foreach ($allVariants as $item) {
                                                                foreach ($item as $key => $value) {
                                                                    if (!isset($result[$key])) {
                                                                        $result[$key] = [];
                                                                    }
                                                                    if (!in_array($value, $result[$key])) {
                                                                        $result[$key][] = $value;
                                                                    }
                                                                }
                                                            }
                                                        @endphp
                                                        @foreach ($result as $variantType => $variantValues)
                                                            @foreach ($variantValues as $value)
                                                                @if($variantType == 'Color')
                                                                    <label class="custom-checkbox">
                                                                        <input class="checkbox" type="checkbox"/>
                                                                        <span class="checkmark" title="{{ $value }}" style="background:{{ $value }}"></span>
                                                                    </label>
                                                                @endif
                                                            @endforeach
                                                        @endforeach
                                                    </form>
                                                </div>
                                            </div>

                                            <div class="shop-list-tab">
                                                <nav>
                                                    <div class="nav nav-tabs" id="nav-tab-{{ $product->id }}" role="tablist">
                                                        <button class="nav-link active" id="nav-home-tab-{{ $product->id }}" data-bs-toggle="tab" data-bs-target="#nav-home-{{ $product->id }}" type="button" role="tab" aria-controls="nav-home-{{ $product->id }}" aria-selected="true">@lang('Description')</button>
                                                        <button class="nav-link" id="nav-profile-tab-{{ $product->id }}" data-bs-toggle="tab" data-bs-target="#nav-profile-{{ $product->id }}" type="button" role="tab" aria-controls="nav-profile-{{ $product->id }}" aria-selected="false">@lang('Variants')</button>
                                                        <button class="nav-link" id="nav-contact-tab-{{ $product->id }}" data-bs-toggle="tab" data-bs-target="#nav-contact-{{ $product->id }}" type="button" role="tab" aria-controls="nav-contact-{{ $product->id }}" aria-selected="false">@lang('Reviews')</button>
                                                    </div>
                                                </nav>

                                                <div class="tab-content" id="nav-tabContent-{{ $product->id }}">
                                                    <div class="tab-pane fade active show" id="nav-home-{{ $product->id }}" role="tabpanel" aria-labelledby="nav-home-tab-{{ $product->id }}">
                                                        <div class="description-content">
                                                            <p>{{ Illuminate\Support\Str::limit(strip_tags($product->description), 130) }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane fade" id="nav-profile-{{ $product->id }}" role="tabpanel" aria-labelledby="nav-profile-tab-{{ $product->id }}">
                                                        <div class="description-content">
                                                            <div class="details-chart">
                                                                @if (!empty($result) && count($result) > 0)
                                                                    @foreach ($result as $variantType => $variantValues)
                                                                        @if($variantType != 'Color')
                                                                            <h6>
                                                                                <strong>{{ $variantType }} :</strong>
                                                                                @foreach ($variantValues as $index => $value)
                                                                                    {{ ucfirst($value) }}{{ $index < count($variantValues) - 1 ? ',' : '' }}
                                                                                @endforeach
                                                                            </h6>
                                                                        @endif
                                                                    @endforeach
                                                                @else
                                                                    <h6>@lang('N/A')</h6>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane fade" id="nav-contact-{{ $product->id }}" role="tabpanel" aria-labelledby="nav-contact-tab-{{ $product->id }}">
                                                        <div class="description-content">
                                                            <div class="review">
                                                                <div class="review-inner">
                                                                    <div class="review-content">
                                                                        <p>
                                                                            <a href="{{ route('productDetailsView', [ 'vendor' => optional($product->vendor)->username, 'slug' => $product->slug]) }}" class="productViewContent maxWidth"
                                                                               data-id="{{ $product->id }}"
                                                                               data-title="{{ $product->title }}"
                                                                               data-price="{{ $product->price }}"
                                                                               data-category="{{ optional($product->category)->name }}">
                                                                                @lang('If you want to see reviews, go to details page')
                                                                            </a>
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="shop-list-cart">
                                                <a href="javascript:void(0)" class="btn-1 search-btn quickCart" data-product-id="{{ $product->id }}">
                                                    @lang('Add To Cart') <span style="top: 25px; left: -3.46875px;"></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="notFound text-center p-3">
                                    <img class="w-50" src="{{ asset($themeTrue . 'img/empty.svg') }}" />
                                    <h5 class="mb-0 h5 mt-3">@lang("There isn't found anything")</h5>
                                </div>
                            @endforelse
                        </div>
                        <div class="paigination">
                            @if(count($products) > 0)
                                <div class="load-more-btn">
                                    <a href="javascript:void(0);" class="btn-1" id="load-more" data-offset="0"> @lang('Load More') <i class="fa-solid fa-arrows-rotate"></i> <span></span></a>
                                </div>
                            @endif
                        </div>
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
                checkbox.addEventListener('change', submitFilterForm3);
            });
            document.querySelectorAll('input[name="my_range"]').forEach(function(radio) {
                radio.addEventListener('change', submitFilterForm3);
            });
            document.querySelector('input[name="search"]').addEventListener('input', submitFilterForm3);
            document.querySelector('select[name="sortBy"]').addEventListener('change', submitFilterForm3);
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
                submitFilterForm3()
            });

            $(document).on('click', '.remove-price-range', function() {
                var priceRangeValue = $(this).data('price-range');
                $('input[type="radio"].checkbox[value="' + priceRangeValue + '"]').prop('checked', false);
                updateSelectedFilters();
                submitFilterForm3()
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
                                let truncatedTitle = truncateString(product.title, 55);
                                let discountPercentage = Math.round((product.compare_price - product.price) / product.compare_price * 100);
                                let wishlistIcon = wishlistProductIds.includes(product.id) ? 'fa-solid fa-heart text-danger' : 'fa-light fa-heart';


                                let productHtml = `<div class="col-lg-12">
                                                    <div class="shop-list-single">
                                                    <input type="hidden" class="product_id" value="${product.id}">
                                                        <div class="shop-list-image">
                                                            <a href="${url}" class="productViewContent maxWidth"
                                                               data-id="${product.id}"
                                                               data-title="${product.title}"
                                                               data-price="${product.price}"
                                                               data-category="${product.category.name}">
                                                               ${imagesHtml}
                                                            </a>
                                                        </div>

                                                        <div class="shop-list-content">
                                                            <div class="ribon-container">
                                                                <ul>
                                                                    ${product.product_discount_going > 0 ? `<li>
                                                                    <div class="ribon ribon-red">${product.product_discount_going}% {{ __('OFF') }}</div>
                                                                </li>` : ''}
                                                                    <li>
                                                                        <a class="cartsButton addToWishList"
                                                                           data-product_id="${product.id}"
                                                                           data-name="${product.title}"
                                                                           data-price="${product.price}"
                                                                           data-categoryname="${product.category.name}"
                                                                           title="Add to Wishlist">
                                                                           <i class="${wishlistIcon}"></i>
                                                                        </a>
                                                                    </li>
                                                                </ul>
                                                            </div>

                                                            <div class="shop-list-title">
                                                                <h4>${truncatedTitle}</h4>
                                                                <h5>
                                                                    <span>${currencyPosition(product.compare_price)}</span>
                                                                    ${currencyPosition(product.price)}
                                                                </h5>
                                                                <div class="filter-form color-filter">
                                                                    <form>
                                                                        ${generateVariantHtml(product.variants_price)}
                                                                    </form>
                                                                </div>
                                                            </div>

                                                            <div class="shop-list-tab">
                                                                <nav>
                                                                    <div class="nav nav-tabs" id="nav-tab-${product.id}" role="tablist">
                                                                        <button class="nav-link active" id="nav-home-tab-${product.id}"
                                                                                data-bs-toggle="tab" data-bs-target="#nav-home-${product.id}"
                                                                                type="button" role="tab"
                                                                                aria-controls="nav-home-${product.id}" aria-selected="true">
                                                                            @lang('Description')
                                                                                </button>
                                                                                <button class="nav-link" id="nav-profile-tab-${product.id}"
                                                                                data-bs-toggle="tab" data-bs-target="#nav-profile-${product.id}"
                                                                                type="button" role="tab"
                                                                                aria-controls="nav-profile-${product.id}" aria-selected="false">
                                                                            @lang('Variants')
                                                                                </button>
                                                                                <button class="nav-link" id="nav-contact-tab-${product.id}"
                                                                                data-bs-toggle="tab" data-bs-target="#nav-contact-${product.id}"
                                                                                type="button" role="tab"
                                                                                aria-controls="nav-contact-${product.id}" aria-selected="false">
                                                                            @lang('Reviews')
                                                                                </button>
                                                                            </div>
                                                                        </nav>

                                                                        <div class="tab-content" id="nav-tabContent-${product.id}">
                                                                    <div class="tab-pane fade active show" id="nav-home-${product.id}"
                                                                         role="tabpanel" aria-labelledby="nav-home-tab-${product.id}">
                                                                        <div class="description-content">
                                                                            <p>${truncateString(product.description, 130)}
                                                                               <a href="${url}">See More</a>
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="tab-pane fade" id="nav-profile-${product.id}"
                                                                         role="tabpanel" aria-labelledby="nav-profile-tab-${product.id}">
                                                                        <div class="description-content">
                                                                            <div class="details-chart">
                                                                                ${generateVariantsDescription(product.variants_price)}
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="tab-pane fade" id="nav-contact-${product.id}"
                                                                         role="tabpanel" aria-labelledby="nav-contact-tab-${product.id}">
                                                                        <div class="description-content">
                                                                            <div class="review">
                                                                                <div class="review-inner">
                                                                                    <div class="review-content">
                                                                                        <p><a href="${url}">@lang('If you want to see reviews, go to details page')</a></p>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                            <div class="shop-list-cart">
                                                                <a href="javascript:void(0)" class="btn-1 search-btn quickCart"
                                                                   data-product-id="${product.id}">
                                                                    @lang('Add To Cart')
                                                                                </a>
                                                                            </div>
                                                                        </div>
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
        $(document).on('change', '.select_sorting', function () {
            submitFilterForm3()
        });



        function submitFilterForm3() {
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


        function generateVariantHtml(variants) {
            let allVariants = [];
            variants.forEach(item => {
                allVariants.push(item.variants);
            });

            let result = {};
            allVariants.forEach(item => {
                Object.entries(item).forEach(([key, value]) => {
                    if (!result[key]) result[key] = [];
                    if (!result[key].includes(value)) result[key].push(value);
                });
            });

            let html = '';
            Object.entries(result).forEach(([variantType, variantValues]) => {
                if (variantType == 'Color') {
                    variantValues.forEach(value => {
                        html += `
                            <label class="custom-checkbox">
                                <input class="checkbox" type="checkbox"/>
                                <span class="checkmark" title="${value}" style="background:${value}"></span>
                            </label>`;
                    });
                }
            });
            return html;
        }

    function generateVariantsDescription(variants) {
        let allVariants = [];
        variants.forEach(item => {
            allVariants.push(item.variants);
        });

        let result = {};
        allVariants.forEach(item => {
            Object.entries(item).forEach(([key, value]) => {
                if (!result[key]) result[key] = [];
                if (!result[key].includes(value)) result[key].push(value);
            });
        });

        let html = '';
        Object.entries(result).forEach(([variantType, variantValues]) => {
            if (variantType != 'Color') {
                html += `<h6><strong>${variantType}:</strong> `;
                variantValues.forEach((value, index) => {
                    html += `${capitalizeFirstLetter(value)}${index < variantValues.length - 1 ? ', ' : ''}`;
                });
                html += `</h6>`;
            }
        });

        function capitalizeFirstLetter(value) {
        if (!value) return value;
        return value.charAt(0).toUpperCase() + value.slice(1).toLowerCase();
    }
        return html;
    }


    </script>
@endpush

