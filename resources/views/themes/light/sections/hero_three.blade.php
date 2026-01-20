
<section class="banner-3">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="banner-3-left-container" style="background-image: url({{ asset($themeTrue.'img/banner-03-bg.jpg') }})">
                    <div class="banner-3-carousol swiper-container">
                        <div class="swiper-wrapper">
                            @foreach(collect($hero_three['multiple'])->toArray() as $item)
                            <div class="swiper-slide">
                                <div class="banner-3-carousol-content wow fadeInUp" data-wow-delay="100ms" data-wow-duration="1500ms">
                                    <div class="content">
                                        <div class="inner">
                                            <h6>{{ $item['name'] }}</h6>
                                            <h3>{{ ucwords($item['title']) }}</h3>
                                            <p>@lang($item['details'])</p>
                                            <a href="{{ $item['button_route'] }}" class="btn-1">{{ $item['button'] }} <i class="fa-sharp fa-regular fa-arrow-right"></i> <span></span></a>
                                        </div>
                                    </div>
                                    <div class="image">
                                        <img src="{{ getFile($item['media']->image->driver, $item['media']->image->path) }}" alt="">
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="slider__pagination2"></div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="banner-3-right-top banner-3-right-container"
                     style="background: url({{ getFile($hero_three['single']['media']->image_one->driver, $hero_three['single']['media']->image_one->path) }})">
                    <div class="content">
                        <p>{{ $hero_three['single']['block_one_heading'] }}</p>
                        <h5>{{ $hero_three['single']['block_one_title'] }}</h5>
                        <p>{{ $hero_three['single']['block_one_price_text'] }} <span>{{ $hero_three['single']['block_one_price'] }}</span></p>
                    </div>
                </div>
                <div class="banner-3-right-bottom banner-3-right-container"
                     style="background: url({{ getFile($hero_three['single']['media']->image_two->driver, $hero_three['single']['media']->image_two->path) }})">
                    <div class="content">
                        <p>{{ $hero_three['single']['block_two_heading'] }}</p>
                        <h5>{{ $hero_three['single']['block_two_title'] }}</h5>
                        <p>{{ $hero_three['single']['block_two_price_text'] }} <span>{{ $hero_three['single']['block_two_price'] }}</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
