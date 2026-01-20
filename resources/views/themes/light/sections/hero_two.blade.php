
<section class="banner-section banner-section-one" style="background-image: url({{ asset($themeTrue.'img/banner-bg.jpg') }})">
    <div class="swiper-container banner-slider-1">
        <div class="swiper-wrapper">
            @foreach(collect($hero_two['multiple'])->toArray() as $item)
                <div class="swiper-slide">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="banner-left-content">
                                <div class="content-box">
                                    <h6>{{ $item['name'] }}</h6>
                                    <h1>@lang(ucwords($item['title']))</h1>
                                    <p>@lang($item['details'])</p>
                                    <div class="link-box alt"><a href="{{ $item['button_route'] }}" class="btn-1">{{ $item['button'] }} <i class="fa-sharp fa-regular fa-arrow-right"></i> <span></span></a></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-8 col-md-6">
                            <div class="banner-right-container">
                                <div class="banner-section-one__image">
                                    <img src="{{ getFile($item['media']->image->driver,$item['media']->image->path) }}" alt="">
                                </div>
                                <div class="banner-image-container">
                                    <div class="image-one">
                                        <img src="{{ getFile($item['media']->image_one->driver,$item['media']->image_one->path) }}" alt="">
                                    </div>
                                    <div class="image-two">
                                        <img src="{{ getFile($item['media']->image_two->driver,$item['media']->image_two->path) }}" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
