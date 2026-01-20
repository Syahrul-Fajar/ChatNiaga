@extends($theme . 'layouts.app')
@section('title',trans('Products'))
@section('content')
    <section class="shop-top">
        <div class="container">
            <div class="shop-top-container">
                <div class="sorting-container">
                    <form action="{{ route('product.filter') }}" method="get" id="filterByRangeAndCategory">
                        <div class="sorting-buttton">
                            <div class="top-filter-title">
                                <h4>@lang('Filters') <i class="fa-regular fa-sliders"></i></h4>
                            </div>

                            <div class="categories">
                                <select class="selectpicker nice-select" name="category[]" id="category-select">
                                    @forelse($categories as $key => $category)
                                        @if($category->product_count > 0)
                                            <option value="{{ $category->id }}" {{ $categoryId == $category->id ? 'selected' : '' }}>{{ $category->name }} <span>{{ '('.$category->product_count.')' }}</span></option>
                                        @endif
                                    @empty
                                    @endforelse
                                </select>
                            </div>

                            <div class="categories">
                                <select class="selectpicker nice-select" name="my_range" id="range-select">
                                    <option value="100-2000" {{ request()->my_range == '100-2000'  ? 'selected' : '' }}>{{ currencyPosition(100) . ' - ' . currencyPosition(2000) }}</option>
                                    <option value="2001-4000" {{ request()->my_range == '2001-4000'  ? 'selected' : '' }}>{{ currencyPosition(2001) . ' - ' . currencyPosition(4000) }}</option>
                                    <option value="4001-10000" {{ request()->my_range == '4001-10000'  ? 'selected' : '' }}>{{ currencyPosition(4001) . ' - ' . currencyPosition(10000) }}</option>
                                    <option value="10001-20000" {{ request()->my_range == '10001-20000'  ? 'selected' : '' }}>{{ currencyPosition(10001) . ' - ' . currencyPosition(20000) }}</option>
                                    <option value="20001-30000" {{ request()->my_range == '20001-30000'  ? 'selected' : '' }}>{{ currencyPosition(20001) . ' - ' . currencyPosition(30000) }}</option>
                                    <option value="30001-50000" {{ request()->my_range == '30001-50000'  ? 'selected' : '' }}>{{ currencyPosition(30001) . ' - ' . currencyPosition(50000) }}</option>
                                </select>
                            </div>

                            <div class="categories">
                                <button type="submit" class="btn btn-sm btn-success p-2"><i class="fa fa-filter"></i> @lang('Filter')</button>
                            </div>
                        </div>
                    </form>
                    <div class="sorting">
                        <select class="selectpicker nice-select select_sorting">
                            <option selected="" disabled>@lang('Default Sorting')</option>
                            <option value="latest" {{ isset($value) && $value == 'latest' ? 'selected' : '' }}>@lang('Latest')</option>
                            <option value="low_to_high" {{ isset($value) && $value == 'low_to_high' ? 'selected' : '' }}>@lang('Low to High')</option>
                            <option value="high_to_low" {{ isset($value) && $value == 'high_to_low' ? 'selected' : '' }}>@lang('High to Low')</option>
                        </select>
                    </div>
                </div>
                <div class="applied-filter">
                    <h6>@lang('Apply Filter')</h6>
                    <ul class="clear-btn-group appliedData">

                    </ul>
                </div>
                <div class="row">
                    @forelse($products as $product)
                        <div class="col-lg-3 col-md-6">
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
                            <h5 class="mb-0 h5 mt-3">@lang('There isn\t found anything')</h5>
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

