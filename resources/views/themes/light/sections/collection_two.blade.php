<section class="collection">
    <div class="container">
        <div class="row">
            @foreach(collect($collection_two['multiple'])->toArray() as $item)
                <div class="col-lg-6">
                <div class="collection-container collection-right-container wow fadeInRight" data-wow-delay="200ms" data-wow-duration="1000ms">
                    <div class="collection-content">
                        <div class="collection-content-inner">
                            <h6>{{ $item['title'] }}</h6>
                            <h3>{{ $item['title_two'] }}</h3>
                            <a href="{{ $item['button_route'] }}" class="btn-1">{{ $item['button'] }} <span></span></a>
                        </div>
                    </div>
                    <div class="collection-image">
                        <img src="{{ getFile($item['media']->image->driver,$item['media']->image->path) }}" alt="">
                    </div>
                    <div class="collection-leaf-shape">
                        <img src="{{ asset($themeTrue. 'img/shape/leaf-shape-02.png') }}" alt="">
                    </div>
                    <div class="collection-shape">
                        <img src="{{ asset($themeTrue. 'img/shape/shape-02.png') }}" alt="">
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
