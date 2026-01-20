
<section class="banner-section banner-section-two" style="background: url({{ asset($themeTrue . 'img/banner-02-bg.jpg') }})">
    <div class="swiper-container banner-slider-1">
        <div class="swiper-wrapper">
            @foreach(collect($hero_one['multiple'])->toArray() as $item)
                <div class="swiper-slide">
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-7 offset-xl-1 col-lg-6">
                                <div class="banner-section-two__image">
                                    <img src="{{ getFile($item['media']->image->driver,$item['media']->image->path) }}" alt="">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-5">
                                <div class="content-box">
                                    <h6>{{ $item['name'] }}</h6>
                                    <h1>@lang(ucwords($item['title']))</h1>
                                    <p>@lang($item['details'])</p>
                                    <div class="link-box alt">
                                        <a href="{{ $item['button_route'] }}" class="btn-1"> {{ $item['button'] }} <i class="fa-sharp fa-regular fa-arrow-right"></i> <span></span></a>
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
