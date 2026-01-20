@extends($theme . 'layouts.app')
@section('title',trans('Product Details'))
@section('content')
    <!-- product details -->
    <section class="product-details">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="product-details-left-container">
                        <div class="swiper projectSwiper2">
                            <div class="swiper-wrapper">
                                @foreach($product->media->image as $item)
                                    <div class="swiper-slide">
                                        <div class="image-container">
                                            <img src="{{ getFile(optional($product->media)->image_driver, $item) }}" class="zoom-image" alt="image">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="swiper projectSwiper" style="overflow-x: auto">
                            <div class="swiper-wrapper slideImages">
                                @foreach($product->media->image as $item)
                                    <div class="swiper-slide">
                                        <img src="{{ getFile(optional($product->media)->image_driver, $item) }}" alt="image">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="product-details-right-container">
                        <div class="product-details-right-content">
                            <div class="product-details-right-title">
                                <h4>@lang($product->title)</h4>
                                <h5><span class="productVariantComparePrice">{{ currencyPosition($product->compare_price) }}</span>
                                    <span class="productVariantPrice">{{ currencyPosition($product->price) }}</span></h5>
                                <h6 class="mb-2"><span class="productVariantQty"></span></h6>
                                <div class="product-details-right-rating">
                                    <div class="rivew-icon avgReview">
                                        <span class="avarageRatingStar">

                                        </span>
                                        <span class="totalReviws"></span>
                                    </div>
                                </div>
                            </div>

                            <div class="shop-list-tab">
                                <div class="quote-tab">
                                    <div class="quote-tab__button">
                                        <ul class="tabs-button-box">
                                            <li data-tab="#quote1" class="tab-btn-item active-btn-item">
                                                <div class="quote-tab__button-inner">
                                                    <h6>@lang('Description')</h6>
                                                </div>
                                            </li>
                                            <li data-tab="#quote2" class="tab-btn-item">
                                                <div class="quote-tab__button-inner">
                                                    <h6>@lang('Variants')</h6>
                                                </div>
                                            </li>
                                            @if($isPurchased == 1)
                                                <li data-tab="#quote3" class="tab-btn-item">
                                                    <div class="quote-tab__button-inner">
                                                        <h6>@lang('Add Review')</h6>
                                                    </div>
                                                </li>
                                            @endif
                                            <li data-tab="#quote4" class="tab-btn-item">
                                                <div class="quote-tab__button-inner">
                                                    <h6>@lang('Reviews')</h6>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>

                                    <div class="tabs-content-box">
                                        <div class="tab-content-box-item tab-content-box-item-active" id="quote1">
                                            <div class="quote-tab-content-box-item">
                                                <div class="description-content descriptionText">
                                                    <p class="mb_10">{!! $product->description !!}</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="tab-content-box-item" id="quote2">
                                            <div class="quote-tab-content-box-item">
                                                <div class="description-content">
                                                    <div class="size-chart">
                                                        <table>
                                                            @foreach ($allVariants as $variantType => $variantValues)
                                                                <tr>
                                                                    <th class="bg-white">@lang('Available ' . ucfirst($variantType) . 's')</th>
                                                                    <td>{{ implode(', ', array_map('ucfirst', $variantValues)) }}</td>
                                                                </tr>
                                                            @endforeach
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="tab-content-box-item" id="quote3">
                                            @if(\Illuminate\Support\Facades\Auth::check())
                                                @if($isPurchased == 1)
                                                    <div class="quote-tab-content-box-item">
                                                        <div class="description-content">
                                                            <div class="review-container">
                                                                <div class="form-wrapper p-3">
                                                                    <form action="{{ route('user.add.review.rating') }}" method="post" id="reviewForm">
                                                                        @csrf
                                                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                                        <div class="col-12">
                                                                            <div class="rating-box d-flex align-items-center gap-3">
                                                                                <div class="rating-content">
                                                                                    <h5 class="mb-0">@lang('Your Rating')</h5>
                                                                                </div>
                                                                                <div class="rating">
                                                                                    <input type="radio" id="star5" name="rate" value="5"/>
                                                                                    <label for="star5"></label>
                                                                                    <input type="radio" id="star4" name="rate" value="4"/>
                                                                                    <label for="star4"></label>
                                                                                    <input type="radio" id="star3" name="rate" value="3"/>
                                                                                    <label for="star3"></label>
                                                                                    <input type="radio" id="star2" name="rate" value="2"/>
                                                                                    <label for="star2"></label>
                                                                                    <input type="radio" id="star1" name="rate" value="1"/>
                                                                                    <label for="star1"></label>
                                                                                </div>
                                                                            </div>
                                                                            <span class="text-danger" id="rate-error"></span>
                                                                        </div>
                                                                        <div class="col-12">
                                                                            <div class="mb-3 mt-3">
                                                                                <label for="reviewTextarea"
                                                                                       class="form-label">@lang('Comment')
                                                                                    <span class="highlight">*</span></label>
                                                                                <textarea class="form-control" name="comment"
                                                                                          id="reviewTextarea" rows="8"
                                                                                          placeholder="@lang('Send a massage')"></textarea>

                                                                                <span class="text-danger" id="comment-error"></span>
                                                                            </div>
                                                                            <button type="submit" class="btn-1">@lang('Submit')</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @elseif($isPurchased == 1 && $isReview == 1)
                                                    <div class="quote-tab-content-box-item">
                                                        <div class="description-content">
                                                            <div class="review-container">
                                                                <div class="form-wrapper p-3">
                                                                    <div class="col-12">
                                                                        <div class="rating-content">
                                                                            @lang('You have already reviewed this product.')
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="quote-tab-content-box-item">
                                                        <div class="description-content">
                                                            <div class="review-container">
                                                                <div class="form-wrapper p-3">
                                                                    <div class="col-12">
                                                                        <div class="rating-content">
                                                                            @lang('You need to purchase this product first.')
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            @else
                                                <div class="quote-tab-content-box-item">
                                                    <div class="description-content">
                                                        <div class="review-container">
                                                            <div class="form-wrapper p-3">
                                                                <div class="col-12">
                                                                    <div class="rating-content">
                                                                        @lang('If you want to review this product, please ')<a href="{{ route('login') }}" class="text-primary">@lang('Login')</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="tab-content-box-item" id="quote4">
                                            <div class="quote-tab-content-box-item">
                                                <div class="description-content">
                                                    <div class="review-container m-0 p-3">
                                                        <div class="total-ratings row mb-4 ratingsBorder">
                                                                <div class="col-md-6 child1">
                                                                    <h2 class="avarageRating">0</h2>
                                                                    <div class="ratings avarageRatingStar">

                                                                    </div>
                                                                    <h6 class="reviewsH">@lang('Total') <span class="totalReviws"></span></h6>
                                                                </div>
                                                                <div class="col-md-6 child2">
                                                                    <div class="rating-icon">
                                                                        <i class="fa-solid fa-star"></i>
                                                                        <i class="fa-solid fa-star"></i>
                                                                        <i class="fa-solid fa-star"></i>
                                                                        <i class="fa-solid fa-star"></i>
                                                                        <i class="fa-solid fa-star"></i>
                                                                        <span class="5_stars">0</span>
                                                                    </div>
                                                                    <div class="rating-icon">
                                                                        <i class="fa-solid fa-star"></i>
                                                                        <i class="fa-solid fa-star"></i>
                                                                        <i class="fa-solid fa-star"></i>
                                                                        <i class="fa-solid fa-star"></i>
                                                                        <i class="fa-regular fa-star"></i>
                                                                        <span class="4_stars">0</span>
                                                                    </div>
                                                                    <div class="rating-icon">
                                                                        <i class="fa-solid fa-star"></i>
                                                                        <i class="fa-solid fa-star"></i>
                                                                        <i class="fa-solid fa-star"></i>
                                                                        <i class="fa-regular fa-star"></i>
                                                                        <i class="fa-regular fa-star"></i>
                                                                        <span class="3_stars">0</span>
                                                                    </div>
                                                                    <div class="rating-icon">
                                                                        <i class="fa-solid fa-star"></i>
                                                                        <i class="fa-solid fa-star"></i>
                                                                        <i class="fa-regular fa-star"></i>
                                                                        <i class="fa-regular fa-star"></i>
                                                                        <i class="fa-regular fa-star"></i>
                                                                        <span class="2_stars">0</span>
                                                                    </div>
                                                                    <div class="rating-icon">
                                                                        <i class="fa-solid fa-star"></i>
                                                                        <i class="fa-regular fa-star"></i>
                                                                        <i class="fa-regular fa-star"></i>
                                                                        <i class="fa-regular fa-star"></i>
                                                                        <i class="fa-regular fa-star"></i>
                                                                        <span class="1_stars">0</span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        <div id="reviewsList">
                                                            {{--review will render here--}}
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <form action="{{ route('cart.store') }}" method="POST" enctype="multipart/form-data" class="addToCart">
                                @csrf
                                <div class="product-details-color product-details-cmn-content">
                                    @foreach ($allVariants as $variantType => $variantValues)
                                        <div class="{{ strtolower($variantType) }}-box mb-2">
                                            <h5>{{ ucfirst($variantType) }}</h5>
                                            @foreach ($variantValues as $index => $value)
                                                @if($variantType == 'Color')
                                                    <input class="color-{{ $value }} form-check-input" type="radio" title="{{ $value }}"
                                                           name="{{$variantType}}"
                                                           id="exampleRadios{{ $index + 1 }}" value="{{ $value }}"
                                                           {{ $index == 0 ? 'checked' : '' }}
                                                           style="background-color: {{ $value }}; border: 2px solid #d3cccc;"/>
                                                @else
                                                    <input type="radio" class="btn-check form-check-input"
                                                           name="{{ $variantType}}" id="{{ $variantType.$index }}"
                                                           value="{{ $value }}" autocomplete="off"
                                                        {{ $index == 0 ? 'checked' : '' }}
                                                    />
                                                    <label class="Variants {{ $index == 0 ? 'selectedClass' : '' }}" data-class="{{ $variantType }}" for="{{ $variantType.$index }}"> {{ ucfirst($value) }}</label>
                                                @endif
                                            @endforeach
                                        </div>
                                    @endforeach
                                </div>

                                <div class="product-details-quantity product-details-cmn-content">
                                <h5 class="mb-2">@lang('Quantity')</h5>
                                <div class="product-details-quantity-inner">
                                    <div class="incriment-dicriment">
                                        <div class="count-single">
                                            <button type="button" id="decrement"><i class="fa-solid fa-minus"></i></button>
                                            <input type="text" class="product_qty" id="countInput" name="quantity"
                                                   value="1">
                                            <button type="button" id="increment"><i class="fa-solid fa-plus"></i></button>
                                        </div>
                                    </div>

                                    <input type="hidden" value="{{ $product->id }}" name="id">
                                    <input type="hidden" value="{{ $product->title }}" name="name">
                                    <input type="hidden" value="{{ $product->media->image[0]}}" name="image">
                                    <input type="hidden" value="{{ $product->media->image_driver}}" name="driver">
                                    <input type="hidden" value="{{ $product->price }}" name="price">
                                    <input type="hidden" value="" name="variants" id="selectedVariants">

                                    <div class="cart-btn">
                                        <button class="btn-1 addToCart">@lang('Add to Cart') <span></span></button>
                                    </div>
                                    <div class="wishlist-btn">
                                        <a href="javascript:void(0);" class="addToWishList" data-product_id="{{ $product->id }}">
                                            <i class="{{ in_array($product->id, $wishlistProductIds) ? 'fa-solid fa-heart text-danger' : 'fa-light fa-heart' }}"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            </form>

                            <div class="product-details-info product-details-cmn-content">
                                <h6>@lang('Category : ')
                                    <a href="javascript:void(0)" data-category-slug="{{ optional($product->category)->slug }}" id="category-select">
                                        {{ optional($product->category)->name }}
                                    </a>
                                </h6>
                                <h6>@lang('Vendor : ')
                                    <a href="javascript:void(0)" id="vendor-select" data-vendor-name="{{ optional($product->vendor)->username }}">
                                        {{ optional($product->vendor)->firstname . ' ' . optional($product->vendor)->lastname }}
                                    </a>
                                </h6>
                                <div class="social-area">
                                    <h6>@lang('Share :')</h6>
                                    @php
                                        $productUrl = url()->current();
                                        $productName = $product->title;
                                    @endphp
                                    <ul>
                                        <li><a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($productUrl) }}" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
                                        <li><a href="https://twitter.com/intent/tweet?url={{ urlencode($productUrl) }}&text={{ urlencode($productName) }}" target="_blank"><i class="icon-x-twitter"></i></a></li>
                                        <li><a href="https://www.instagram.com/" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
                                        <li><a href="https://pinterest.com/pin/create/button/?url={{ urlencode($productUrl) }}&media={{ $product->image_url }}&description={{ urlencode($productName) }}" target="_blank"><i class="fa-brands fa-pinterest-p"></i></a></li>
                                        <li><a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($productUrl) }}" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if(count($relatedProducts) > 0)
        @include($theme .'frontend.products.partials.related_product')
    @endif
@endsection

@push('script')
    <script>
        $(document).ready(function () {
            showReviewRatting();

            $('.Variants').on('click',function (){
                let variantClass =  $(this).data('class');
                let activeClass = variantClass + 'Active';
                $('.'+activeClass).not(this).removeClass(activeClass).removeAttr('style');
                // Toggle the activeClass on the clicked element
                $(this).addClass(activeClass);
                $('.'+activeClass).css({
                    'background-color': '#f76b6a',
                    'color':'white'
                });
            })
            $('input[type=radio]').click(function(){
                $(this).siblings('label').addClass('selectedClass');
                $(this).siblings('label').not(this).siblings('label').removeClass('selectedClass');
            });


            var count = 1;
            // Increment button click
            $("#increment").on("click", function () {
                count++;
                updateInputValue();
            });
            // Decrement button click
            $("#decrement").on("click", function () {
                if (count > 1) {
                    count--;
                    updateInputValue();
                }
            });
            // Function to update input value
            function updateInputValue() {
                $("#countInput").val(count);
            }

            // Function to get specific product details by variants
            function getSpecificProductByVariants() {
                var selectedValues = {};

                $('.form-check-input:checked').each(function() {
                    let name = $(this).attr("name");
                    let value = $(this).val();
                    selectedValues[name] = value;
                });

                var productId = "{{ $product->id }}";
                var csrfToken = "{{ csrf_token() }}";
                $.ajax({
                    type: 'POST',
                    url: "{{ route('product.find') }}",
                    data: {
                        id: productId,
                        variants: selectedValues,
                        _token: csrfToken
                    },
                    success: function(response) {
                        $('#selectedVariants').val(JSON.stringify(response.variants));
                        $('.productVariantPrice').text(currencyPosition(response.price));
                        $('.productVariantComparePrice').text(currencyPosition(response.compare_price));
                        if (response.qty === 0){
                            $('.productVariantQty').text('Out of Stock');
                        }else{
                            $('.productVariantQty').text(response.qty + ' qty available in stock');
                        }
                    }
                });
            }

            if ($('.form-check-input:checked').length > 0) {
                getSpecificProductByVariants();
            }

            $('.form-check-input').on('change', function() {
                getSpecificProductByVariants();
            });


            //add review rating with Form submit
            $('#reviewForm').submit(function(event) {
                event.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'POST',
                    url: $(this).attr('action'),
                    data: formData,
                    success: function(response) {
                        if (response.errors){
                            $('#comment-error').text(response.errors.comment || '');
                            $('#rate-error').text(response.errors.rate || '');
                        } else {
                            $('#comment-error').empty();
                            $('#rate-error').empty();
                            if (response.message === 0){
                                Notiflix.Notify.warning('You must purchase this product before you can rate it.');
                            }else {
                                Notiflix.Notify.success(response.message);
                            }
                            $('#reviewTextarea').val('');
                            showReviewRatting();
                        }
                    },
                    error: function() {
                        Notiflix.Notify.failure("Unauthorized. Please log in to rate products.");
                    }
                });
            });


            //show review rating funtion
            function showReviewRatting(){
                let productId = "{{ $product->id }}";
                $.ajax({
                    type: 'get',
                    url: '{{ route("review.rating.show") }}',
                    data: {
                        product_id: productId,
                    },
                    success: function(response) {
                        let numberOfReviews = response.length;
                        $('.totalReviws').text(numberOfReviews + ' ratings' || '(0)');
                        if (numberOfReviews > 0) {
                            $('#reviewsList').show();
                            let totalRating = 0;
                            let ratingCounts = { 1: 0, 2: 0, 3: 0, 4: 0, 5: 0 };
                            let listItemsHTML = '';

                            response.forEach(review => {
                                ratingCounts[review.rating]++;
                                totalRating += review.rating;
                                let reviewDate = new Date(review.created_at);
                                let timeDifference = Date.now() - reviewDate;
                                let timeAgo = calculateTimeAgo(timeDifference);

                                let starsHtml = Array.from({ length: 5 }, (_, i) =>
                                    `<i class="fa-${i < review.rating ? 'solid' : 'regular'} fa-star${i < review.rating ? ' active' : ''}"></i>`
                                ).join('');
                                listItemsHTML += `<div class="review">
                                                <div class="review-image">
                                                    <img src="${review.user.image}" alt="">
                                                </div>
                                                <div class="review-inner">
                                                    <div class="review-header">
                                                        <div><span class="reviewer-name">${review.user.firstname} ${review.user.lastname}</span><span class="rivew-icon ms-2">${starsHtml}</span></div>
                                                        <span class="review-date">${timeAgo}</span>
                                                    </div>
                                                    <div class="review-content">
                                                        <p>${review.comment}</p>
                                                    </div>
                                                </div>
                                              </div>`;
                            });

                            $('#reviewsList').empty().append(listItemsHTML);

                            let averageRating = totalRating / numberOfReviews;
                            $('.avarageRating').text(averageRating ? averageRating.toFixed(1) : 'N/A');

                            let avarageStarsHtml = Array.from({ length: 5 }, (_, i) =>
                                `<i class="fa${i < Math.round(averageRating) ? "-solid" : "-regular"} fa-star${i < Math.round(averageRating) ? ' active' : ''}"></i>`
                            ).join('');
                            $('.avarageRatingStar').empty().append(avarageStarsHtml);

                            Object.keys(ratingCounts).forEach(key => {
                                $(`.${key}_stars`).text(ratingCounts[key]);
                            });
                        }else {
                            $('#reviewsList').hide();
                        }
                    },
                });
            }


            // Function to calculate time ago
            function calculateTimeAgo(timeDifference) {
                let seconds = Math.floor(timeDifference / 1000);
                let intervals = {
                    year: 31536000,
                    month: 2592000,
                    week: 604800,
                    day: 86400,
                    hour: 3600,
                    minute: 60,
                };
                for (let unit in intervals) {
                    let value = Math.floor(seconds / intervals[unit]);
                    if (value >= 1) {
                        return value + ' ' + unit + (value > 1 ? 's' : '') + ' ago';
                    }
                }
                return 'Just now';
            }

        });


        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('#category-select, #vendor-select').forEach(element => {
                element.addEventListener('click', function() {
                    let categorySlug = this.getAttribute('data-category-slug');
                    let vendorName = this.getAttribute('data-vendor-name');

                    if (categorySlug) {
                        submitFilterForm('category', categorySlug);
                    } else if (vendorName) {
                        submitFilterForm('seller', vendorName);
                    }
                });
            });
        });

        function submitFilterForm(key, value) {
            let queryString = `${key}=${value}`;
            let url = "{{ route('products') }}";
            window.location.href = `${url}?${queryString}`;
        }
    </script>
@endpush


