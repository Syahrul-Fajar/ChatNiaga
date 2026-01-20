
<section class="services">
    <div class="container">
        <div class="row">
            @foreach(collect($service['multiple'])->toArray() as $item)
                <div class="col-lg-3 col-md-6 d-flex justify-content-center">
                <div class="services-single wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                    <div class="services-single-icon">
                        <img src="{{ getFile($item['media']->image->driver,$item['media']->image->path) }}" alt="">
                    </div>
                    <div class="services-single-content">
                        <h6>{{ $item['title'] }}</h6>
                        <p>{{ $item['sub_title'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
