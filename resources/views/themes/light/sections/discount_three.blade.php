
<section class="discount-3">
    <div class="container">
        <div class="discount-3-container" style="background-image: url({{ getFile($discount_three['single']['media']->image->driver, $discount_three['single']['media']->image->path) }})">
            <div class="discount-3-content">
                <h6>{{ $discount_three['single']['name'] }}</h6>
                <h3>{{ $discount_three['single']['title'] }}</h3>
                <p>{{ $discount_three['single']['details'] }}</p>
            </div>
            <div class="start-form">
                <div class="start-form-inner">
                    <h6>{{ $discount_three['single']['price_text'] }}</h6>
                    <h5>{{ $discount_three['single']['price'] }}</h5>
                </div>
            </div>
        </div>
    </div>
</section>
