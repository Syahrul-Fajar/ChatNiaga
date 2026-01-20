
<section class="week-deals">
    <div class="container">
        <div class="common-title">
            <h3>@lang($week_deal_three['single']['title'])</h3>
        </div>
        <div class="row">
            @foreach($week_deals as $week_deal)
                <div class="col-lg-3 col-md-6">
                    <div class="new-arrival-single wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1000ms">
                        <div class="new-arrival-image-container">
                            <div class="new-arrival-image">
                                @foreach(optional($week_deal->media)->image as $item)
                                    <a href="{{ route('productDetailsView', ['vendor' => optional($week_deal->vendor)->username, 'slug' => $week_deal->slug]) }}" class="productViewContent"
                                       data-id="{{ $week_deal->id }}"
                                       data-title="{{ $week_deal->title }}"
                                       data-price="{{ $week_deal->price }}"
                                       data-category="{{ optional($week_deal->category)->name }}">
                                        <img class="maxWidth" src="{{ getFile($week_deal->media->image_driver, $item) }}" alt="" />
                                    </a>
                                    @break
                                @endforeach
                            </div>
                            <div class="new-arrival-icon-list">
                                <ul>
                                    <li>
                                        <a class="cartsButton addToWishList"
                                           data-product_id="{{ $week_deal->id }}"
                                           data-name="{{ $week_deal->title }}"
                                           data-price="{{ $week_deal->price }}"
                                           data-categoryname="{{ optional($week_deal->category)->name }}">
                                            <i class="fa-light fa-heart {{ in_array($week_deal->id, $wishlistProductIds) ? 'fa-light text-danger' : 'fa-light' }}"></i>
                                        </a>
                                    </li>

                                    <li>
                                        <a href="{{ route('productDetailsView', ['vendor' => optional($week_deal->vendor)->username, 'slug' => $week_deal->slug]) }}" class="lightbox-image productViewContent"
                                           data-id="{{ $week_deal->id }}"
                                           data-title="{{ $week_deal->title }}"
                                           data-price="{{ $week_deal->price }}"
                                           data-category="{{ optional($week_deal->category)->name }}">
                                            <i class="fa-light fa-eye"></i>
                                        </a>
                                    </li>

                                    <li>
                                        <a href="javascript:void(0)" class="search-btn quickCart" data-product-id="{{ $week_deal->id }}">
                                            <i class="fa-light fa-cart-shopping"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="new-arrival-content">
                            <a href="{{ route('productDetailsView', ['vendor' => optional($week_deal->vendor)->username, 'slug' => $week_deal->slug]) }}" class="productViewContent"
                               data-id="{{ $week_deal->id }}"
                               data-title="{{ $week_deal->title }}"
                               data-price="{{ $week_deal->price }}"
                               data-category="{{ optional($week_deal->category)->name }}">
                                @lang($week_deal->title_compact)
                                <i class="fa-sharp fa-regular fa-arrow-right"></i>
                            </a>
                            <p><span>{{ currencyPosition($week_deal->compare_price) }}</span> {{ currencyPosition($week_deal->price) }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
