<!-- latest_collection-section-start -->
<div class="tab-content-box-item tab-content-box-item-active" id="quote2">
    <div class="quote-tab-content-box-item">
        <div class="about-two-left-tab">
            <div class="row">
                @foreach($latest_collections as $latest_collection)
                    <div class="col-lg-3 col-md-6">
                        <div class="new-arrival-single wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1000ms">
                            <div class="new-arrival-image-container">
                                <div class="new-arrival-image">
                                    @foreach(optional($latest_collection->media)->image as $item)
                                        <a href="{{ route('productDetailsView', ['vendor' => optional($latest_collection->vendor)->username, 'slug' => $latest_collection->slug]) }}" class="productViewContent"
                                           data-id="{{ $latest_collection->id }}"
                                           data-title="{{ $latest_collection->title }}"
                                           data-price="{{ $latest_collection->price }}"
                                           data-category="{{ optional($latest_collection->category)->name }}">
                                            <img class="maxWidth" src="{{ getFile($latest_collection->media->image_driver, $item) }}" alt="" />
                                        </a>
                                        @break
                                    @endforeach
                                </div>
                                <div class="ribon-container">
                                    <ul>

                                        @if(0 < $latest_collection->product_discount_going)
<li><div class="ribon ribon-red"> {{$latest_collection->product_discount_going}}% @lang("OFF")</div></li>
@endif

                                    </ul>
                                </div>
                                <div class="new-arrival-icon-list">
                                    <ul>
                                        <li>
                                            <a class="cartsButton addToWishList"
                                               data-product_id="{{ $latest_collection->id }}"
                                               data-name="{{ $latest_collection->title }}"
                                               data-price="{{ $latest_collection->price }}"
                                               data-categoryname="{{ optional($latest_collection->category)->name }}">
                                                <i class="fa-light fa-heart {{ in_array($latest_collection->id, $wishlistProductIds) ? 'fa-light text-danger' : 'fa-light' }}"></i>
                                            </a>
                                        </li>

                                        <li>
                                            <a href="{{ route('productDetailsView', ['vendor' => optional($latest_collection->vendor)->username, 'slug' => $latest_collection->slug]) }}" class="lightbox-image productViewContent"
                                               data-id="{{ $latest_collection->id }}"
                                               data-title="{{ $latest_collection->title }}"
                                               data-price="{{ $latest_collection->price }}"
                                               data-category="{{ optional($latest_collection->category)->name }}">
                                                <i class="fa-light fa-eye"></i>
                                            </a>
                                        </li>

                                        <li>
                                            <a href="javascript:void(0)" class="search-btn quickCart" data-product-id="{{ $latest_collection->id }}">
                                                <i class="fa-light fa-cart-shopping"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="new-arrival-content">
                                <a href="{{ route('productDetailsView', ['vendor' => optional($latest_collection->vendor)->username, 'slug' => $latest_collection->slug]) }}" class="productViewContent"
                                   data-id="{{ $latest_collection->id }}"
                                   data-title="{{ $latest_collection->title }}"
                                   data-price="{{ $latest_collection->price }}"
                                   data-category="{{ optional($latest_collection->category)->name }}">
                                    @lang($latest_collection->title_compact)
                                    <i class="fa-sharp fa-regular fa-arrow-right"></i>
                                </a>
                                <p><span>{{ currencyPosition($latest_collection->compare_price) }}</span> {{ currencyPosition($latest_collection->price) }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
<!-- collection-section-end -->
