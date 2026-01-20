
<!-- discount -->
<section class="discount">
    <div class="container">
        <div class="discount-container" style="background: url({{ getFile($discount_one['single']['media']->image->driver, $discount_one['single']['media']->image->path) }})">
            <div class="row">
                <div class="col-lg-6">
                    <div class="discount-content">
                        <h6>{{ $discount_one['single']['name'] }}</h6>
                        <h3>{{ $discount_one['single']['title'] }}</h3>
                        <p>{{ $discount_one['single']['details'] }}</p>
                        <a href="{{ $discount_one['single']['button_route'] }}" class="btn-1"> {{ $discount_one['single']['button'] }} <i class="fa-sharp fa-regular fa-arrow-right"></i> <span></span></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- discount -->
