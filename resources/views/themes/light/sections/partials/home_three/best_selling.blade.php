<div class="tab-content-box-item" id="quote3">
    <div class="quote-tab-content-box-item">
        <div class="about-two-left-tab">
            <div class="row">
                @foreach($best_sellings as $best_selling)
                    <div class="col-lg-3 col-md-6">
                        <div class="new-arrival-single wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1000ms">
                            <div class="new-arrival-image-container">
                                <div class="new-arrival-image">
                                    @foreach(optional($best_selling->media)->image as $item)
                                        <a href="{{ route('productDetailsView', ['vendor' => optional($best_selling->vendor)->username, 'slug' => $best_selling->slug]) }}" class="productViewContent"
                                           data-id="{{ $best_selling->id }}"
                                           data-title="{{ $best_selling->title }}"
                                           data-price="{{ $best_selling->price }}"
                                           data-category="{{ optional($best_selling->category)->name }}">
                                            <img class="maxWidth" src="{{ getFile($best_selling->media->image_driver, $item) }}" alt="" />
                                        </a>
                                        @break
                                    @endforeach
                                </div>
                                <div class="ribon-container">
                                    <ul>

                                        @if(0 < $best_selling->product_discount_going)
<li><div class="ribon ribon-red"> {{$best_selling->product_discount_going}}% @lang("OFF")</div></li>
@endif
                                    </ul>
                                </div>
                                <div class="new-arrival-icon-list">
                                    <ul>
                                        <li>
                                            <a class="cartsButton addToWishList"
                                               data-product_id="{{ $best_selling->id }}"
                                               data-name="{{ $best_selling->title }}"
                                               data-price="{{ $best_selling->price }}"
                                               data-categoryname="{{ optional($best_selling->category)->name }}">
                                                <i class="fa-light fa-heart {{ in_array($best_selling->id, $wishlistProductIds) ? 'fa-light text-danger' : 'fa-light' }}"></i>
                                            </a>
                                        </li>

                                        <li>
                                            <a href="{{ route('productDetailsView', ['vendor' => optional($best_selling->vendor)->username, 'slug' => $best_selling->slug]) }}" class="lightbox-image productViewContent"
                                               data-id="{{ $best_selling->id }}"
                                               data-title="{{ $best_selling->title }}"
                                               data-price="{{ $best_selling->price }}"
                                               data-category="{{ optional($best_selling->category)->name }}">
                                                <i class="fa-light fa-eye"></i>
                                            </a>
                                        </li>

                                        <li>
                                            <a href="javascript:void(0)" class="search-btn quickCart" data-product-id="{{ $best_selling->id }}"> <i
                                                    class="fa-light fa-cart-shopping"></i></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="new-arrival-content">
                                <a href="{{ route('productDetailsView', ['vendor' => optional($best_selling->vendor)->username, 'slug' => $best_selling->slug]) }}" class="productViewContent"
                                   data-id="{{ $best_selling->id }}"
                                   data-title="{{ $best_selling->title }}"
                                   data-price="{{ $best_selling->price }}"
                                   data-category="{{ optional($best_selling->category)->name }}">
                                    @lang($best_selling->title_compact)
                                    <i class="fa-sharp fa-regular fa-arrow-right"></i>
                                </a>
                                <p><span>{{ currencyPosition($best_selling->compare_price) }}</span> {{ currencyPosition($best_selling->price) }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

