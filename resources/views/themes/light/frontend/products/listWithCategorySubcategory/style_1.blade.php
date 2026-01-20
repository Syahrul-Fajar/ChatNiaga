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
                        <ul class="clear-btn-group appliedData">

                        </ul>

                        <!--Accordian Box-->
                        <div class="accordion" id="accordionPanelsStayOpenExample">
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
                                            <form action="{{ route('product.filter') }}" method="get" id="filterByRangeAndCategory">
                                                <input type="text" class="w-100" placeholder="@lang('Type here')..." name="search"
                                                       value="{{ request()->search }}"/>
                                                <button type="submit"><i class="fa-light fa-magnifying-glass bg-white"></i></button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <form action="{{ route('product.filter') }}" method="get" id="filterByRangeAndCategory">
                                <div class="accordion-item">
                                    <h5 class="accordion-header" id="panelsStayOpen-headingTwo">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseTwo"
                                                aria-expanded="true" aria-controls="panelsStayOpen-collapseTwo">
                                            @lang('Categories')
                                        </button>
                                    </h5>
                                    <div id="panelsStayOpen-collapseTwo" class="accordion-collapse collapse show">
                                        <div class="accordion-body">
                                            <div class="filter-form">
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
                                                                {{ $categoryId == $category->id ? 'checked' : '' }}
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
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseFour"
                                                aria-expanded="true" aria-controls="panelsStayOpen-collapseFour">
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
                                                @endphp
                                                @foreach ($ranges as $range => $label)
                                                    <label class="custom-checkbox">
                                                        <input type="radio" class="checkbox" name="my_range" value="{{ $range }}" {{ request()->my_range == $range ? 'checked' : '' }}>
                                                        <span class="checkmark"></span>
                                                        <span class="label-text">{{ $label }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="ribon ribon-light-green mt-2"><i class="fa fa-filter"></i> @lang('Filter')</button>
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
                                </div>
                                <div class="sorting">
                                    <select class="selectpicker nice-select select_sorting">
                                        <option selected="" disabled>@lang('Default Sorting')</option>
                                        <option value="latest" {{ isset($value) && $value == 'latest' ? 'selected' : '' }}>@lang('Latest')</option>
                                        <option value="low_to_high" {{ isset($value) && $value == 'low_to_high' ? 'selected' : '' }}>@lang('Low to High')</option>
                                        <option value="high_to_low" {{ isset($value) && $value == 'high_to_low' ? 'selected' : '' }}>@lang('High to Low')</option>
                                    </select>
                                </div>
                            </div>
                            <div class="filter-body-content">
                            </div>
                        </div>
                        <div class="row">
                            @forelse($products as $product)
                                <div class="col-lg-4 col-md-6">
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
                                                    <li><div class="ribon ribon-red">-{{ number_format((($product->compare_price - $product->price) / $product->compare_price) * 100, 0) }}%</div></li>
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
                                               data-category="{{ optional($product->category)->name }}">{!! \Illuminate\Support\Str::limit($product->title, 30) !!}</a>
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

                            <div class="paigination">
                                <ul>
                                    {{ $products->appends($_GET)->links($theme.'partials.pagination') }}
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


@endsection


@push('css-lib')
@endpush
@push('js-lib')
@endpush

@push('script')

    <script>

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
            });

            $(document).on('click', '.remove-price-range', function() {
                var priceRangeValue = $(this).data('price-range');
                $('input[type="radio"].checkbox[value="' + priceRangeValue + '"]').prop('checked', false);
                updateSelectedFilters();
            });
        });




        // Sorting Product
        $(".select_sorting").on('change', function () {
            var value = $(this).val()
            if (value) {
                var route = "{{route('product.sorting', '')}}" + "/" + value;
            }
            window.location.href = route;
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



    </script>
@endpush

