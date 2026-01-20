<section class="discount-two">
    <div class="container">
        <div class="discoun-two-container" style="background: url({{ getFile($big_sale_one['single']['media']->image_two->driver, $big_sale_one['single']['media']->image_two->path) }})">
            <div class="row">
                <div class="col-lg-6">
                    <div class="discoun-two-left">
                        <div class="discoun-two-left-image wow fadeInUp" data-wow-delay="100ms" data-wow-duration="1000ms">
                            <img src="{{ getFile($big_sale_one['single']['media']->image->driver, $big_sale_one['single']['media']->image->path) }}" alt="">
                        </div>
                        <div class="ring-image">
                        </div>
                        <div class="start-form">
                            <div class="start-form-inner">
                                <h6>@lang('Start From')</h6>
                                <h5>{{ $big_sale_one['single']['price'] }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="discount-two-content">
                        <div class="discount-content-inner">
                            <h6>@lang($big_sale_one['single']['name'])</h6>
                            <h3>@lang($big_sale_one['single']['title'])</h3>
                            <p>@lang($big_sale_one['single']['details'])</p>
                            <a href="@lang($big_sale_one['single']['button_url'])" class="btn-1">@lang($big_sale_one['single']['button_text']) <i class="fa-sharp fa-regular fa-arrow-right"></i> <span></span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


