
<section class="new-arrival">
    <div class="container">
        <div class="common-title">
            <h3>@lang('Related Products')</h3>
        </div>
        <div class="row">
            @foreach($relatedProducts as $relatedProduct)
                <div class="col-lg-3 col-md-6">
                <div class="new-arrival-single wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1000ms">
                    <div class="new-arrival-image-container">
                        <div class="new-arrival-image">
                            <a href="{{ route('productDetailsView', ['vendor' => optional($relatedProduct->vendor)->username , 'slug' => $relatedProduct->slug]) }}" class="relatedProductViewContent"
                               data-id="{{ $relatedProduct->id }}"
                               data-title="{{ $relatedProduct->title }}"
                               data-price="{{ $relatedProduct->price }}"
                               data-category="{{ optional($relatedProduct->category)->name }}">
                                @foreach($relatedProduct->media->image as $item)
                                    <img class="maxWidth" src="{{ getFile(optional($relatedProduct->media)->image_driver, $item) }}" alt=""/>
                                    @break
                                @endforeach
                            </a>
                        </div>
                        <div class="ribon-container">
                            <ul>
                                <li><div class="ribon ribon-red">-{{ number_format((($relatedProduct->compare_price - $relatedProduct->price) / $relatedProduct->compare_price) * 100, 0) }}%</div></li>
                            </ul>
                        </div>
                        <div class="new-arrival-icon-list">
                            <ul>
                                <li>
                                    <a class="cartsButton addToWishList"
                                       data-product_id="{{ $relatedProduct->id }}"
                                       data-name="{{ $relatedProduct->title }}"
                                       data-price="{{ $relatedProduct->price }}"
                                       data-categoryname="{{ optional($relatedProduct->category)->name }}">
                                        <i class="fa-light fa-heart {{ in_array($relatedProduct->id, $wishlistProductIds) ? 'fa-light text-danger' : 'fa-light' }}"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('productDetailsView', ['vendor' => optional($relatedProduct->vendor)->username , 'slug' => $relatedProduct->slug]) }}" class="lightbox-image relatedProductViewContent"
                                       data-id="{{ $relatedProduct->id }}"
                                       data-title="{{ $relatedProduct->title }}"
                                       data-price="{{ $relatedProduct->price }}"
                                       data-category="{{ optional($relatedProduct->category)->name }}"><i class="fa-light fa-eye"></i></a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);"><i class="fa-light fa-arrows-rotate"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="new-arrival-content">
                        <a href="{{ route('productDetailsView', ['vendor' => optional($relatedProduct->vendor)->username , 'slug' => $relatedProduct->slug]) }}" class="relatedProductViewContent"
                           data-id="{{ $relatedProduct->id }}"
                           data-title="{{ $relatedProduct->title }}"
                           data-price="{{ $relatedProduct->price }}"
                           data-category="{{ optional($relatedProduct->category)->name }}">{{ Illuminate\Support\Str::limit($relatedProduct->title, 30) }}</a>
                        <p><span>{{ currencyPosition($relatedProduct->compare_price) }}</span> {{ currencyPosition($relatedProduct->price) }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<script src="{{ asset($themeTrue . 'js/jquery.min.js') }}"></script>
<script>
    $(document).on('click', '.relatedProductViewContent', function (){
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
