<div class="tab-content-box-item" id="quote1">
    <div class="quote-tab-content-box-item">
        <div class="about-two-left-tab">
            <div class="row">
                @foreach($feature_products as $feature_product)
                    <div class="col-lg-3 col-md-6">
                        <div class="new-arrival-single wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1000ms">
                            <div class="new-arrival-image-container">
                                <div class="new-arrival-image">
                                    @foreach(optional($feature_product->media)->image as $item)
                                        <a href="{{ route('productDetailsView', ['vendor' => optional($feature_product->vendor)->username, 'slug' => $feature_product->slug]) }}" class="productViewContent"
                                           data-id="{{ $feature_product->id }}"
                                           data-title="{{ $feature_product->title }}"
                                           data-price="{{ $feature_product->price }}"
                                           data-category="{{ optional($feature_product->category)->name }}">
                                            <img class="maxWidth" src="{{ getFile($feature_product->media->image_driver, $item) }}" alt="" />
                                        </a>
                                        @break
                                    @endforeach
                                </div>
                                <div class="ribon-container">
                                    <ul>

                                        @if(0 < $feature_product->product_discount_going)
<li><div class="ribon ribon-red"> {{$feature_product->product_discount_going}}% @lang("OFF")</div></li>
@endif
                                    </ul>
                                </div>
                                <div class="new-arrival-icon-list">
                                    <ul>
                                        <li>
                                            <a class="cartsButton addToWishList"
                                               data-product_id="{{ $feature_product->id }}"
                                               data-name="{{ $feature_product->title }}"
                                               data-price="{{ $feature_product->price }}"
                                               data-categoryname="{{ optional($feature_product->category)->name }}">
                                                <i class="fa-light fa-heart {{ in_array($feature_product->id, $wishlistProductIds) ? 'fa-light text-danger' : 'fa-light' }}"></i>
                                            </a>
                                        </li>

                                        <li>
                                            <a href="{{ route('productDetailsView', ['vendor' => optional($feature_product->vendor)->username, 'slug' => $feature_product->slug]) }}" class="lightbox-image productViewContent"
                                               data-id="{{ $feature_product->id }}"
                                               data-title="{{ $feature_product->title }}"
                                               data-price="{{ $feature_product->price }}"
                                               data-category="{{ optional($feature_product->category)->name }}">
                                                <i class="fa-light fa-eye"></i>
                                            </a>
                                        </li>

                                        <li>
                                            <a href="javascript:void(0)" class="search-btn quickCart" data-product-id="{{ $feature_product->id }}">
                                                <i class="fa-light fa-cart-shopping"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="new-arrival-content">
                                <a href="{{ route('productDetailsView', ['vendor' => optional($feature_product->vendor)->username, 'slug' => $feature_product->slug]) }}" class="productViewContent"
                                   data-id="{{ $feature_product->id }}"
                                   data-title="{{ $feature_product->title }}"
                                   data-price="{{ $feature_product->price }}"
                                   data-category="{{ optional($feature_product->category)->name }}">
                                    @lang($feature_product->title_compact)
                                    <i class="fa-sharp fa-regular fa-arrow-right"></i>
                                </a>
                                <p><span>{{ currencyPosition($feature_product->compare_price) }}</span> {{ currencyPosition($feature_product->price) }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
