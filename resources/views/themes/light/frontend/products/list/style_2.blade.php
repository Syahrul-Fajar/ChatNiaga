@extends($theme . 'layouts.app')
@section('title',trans('Products'))
@section('content')
    <section class="shop-top">
        <div class="container">
            <div class="shop-top-container">
                <div class="sorting-container">
                    <form action="{{ route('products') }}" method="get">
                        <div class="sorting-buttton">
                            <div class="top-filter-title">
                                <h4>@lang('Filters') <i class="fa-regular fa-sliders"></i></h4>
                            </div>
                            <div class="categories">
                                @php
                                    $selectedCategories = request()->category ? explode(',', request()->category) : [];
                                    $selectedPriceRange = request()->price_range;
                                @endphp
                                <select class="selectpicker nice-select" name="category[]" id="category-select">
                                    @forelse($categories as $key => $category)
                                        @if($category->product_count > 0)
                                            <option value="{{ $category->slug }}" {{ in_array($category->slug, $selectedCategories) ? 'selected' : '' }}>{{ $category->name }} {{ '('.$category->product_count.')' }}</option>
                                        @endif
                                    @empty
                                    @endforelse
                                </select>
                            </div>

                            <div class="categories">
                                <select class="selectpicker nice-select" name="my_range" id="range-select">
                                    <option value="100-2000" {{ $selectedPriceRange == '100-2000'  ? 'selected' : '' }}>{{ currencyPosition(100) . ' - ' . currencyPosition(2000) }}</option>
                                    <option value="2001-4000" {{ $selectedPriceRange == '2001-4000'  ? 'selected' : '' }}>{{ currencyPosition(2001) . ' - ' . currencyPosition(4000) }}</option>
                                    <option value="4001-10000" {{ $selectedPriceRange == '4001-10000'  ? 'selected' : '' }}>{{ currencyPosition(4001) . ' - ' . currencyPosition(10000) }}</option>
                                    <option value="10001-20000" {{ $selectedPriceRange == '10001-20000'  ? 'selected' : '' }}>{{ currencyPosition(10001) . ' - ' . currencyPosition(20000) }}</option>
                                    <option value="20001-30000" {{ $selectedPriceRange == '20001-30000'  ? 'selected' : '' }}>{{ currencyPosition(20001) . ' - ' . currencyPosition(30000) }}</option>
                                    <option value="30001-50000" {{ $selectedPriceRange == '30001-50000'  ? 'selected' : '' }}>{{ currencyPosition(30001) . ' - ' . currencyPosition(50000) }}</option>
                                </select>
                            </div>
                            @if(isset($sellerProductCount))
                                <span>{{ $sellerProductCount }} @lang(' items found of ') <b>{{ $sellerName }}</b></span>
                            @endif
                            <div class="categories">
                            </div>
                        </div>
                    </form>
                    <div class="sorting">
                        <select class="selectpicker nice-select select_sorting" name="sortBy">
                            <option selected value="">@lang('Default Sorting')</option>
                            <option value="latest" {{ request()->input('sortBy') == 'latest' ? 'selected' : '' }}>@lang('Latest')</option>
                            <option value="low_to_high" {{ request()->input('sortBy') == 'low_to_high' ? 'selected' : '' }}>@lang('Low to High')</option>
                            <option value="high_to_low" {{ request()->input('sortBy') == 'high_to_low' ? 'selected' : '' }}>@lang('High to Low')</option>
                        </select>
                    </div>
                </div>

                <div class="applied-filter">
                    <h6>@lang('Apply Filter')</h6>
                    <ul class="clear-btn-group appliedData">

                    </ul>
                </div>
                <div class="row" id="product-list">
                    @forelse($products as $product)
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <div class="new-arrival-single wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1000ms">
                                <div class="new-arrival-image-container">
                                    <div class="new-arrival-image">
                                        <a href="{{ route('productDetailsView', ['vendor' => optional($product->vendor)->username, 'slug' => $product->slug]) }}" class="productViewContent"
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
                                                <a href="{{ route('productDetailsView', ['vendor' => optional($product->vendor)->username, 'slug' => $product->slug]) }}" class="lightbox-image productViewContent"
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
                            <h5 class="mb-0 h5 mt-3">@lang('There isn\'t found anything.')</h5>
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
    </section>

@endsection



@push('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('select[name="category[]"]').addEventListener('change', submitFilterForm2);
            document.querySelector('select[name="my_range"]').addEventListener('change', submitFilterForm2);
            document.querySelector('select[name="sortBy"]').addEventListener('change', submitFilterForm2);
        });

        $(document).ready(function() {
            function updateSelectedFilters() {
                var $list = $('.clear-btn-group.appliedData');
                $list.empty();

                var $selectedCategory = $('#category-select option:selected');
                if ($selectedCategory.length) {
                    var categoryName = $selectedCategory.text();
                    var categoryId = $selectedCategory.val();

                    var listItem = `<li>
                                        <a href="javascript:void(0)" class="remove-filter" data-filter-type="category" data-filter-value="${categoryId}">
                                            <span>${categoryName}</span>
                                            <i class="fa-regular fa-xmark clear-icon"></i>
                                        </a>
                                    </li>`;
                    $list.append(listItem);
                }

                // Get the selected price range
                var $selectedRange = $('#range-select option:selected');
                if ($selectedRange.length) {
                    var rangeLabel = $selectedRange.text();
                    var rangeValue = $selectedRange.val();

                    var listItem = `<li>
                                        <a href="javascript:void(0)" class="remove-filter" data-filter-type="range" data-filter-value="${rangeValue}">
                                            <span>${rangeLabel}</span>
                                            <i class="fa-regular fa-xmark clear-icon"></i>
                                        </a>
                                    </li>`;
                    $list.append(listItem);
                }
            }
            updateSelectedFilters();

            $('#category-select, #range-select').on('change', function() {
                updateSelectedFilters();
                submitFilterForm2()
            });

            $(document).on('click', '.remove-filter', function() {
                var filterType = $(this).data('filter-type');
                var filterValue = $(this).data('filter-value');

                if (filterType === 'category') {
                    $('#category-select option[value="' + filterValue + '"]').prop('selected', false);
                    $('#category-select').niceSelect('update');
                } else if (filterType === 'range') {
                    $('#range-select option[value="' + filterValue + '"]').prop('selected', false);
                    $('#range-select').niceSelect('update');
                }
                $('#category-select, #range-select').trigger('change');
                submitFilterForm2()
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
                    category: urlParams.get('category') || '',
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

                                let productHtml = `<div class="col-lg-3 col-md-6">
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
                            button.data('offset', offset + 4);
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


        // Sorting Product
        $(document).on('change', '.select_sorting', function () {
            submitFilterForm2()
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


        function submitFilterForm2() {
            let queryString = '';

            let categories = Array.from(document.querySelectorAll('select[name="category[]"] option:checked')).map(option => option.value);
            if (categories.length > 0) {
                queryString += 'category=' + categories.join(',') + '&';
            }

            let range = document.querySelector('select[name="my_range"]').value;
            if (range) {
                queryString += 'price_range=' + range + '&';
            }

            let sortBy = document.querySelector('select[name="sortBy"]').value;
            if (sortBy) {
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

