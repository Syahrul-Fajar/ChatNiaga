
<section class="trending-product">
    <div class="container">
        <div class="common-title">
            <h3>{{ $trending_product_two['single']['heading'] }}</h3>
        </div>
        <div class="row">
            <div class="col-lg-6">
                <div class="trending-product-left-container wow fadeInLeft" data-wow-delay="200ms" data-wow-duration="1000ms">
                    <div class="trending-product-content">
                        <h2>{{ $trending_product_two['single']['title'] }}</h2>
                        <h6>{{ $trending_product_two['single']['sub_title'] }}</h6>
                        <a href="{{ $trending_product_two['single']['button_route'] }}" class="btn-1">{{ $trending_product_two['single']['button'] }}<span></span></a>
                    </div>
                    <div class="trending-product-image">
                        <img src="{{ getFile($trending_product_two['single']['media']->image->driver, $trending_product_two['single']['media']->image->path) }}" alt="image">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="row">
                    @foreach($trending_products as $trending_product)
                    <div class="col-lg-6 col-md-6">
                        <div class="new-arrival-single wow fadeInUp" data-wow-delay="300ms" data-wow-duration="1000ms">
                            <div class="new-arrival-image-container">
                                <div class="new-arrival-image">
                                    @foreach(optional($trending_product->media)->image as $item)
                                        <a href="{{ route('productDetailsView', ['vendor' => optional($trending_product->vendor)->username, 'slug' => $trending_product->slug]) }}" class="productViewContent"
                                           data-id="{{ $trending_product->id }}"
                                           data-title="{{ $trending_product->title }}"
                                           data-price="{{ $trending_product->price }}"
                                           data-category="{{ optional($trending_product->category)->name }}">
                                            <img class="maxWidth" src="{{ getFile($trending_product->media->image_driver, $item) }}" alt="" />
                                        </a>
                                        @break
                                    @endforeach
                                </div>
                                <div class="ribon-container">
                                    <ul>
                                        <li><div class="ribon ribon-pest">{{ number_format((($trending_product->compare_price - $trending_product->price) / $trending_product->compare_price) * 100, 0) }}% off</div></li>
                                    </ul>
                                </div>
                                <div class="new-arrival-icon-list">
                                    <ul>
                                        <li>
                                            <a class="cartsButton addToWishList"
                                               data-product_id="{{ $trending_product->id }}"
                                               data-name="{{ $trending_product->title }}"
                                               data-price="{{ $trending_product->price }}"
                                               data-categoryname="{{ optional($trending_product->category)->name }}">
                                                <i class="fa-light fa-heart {{ in_array($trending_product->id, $wishlistProductIds) ? 'fa-light text-danger' : 'fa-light' }}"></i>
                                            </a>
                                        </li>

                                        <li>
                                            <a href="{{ route('productDetailsView', ['vendor' => optional($trending_product->vendor)->username, 'slug' => $trending_product->slug]) }}" class="lightbox-image productViewContent"
                                               data-id="{{ $trending_product->id }}"
                                               data-title="{{ $trending_product->title }}"
                                               data-price="{{ $trending_product->price }}"
                                               data-category="{{ optional($trending_product->category)->name }}">
                                                <i class="fa-light fa-eye"></i>
                                            </a>
                                        </li>

                                        <li>
                                            <a href="javascript:void(0)" class="search-btn quickCart" data-product-id="{{ $trending_product->id }}">
                                                <i class="fa-light fa-cart-shopping"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="new-arrival-content">
                                <a href="{{ route('productDetailsView', ['vendor' => optional($trending_product->vendor)->username, 'slug' => $trending_product->slug]) }}" class="productViewContent"
                                   data-id="{{ $trending_product->id }}"
                                   data-title="{{ $trending_product->title }}"
                                   data-price="{{ $trending_product->price }}"
                                   data-category="{{ optional($trending_product->category)->name }}">
                                    @lang($trending_product->title_compact)
                                    <i class="fa-sharp fa-regular fa-arrow-right"></i>
                                </a>
                                <p><span>{{ currencyPosition($trending_product->compare_price) }}</span> {{ currencyPosition($trending_product->price) }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>


<script src="{{ asset($themeTrue . 'js/jquery.min.js') }}"></script>
<script>
    $(document).on('click', '.productViewContent', function (){
        console.log('cick')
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
