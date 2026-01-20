
<div class="partner mt-0">
    <div class="container">
        <div class="partner-carousol">
            <div class="five-item-carousel swiper-container">
                <div class="swiper-wrapper">
                    @foreach(collect($partner['multiple'])->toArray() as  $key => $item)
                        <div class="swiper-slide">
                            <div class="partner-item  wow fadeInUp" data-wow-delay="100ms" data-wow-duration="1500ms">
                                <div class="partner-logo">
                                    <img src="{{ getFile($item['media']->image->driver, $item['media']->image->path) }}" alt="logo">
                                    <img src="{{ getFile($item['media']->image->driver, $item['media']->image->path) }}" class="hide-client" alt="logo">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
