@extends($theme . 'layouts.app')
@section('title',trans('Products'))
@section('content')

    <!-- product-start -->
    <section class="shop-left">
        <div class="container">
            <div class="shop-offcanvas-container">
                <div class="shop-offcanvas-left">
                    <div class="shop-left-aside">
                        <!--Accordian Box-->
                        <div class="accordion" id="accordionPanelsStayOpenExample">
                            <div class="accordion-item">
                                <h5 class="accordion-header" id="panelsStayOpen-headingOne">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseSearch" aria-expanded="true"
                                            aria-controls="panelsStayOpen-collapseOne">
                                        @lang('Search')
                                    </button>
                                </h5>
                                <div id="panelsStayOpen-collapseSearch" class="accordion-collapse collapse show">
                                    <div class="accordion-body">
                                        <div class="filter-form productSearch">
                                            <form action="{{ route('product.filter') }}" method="get" id="filterByRangeAndCategory">
                                                <input type="text" class="w-100" placeholder="@lang('Type here')" name="search"
                                                       value="{{ request()->search }}"/>
                                                <button type="submit"><i class="fa-light fa-magnifying-glass bg-white"></i></button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <form action="{{ route('product.filter') }}" method="get" id="filterByRangeAndCategory">
                                <div class="accordion-item">
                                    <h5 class="accordion-header" id="panelsStayOpen-headingOne">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseOne"
                                                aria-expanded="true" aria-controls="panelsStayOpen-collapseOne">
                                            @lang('Product Categories')
                                        </button>
                                    </h5>
                                    <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse show">
                                        <div class="accordion-body">
                                            <div class="filter-form">
                                                @forelse($categories as $key => $category)
                                                    <label class="custom-checkbox">
                                                        <input
                                                            type="checkbox"
                                                            class="checkbox"
                                                            name="category[]"
                                                            value="{{ $category->id }}"
                                                            id="{{ $key }}"
                                                            @if(request()->category)
                                                                @foreach(request()->category as $data)
                                                                    @if($data == $category->id)
                                                                        checked
                                                            @endif
                                                            @endforeach
                                                            @endif
                                                        />
                                                        <span class="checkmark"></span>
                                                        <span class="label-text">{{ $category->name }}</span>
                                                    </label>
                                                @empty
                                                    <p>@lang('No categories available.')</p>
                                                @endforelse

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h5 class="accordion-header" id="panelsStayOpen-headingFour">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseFour" aria-expanded="true"
                                                aria-controls="panelsStayOpen-collapseFour">
                                            @lang('Price')
                                        </button>
                                    </h5>
                                    <div id="panelsStayOpen-collapseFour" class="accordion-collapse collapse show">
                                        <div class="accordion-body mx-4">
                                            <div class="filter-form">
                                                <input type="text" class="js-range-slider" name="my_range" id="my_range" value=""
                                                       data-type="double" data-min="{{ $min }}" data-max="{{ $max + 500 }}"
                                                       data-from="{{ $min }}" data-to="{{ $max }}" data-grid="false"/>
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
                            <div class="sorting-container d-flex justify-content-end mb-2">
                                <div class="sorting d-flex align-items-center">
                                    <h6>@lang('short by : ')</h6>
                                    <select class="selectpicker nice-select select_sorting" aria-label="Default select example">
                                        <option selected="" disabled>@lang('Default Sorting')</option>
                                        <option value="latest" {{ isset($value) && $value == 'latest' ? 'selected' : '' }}>@lang('Latest')</option>
                                        <option value="low_to_high" {{ isset($value) && $value == 'low_to_high' ? 'selected' : '' }}>@lang('Low to High')</option>
                                        <option value="high_to_low" {{ isset($value) && $value == 'high_to_low' ? 'selected' : '' }}>@lang('High to Low')</option>
                                    </select>
                                </div>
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
                                                            <i class="fa-light fa-heart {{ in_array($product->id, $wishlistProductIds) ? 'fa-light text-danger' : 'fa-light' }}"></i>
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
    <!-- product-end -->


@endsection


@push('css-lib')
        <link rel="stylesheet" href="{{ asset($themeTrue . 'css/range-slider.css') }}" />
@endpush
@push('js-lib')
    <script src="{{ asset($themeTrue . 'js/range-slider.min.js') }}"></script>
@endpush

@push('script')

    <script>

        $(document).ready(function () {
            // RANGE SLIDER
            $(".js-range-slider").ionRangeSlider({
                type: "double",
                min: {{ $min }},
                max: {{ $max }},
                from: {{request('minPrice') ?? $min}},
                to: {{request('maxPrice') ?? $max}},
                grid: true,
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

