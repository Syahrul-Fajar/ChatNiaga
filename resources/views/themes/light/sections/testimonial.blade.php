<!-- testimonial -->
<section class="testimonial">
    <div class="container">
        <div class="common-title">
            <h3>@lang($testimonial['single']['heading'])</h3>
        </div>
        <div class="testimonial-carousol">
            <div class="three-item-carousel swiper-container">
                <div class="swiper-wrapper">
                    @foreach(collect($testimonial['multiple'])->toArray() as $item)
                        <div class="swiper-slide">
                        <div class="testimonial-content  wow fadeInUp" data-wow-delay="100ms" data-wow-duration="1500ms">
                            <div class="testimonial-container">
                                <div class="testimonial-content-image">
                                    <img src="{{ getFile($item['media']->image->driver,$item['media']->image->path) }}" alt="">
                                </div>
                                <div class="testimonial-info">
                                    <div class="testimonial-info-inner">
                                        <h6>@lang($item['name'])</h6>
                                    </div>
                                    <div class="testimonial-review">
                                        <ul>
                                            @for ($i = 0; $i < 5; $i++)
                                                @if ($i < $item['ratings'])
                                                    <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                                @else
                                                    <li><i class="fa-light fa-star"></i></li>
                                                @endif
                                            @endfor
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="testimonial-text">
                                <p>{{strip_tags(trans($item['description']))}}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
<!-- testimonial -->
